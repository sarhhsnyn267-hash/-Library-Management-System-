<?php
require "config.php"; require_librarian();
$message=""; $error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    try{
        if(($_POST["action"]??"")==="borrow"){
            $member=(int)($_POST["member_id"]??0); $book=(int)($_POST["book_id"]??0);
            $pdo->beginTransaction();
            $m=$pdo->prepare("SELECT active FROM members WHERE id=? FOR UPDATE");$m->execute([$member]);$mr=$m->fetch();
            $b=$pdo->prepare("SELECT available FROM books WHERE id=? FOR UPDATE");$b->execute([$book]);$br=$b->fetch();
            if(!$mr || !$mr["active"] || !$br || !$br["available"]) throw new Exception("Choose an active member and an available book.");
            $due=date("Y-m-d",strtotime("+14 days"));
            $s=$pdo->prepare("INSERT INTO loans(book_id,member_id,borrow_date,due_date) VALUES(?,?,CURDATE(),?)");$s->execute([$book,$member,$due]);
            $u=$pdo->prepare("UPDATE books SET available=0 WHERE id=?");$u->execute([$book]);
            $pdo->commit();$message="Borrowing recorded. Due date: ".$due;
        } elseif(($_POST["action"]??"")==="return"){
            $id=(int)$_POST["loan_id"];$pdo->beginTransaction();
            $s=$pdo->prepare("SELECT book_id FROM loans WHERE id=? AND return_date IS NULL FOR UPDATE");$s->execute([$id]);$loan=$s->fetch();
            if(!$loan) throw new Exception("Active loan not found.");
            $pdo->prepare("UPDATE loans SET return_date=CURDATE() WHERE id=?")->execute([$id]);
            $pdo->prepare("UPDATE books SET available=1 WHERE id=?")->execute([$loan["book_id"]]);
            $pdo->commit();$message="Book return recorded.";
        }
    }catch(Exception $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getMessage();}
}
$members=$pdo->query("SELECT id,name FROM members WHERE active=1 ORDER BY name")->fetchAll();
$books=$pdo->query("SELECT id,title FROM books WHERE available=1 ORDER BY title")->fetchAll();
$loans=$pdo->query("SELECT l.id,b.title,m.name,l.borrow_date,l.due_date,l.return_date FROM loans l JOIN books b ON b.id=l.book_id JOIN members m ON m.id=l.member_id ORDER BY l.id DESC")->fetchAll();
include "header.php";
?>
<h1>Borrowing and Returns</h1><?php if($message):?><p class="success"><?=h($message)?></p><?php endif;?><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?>
<section class="card"><h2>Record a Borrowing</h2><form method="post" class="grid-form"><input type="hidden" name="action" value="borrow"><label>Member<select name="member_id" required><option value="">Select member</option><?php foreach($members as $m):?><option value="<?=$m["id"]?>"><?=h($m["name"])?></option><?php endforeach;?></select></label><label>Available book<select name="book_id" required><option value="">Select book</option><?php foreach($books as $b):?><option value="<?=$b["id"]?>"><?=h($b["title"])?></option><?php endforeach;?></select></label><button>Borrow Book</button></form></section>
<section class="card"><h2>Loan History</h2><div class="table-wrap"><table><tr><th>ID</th><th>Book</th><th>Member</th><th>Borrow date</th><th>Due date</th><th>Return date</th><th>Action</th></tr>
<?php foreach($loans as $l):?><tr><td><?=$l["id"]?></td><td><?=h($l["title"])?></td><td><?=h($l["name"])?></td><td><?=h($l["borrow_date"])?></td><td><?=h($l["due_date"])?></td><td><?=h($l["return_date"]??"Active")?></td><td><?php if(!$l["return_date"]):?><form method="post"><input type="hidden" name="action" value="return"><input type="hidden" name="loan_id" value="<?=$l["id"]?>"><button>Record Return</button></form><?php else:?>Completed<?php endif;?></td></tr><?php endforeach;?>
<?php if(!$loans):?><tr><td colspan="7">No loan records yet.</td></tr><?php endif;?></table></div></section>
<?php include "footer.php"; ?>
