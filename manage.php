<?php
session_start();
header('Cache-Control: no-store');

if (!isset($_SESSION['manager_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'settings.php';

$message = $_SESSION['flash_message'] ?? '';
$error = $_SESSION['flash_error'] ?? '';

unset($_SESSION['flash_message']);
unset($_SESSION['flash_error']);

// CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Allowed status values
$statuses = ['New', 'Current', 'Final'];

// Process management actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        exit("Invalid request.");
    }

    $action = $_POST['action'] ?? '';

    // Delete applications by job reference
    if ($action === 'delete') {

        $job_ref = trim(is_string($_POST['delete_ref'] ?? null) ? $_POST['delete_ref'] : '');

        if ($job_ref === "" || strlen($job_ref) > 5) {
            $error = "Enter a valid job reference.";
        } else {

            $stmt = $conn->prepare(
                "DELETE FROM eoi WHERE job_ref = ?"
            );

            $stmt->bind_param("s", $job_ref);
            $stmt->execute();

            $message = $stmt->affected_rows .
                " application(s) deleted.";

            $stmt->close();
        }
    }

    // Update application status
    if ($action === 'update') {

        $eoi = filter_var(
            $_POST['eoi_number'] ?? '',
            FILTER_VALIDATE_INT
        );

        $status = $_POST['status'] ?? '';

        if (!$eoi || $eoi < 1 ||
            !in_array($status, $statuses, true)) {

            $error = "Invalid EOI number or status.";

        } else {

            $stmt = $conn->prepare(
                "UPDATE eoi SET status = ? WHERE EOInumber = ?"
            );

            $stmt->bind_param("si", $status, $eoi);
            $stmt->execute();

            $message = $stmt->affected_rows > 0
                ? "Application status updated successfully."
                : "No matching application or status unchanged.";

            $stmt->close();
        }
    }

    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_error'] = $error;

    header("Location: manage.php", true, 303);
    exit();
}

// Search filters
$job_ref = trim(is_string($_GET['job_ref'] ?? null) ? $_GET['job_ref'] : '');
$first_name = trim(is_string($_GET['first_name'] ?? null) ? $_GET['first_name'] : '');
$last_name = trim(is_string($_GET['last_name'] ?? null) ? $_GET['last_name'] : '');

// Allowed sorting fields
$allowed_sort = [
    'EOInumber',
    'job_ref',
    'first_name',
    'last_name',
    'status'
];

$sort = $_GET['sort'] ?? 'EOInumber';

if (!in_array($sort, $allowed_sort, true)) {
    $sort = 'EOInumber';
}

// Search applications
$sql = "SELECT * FROM eoi
        WHERE (? = '' OR job_ref = ?)
        AND (? = '' OR first_name = ?)
        AND (? = '' OR last_name = ?)
        ORDER BY $sort ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssss",
    $job_ref,
    $job_ref,
    $first_name,
    $first_name,
    $last_name,
    $last_name
);

$stmt->execute();
$result = $stmt->get_result();

// Safely display database values
function escape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manager Dashboard</title>

    <link rel="stylesheet" href="styles/style.css?v=4">

</head>

<body class="manager-page">

<?php include 'includes/header.inc'; ?>

<main class="dashboard">

    <!-- Dashboard banner -->
    <div class="dashboard-banner">

        <div>

            <h1>Manager Dashboard</h1>

            <p>
                Welcome,
                <?= escape($_SESSION['manager_username']) ?>.
            </p>

        </div>

        <form action="logout.php" method="post">

            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">

            <button type="submit">Logout</button>

        </form>

    </div>

    <h2>Manage Job Applications</h2>

    <!-- Success and error messages -->
    <?php if ($message !== ''): ?>

        <p class="success" role="status">
            <?= escape($message) ?>
        </p>

    <?php endif; ?>

    <?php if ($error !== ''): ?>

        <p class="error" role="alert">
            <?= escape($error) ?>
        </p>

    <?php endif; ?>


    <!-- Search and sort applications -->
    <section class="manager-panel">

        <h2>Search and Sort Applications</h2>

        <form method="get" action="manage.php">

            <div class="manager-fields">

                <div class="manager-field">

                    <label for="job_ref">
                        Job Reference:
                    </label>

                    <input type="text"
                           id="job_ref"
                           name="job_ref"
                           value="<?= escape($job_ref) ?>">

                </div>

                <div class="manager-field">

                    <label for="first_name">
                        First Name:
                    </label>

                    <input type="text"
                           id="first_name"
                           name="first_name"
                           value="<?= escape($first_name) ?>">

                </div>

                <div class="manager-field">

                    <label for="last_name">
                        Last Name:
                    </label>

                    <input type="text"
                           id="last_name"
                           name="last_name"
                           value="<?= escape($last_name) ?>">

                </div>

            </div>

            <div class="manager-fields manager-actions">

                <div class="manager-field">

                    <label for="sort">Sort By:</label>

                    <select name="sort" id="sort">

                        <?php foreach ($allowed_sort as $field): ?>

                            <option value="<?= escape($field) ?>"
                                <?= $sort === $field ? 'selected' : '' ?>>

                                <?= escape($field) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <button type="submit">Search</button>

            </div>

        </form>

    </section>


    <!-- Delete applications -->
    <section class="manager-panel manager-danger">

        <h2>Delete Applications by Job Reference</h2>

        <p>
            This permanently deletes all applications
            matching the entered job reference.
        </p>

        <form method="post" action="manage.php">

            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">

            <input type="hidden" name="action"
                   value="delete">

            <div class="manager-fields">

                <div class="manager-field">

                    <label for="delete_ref">
                        Job Reference:
                    </label>

                    <input type="text"
                           id="delete_ref"
                           name="delete_ref">

                </div>

                <button type="submit">
                    Delete Applications
                </button>

            </div>

        </form>

    </section>


    <!-- Update application status -->
    <section class="manager-panel">

        <h2>Update Application Status</h2>

        <form method="post" action="manage.php">

            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">

            <input type="hidden" name="action"
                   value="update">

            <div class="manager-fields">

                <div class="manager-field">

                    <label for="eoi_number">
                        EOI Number:
                    </label>

                    <input type="number"
                           id="eoi_number"
                           name="eoi_number">

                </div>

                <div class="manager-field">

                    <label for="status">
                        New Status:
                    </label>

                    <select name="status" id="status">

                        <option value="New">New</option>

                        <option value="Current">Current</option>

                        <option value="Final">Final</option>

                    </select>

                </div>

                <button type="submit">
                    Update Status
                </button>

            </div>

        </form>

    </section>


    <!-- Display applications -->
    <section class="manager-panel">

        <div class="manager-results-header">

            <h2>EOI Applications</h2>

            <a href="manage.php" class="manager-reset">
                List All EOIs
            </a>

        </div>

        <p class="manager-total">
            Total results: <?= $result->num_rows ?>
        </p>

        <?php if ($result->num_rows > 0): ?>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <?php foreach ($result->fetch_fields() as $field): ?>

                                <th>
                                    <?= escape($field->name) ?>
                                </th>

                            <?php endforeach; ?>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <?php foreach ($row as $value): ?>

                                    <td>
                                        <?= escape($value) ?>
                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="manager-empty">

                <h3>No applications found.</h3>

                <p>
                    There are no applications matching your search.
                </p>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.inc'; ?>

</body>

</html>

<?php
$stmt->close();
$conn->close();
?>