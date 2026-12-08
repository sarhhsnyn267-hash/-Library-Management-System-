<?php
require "config.php"; require_librarian();
$message=""; $error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=trim($_POST["name"]??""); $email=trim($_POST["email"]??""); $phone=trim($_POST["phone"]??"");
    try {
        if(($name && filter_var($email,FILTER_VALIDATE_EMAIL)) && ($_POST["action"]??"")==="add"){
            $s=$pdo->prepare("INSERT INTO members(name,email,phone) VALUES(?,?,?)"); $s->execute([$name,$email,$phone]); $message="Member registered.";
        } elseif(($_POST["action"]??"")==="toggle"){
            $s=$pdo->prepare("UPDATE members SET active=IF(active=1,0,1) WHERE id=?"); $s->execute([(int)$_POST["id"]]); $message="Member status updated.";
        } else $error="Enter a name and a valid email address.";
    } catch(PDOException $e){$error="Could not register. This email may already exist.";}
}
$rows=$pdo->query("SELECT * FROM members ORDER BY name")->fetchAll();
include "header.php";
?>
<h1>Members</h1><?php if($message):?><p class="success"><?=h($message)?></p><?php endif;?><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?>
<section class="card"><h2>Register Member</h2><form method="post" class="grid-form"><input type="hidden" name="action" value="add"><label>Full name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Phone<input name="phone"></label><button>Register</button></form></section>
<section class="card"><h2>Member Records</h2><div class="table-wrap"><table><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Action</th></tr>
<?php foreach($rows as $m):?><tr><td><?=h($m["name"])?></td><td><?=h($m["email"])?></td><td><?=h($m["phone"])?></td><td><?=$m["active"]?"Active":"Inactive"?></td><td><form method="post"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=$m["id"]?>"><button class="secondary">Change Status</button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="5">No members registered.</td></tr><?php endif;?></table></div></section>
<?php include "footer.php"; ?>
