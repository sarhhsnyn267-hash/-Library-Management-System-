<?php
require "config.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["username"] ?? "");
    $pass = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT * FROM librarians WHERE username = ?");
    $stmt->execute([$user]);
    $account = $stmt->fetch();
    if ($account && password_verify($pass, $account["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["librarian_id"] = $account["id"];
        $_SESSION["librarian_name"] = $account["username"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Username or password is incorrect.";
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Librarian Login</title><link rel="stylesheet" href="style.css"></head>
<body><main class="card narrow"><h1>Library Management System</h1><h2>Librarian Login</h2>
<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<form method="post"><label>Username</label><input name="username" required>
<label>Password</label><input type="password" name="password" required>
<button type="submit">Login</button></form>
<p class="muted">First time? Run install.php once, then use the temporary account.</p></main></body></html>
