<?php
session_start();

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

        $job_ref = trim($_POST['delete_ref'] ?? '');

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

// Search filters
$job_ref = trim($_GET['job_ref'] ?? '');
$first_name = trim($_GET['first_name'] ?? '');
$last_name = trim($_GET['last_name'] ?? '');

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
    <link rel="stylesheet" href="style.css">

    <style>
        .dashboard {
            max-width: 1200px;
            margin: 40px auto;
            padding: 25px;
        }

        .manager-panel {
            background: #f5f5f5;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        .dashboard input,
        .dashboard select {
            padding: 10px;
            margin: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .dashboard button {
            background: #17231f;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .dashboard button:hover {
            background: #34443b;
        }

        .table-container {
            overflow-x: auto;
        }

        .dashboard table {
            width: 100%;
            border-collapse: collapse;
        }

        .dashboard th,
        .dashboard td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .dashboard th {
            background: #17231f;
            color: white;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<?php include 'includes/header.inc'; ?>

<main class="dashboard">

    <h1>Manager Dashboard</h1>
    <form action="logout.php" method="post">
    <input type="hidden" name="csrf_token"
           value="<?= escape($_SESSION['csrf_token']) ?>">
    <button type="submit">Logout</button>
</form>

    <p>Welcome,
        <?= escape($_SESSION['manager_username']) ?>.
    </p>

    <h2>Manage Job Applications</h2>

    <?php if ($message !== ''): ?>
        <p class="success"><?= escape($message) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error"><?= escape($error) ?></p>
    <?php endif; ?>

    <!-- Search and sort applications -->
    <section class="manager-panel">

        <h2>Search and Sort Applications</h2>

        <form method="get" action="manage.php">

            <label for="job_ref">Job Reference:</label>
            <input type="text" id="job_ref"
                   name="job_ref"
                   value="<?= escape($job_ref) ?>">

            <label for="first_name">First Name:</label>
            <input type="text" id="first_name"
                   name="first_name"
                   value="<?= escape($first_name) ?>">

            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name"
                   name="last_name"
                   value="<?= escape($last_name) ?>">

            <br>

            <label for="sort">Sort By:</label>

            <select name="sort" id="sort">

                <?php foreach ($allowed_sort as $field): ?>

                    <option value="<?= escape($field) ?>"
                        <?= $sort === $field ? 'selected' : '' ?>>

                        <?= escape($field) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>

            <a href="manage.php">List All EOIs</a>

        </form>

    </section>

    <!-- Delete applications -->
    <section class="manager-panel">

        <h2>Delete Applications by Job Reference</h2>

        <p>This permanently deletes all applications
           matching the entered job reference.</p>

        <form method="post" action="manage.php">

            <input type="hidden" name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">

            <input type="hidden" name="action"
                   value="delete">

            <label for="delete_ref">Job Reference:</label>

            <input type="text" id="delete_ref"
                   name="delete_ref">

            <button type="submit">Delete Applications</button>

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

            <label for="eoi_number">EOI Number:</label>

            <input type="number" id="eoi_number"
                   name="eoi_number">

            <label for="status">New Status:</label>

            <select name="status" id="status">

                <option value="New">New</option>
                <option value="Current">Current</option>
                <option value="Final">Final</option>

            </select>

            <button type="submit">Update Status</button>

        </form>

    </section>

    <!-- Display applications -->
    <section class="manager-panel">

        <h2>EOI Applications</h2>

        <p>Total results: <?= $result->num_rows ?></p>

        <?php if ($result->num_rows > 0): ?>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <?php foreach ($result->fetch_fields() as $field): ?>
                                <th><?= escape($field->name) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <?php foreach ($row as $value): ?>

                                    <td><?= escape($value) ?></td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p>No applications found.</p>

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