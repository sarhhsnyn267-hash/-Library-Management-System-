<?php
require "config.php"; require_librarian();
$books = (int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$members = (int)$pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$loans = (int)$pdo->query("SELECT COUNT(*) FROM loans WHERE return_date IS NULL")->fetchColumn();
include "header.php";
?>
<h1>Dashboard</h1><p>Welcome, <?= h($_SESSION["librarian_name"]) ?>.</p>
<div class="stats"><section class="card"><h2><?= $books ?></h2><p>Books</p></section><section class="card"><h2><?= $members ?></h2><p>Members</p></section><section class="card"><h2><?= $loans ?></h2><p>Active Loans</p></section></div>
<section class="card"><h2>Available functions</h2><ul><li>Search books by title, author, or ISBN.</li><li>Add, edit, and remove book records.</li><li>Register and manage library members.</li><li>Record book borrowing and returns.</li></ul></section>
<?php include "footer.php"; ?>
