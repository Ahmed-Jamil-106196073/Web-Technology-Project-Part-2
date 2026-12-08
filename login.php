<?php
session_start();
header('Cache-Control: no-store');
require_once 'settings.php';

$error = "";
$max_attempts = 5;
$lockout_time = 60;

if (isset($_SESSION['manager_id'])) {
    header("Location: manage.php");
    exit();
}

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if (!isset($_SESSION['lockout_until'])) {
    $_SESSION['lockout_until'] = 0;
}

// Generate CSRF security token
if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

// Reset attempts when lockout expires
if ($_SESSION['lockout_until'] > 0 &&
    time() >= $_SESSION['lockout_until']) {

    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_until'] = 0;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION['login_csrf'],
        (is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '')
    )) {
        $error = "Invalid request. Please try again.";

    } elseif (time() < $_SESSION['lockout_until']) {

        $remaining = $_SESSION['lockout_until'] - time();

        $error = "Too many failed attempts. Please try again in "
                 . $remaining . " seconds.";

    } else {

        $username = trim(is_string($_POST['username'] ?? null) ? $_POST['username'] : '');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if ($username === "" || $password === "") {

            $error = "Please enter your username and password.";

        } else {

            $stmt = $conn->prepare(
                "SELECT id, username, password
                 FROM users WHERE username = ?"
            );

            $stmt->bind_param("s", $username);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            $stmt->close();

            if ($user && password_verify(
                $password, $user['password']
            )) {

                session_regenerate_id(true);

                $_SESSION['manager_id'] = $user['id'];
                $_SESSION['manager_username'] = $user['username'];

                unset($_SESSION['login_attempts']);
                unset($_SESSION['lockout_until']);
                unset($_SESSION['login_csrf']);

                header("Location: manage.php");
                exit();

            } else {

                $_SESSION['login_attempts']++;

                if ($_SESSION['login_attempts'] >= $max_attempts) {

                    $_SESSION['lockout_until'] =
                        time() + $lockout_time;

                    $error = "Too many failed attempts. "
                           . "Please try again in 60 seconds.";

                } else {

                    $error = "Invalid username or password.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manager Login</title>
    <link rel="stylesheet" href="styles/style.css?v=4">
</head>

<body class="manager-page">

<?php include 'includes/header.inc'; ?>

<main class="manager-login">

    <h1>Manager Login</h1>

    <p>Please log in to manage job applications.</p>

    <?php if ($error !== ""): ?>
        <p style="color: red;" role="alert">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars(
                   $_SESSION['login_csrf']
               ); ?>">

        <label for="username">Username:</label><br>

        <input type="text" id="username" name="username"
               autocomplete="username">

        <br><br>

        <label for="password">Password:</label><br>

        <input type="password" id="password" name="password"
               autocomplete="current-password">

        <br><br>

        <button type="submit">Login</button>

    </form>

</main>

<?php include 'includes/footer.inc'; ?>

</body>
</html>