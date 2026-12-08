<?php
require "config.php";
require_librarian();
$message = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $current = $_POST["current_password"] ?? "";
    $new = $_POST["new_password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    $stmt = $pdo->prepare("SELECT password_hash FROM librarians WHERE id = ?");
    $stmt->execute([$_SESSION["librarian_id"]]);
    $account = $stmt->fetch();
    if (!$account || !password_verify($current, $account["password_hash"])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new) < 8) {
        $error = "The new password must contain at least 8 characters.";
    } elseif ($new !== $confirm) {
        $error = "The new password confirmation does not match.";
    } else {
        $update = $pdo->prepare("UPDATE librarians SET password_hash = ? WHERE id = ?");
        $update->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION["librarian_id"]]);
        $message = "Password changed successfully.";
    }
}
include "header.php";
?>
<h1>Change Password</h1>
<?php if ($message): ?><p class="success"><?= h($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<section class="card narrow"><form method="post">
<label>Current password<input type="password" name="current_password" required></label>
<label>New password<input type="password" name="new_password" minlength="8" required></label>
<label>Confirm new password<input type="password" name="confirm_password" minlength="8" required></label>
<button type="submit">Change Password</button>
</form></section>
<?php include "footer.php"; ?>
