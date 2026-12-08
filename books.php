<?php
require "config.php"; require_librarian();
$message = ""; $error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $isbn = trim($_POST["isbn"] ?? "");
    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $category = trim($_POST["category"] ?? "");
    try {
        if ($action === "save" && $isbn && $title && $author && $category) {
            if (!empty($_POST["id"])) {
                $stmt = $pdo->prepare("UPDATE books SET isbn=?, title=?, author=?, category=? WHERE id=?");
                $stmt->execute([$isbn,$title,$author,$category,(int)$_POST["id"]]);
                $message = "Book updated successfully.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO books (isbn,title,author,category) VALUES (?,?,?,?)");
                $stmt->execute([$isbn,$title,$author,$category]);
                $message = "Book added successfully.";
            }
        } elseif ($action === "delete") {
            $id = (int)($_POST["id"] ?? 0);
            $active = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id=? AND return_date IS NULL");
            $active->execute([$id]);
            if ((int)$active->fetchColumn() > 0) $error = "This book has an active loan and cannot be removed.";
            else {
                $del = $pdo->prepare("DELETE FROM books WHERE id=?");
                $del->execute([$id]); $message = "Book removed.";
            }
        } else $error = "Please complete all book fields.";
    } catch (PDOException $e) { $error = "Could not save. Check that the ISBN is unique."; }
}
$edit = null;
if (isset($_GET["edit"])) {
    $s = $pdo->prepare("SELECT * FROM books WHERE id=?"); $s->execute([(int)$_GET["edit"]]); $edit = $s->fetch();
}
$q = trim($_GET["q"] ?? "");
if ($q !== "") {
    $s = $pdo->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? ORDER BY title");
    $like = "%".$q."%"; $s->execute([$like,$like,$like]); $rows = $s->fetchAll();
} else $rows = $pdo->query("SELECT * FROM books ORDER BY title")->fetchAll();
include "header.php";
?>
<h1>Book Catalog</h1>
<?php if($message): ?><p class="success"><?=h($message)?></p><?php endif; ?><?php if($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
<section class="card"><h2><?= $edit ? "Edit Book" : "Add Book" ?></h2>
<form method="post" class="grid-form"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=h($edit["id"] ?? "")?>">
<label>ISBN<input name="isbn" required value="<?=h($edit["isbn"] ?? "")?>"></label>
<label>Title<input name="title" required value="<?=h($edit["title"] ?? "")?>"></label>
<label>Author<input name="author" required value="<?=h($edit["author"] ?? "")?>"></label>
<label>Category<input name="category" required value="<?=h($edit["category"] ?? "")?>"></label>
<button type="submit">Save Book</button><?php if($edit): ?><a class="button secondary" href="books.php">Cancel</a><?php endif; ?></form></section>
<section class="card"><h2>Search Books</h2><form method="get" class="search"><input name="q" placeholder="Title, author, or ISBN" value="<?=h($q)?>"><button>Search</button><a class="button secondary" href="books.php">Clear</a></form>
<div class="table-wrap"><table><tr><th>ISBN</th><th>Title</th><th>Author</th><th>Category</th><th>Availability</th><th>Actions</th></tr>
<?php foreach($rows as $b): ?><tr><td><?=h($b["isbn"])?></td><td><?=h($b["title"])?></td><td><?=h($b["author"])?></td><td><?=h($b["category"])?></td><td><?=$b["available"]?"Available":"Borrowed"?></td><td><a href="books.php?edit=<?=$b["id"]?>">Edit</a>
<form method="post" class="inline" onsubmit="return confirm('Remove this book?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$b["id"]?>"><button class="danger">Remove</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6">No books found.</td></tr><?php endif; ?></table></div></section>
<?php include "footer.php"; ?>
