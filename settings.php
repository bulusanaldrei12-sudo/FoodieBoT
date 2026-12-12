<?php require 'includes/auth.php';need();$u=$_SESSION['uid'];
if($_SERVER['REQUEST_METHOD']=='POST'){$a=$_POST['a']??'';$me=q("SELECT * FROM users WHERE id=?",'i',$u)[0];
 if($a=='biz'&&trim($_POST['v'])!==''){q("UPDATE users SET business_name=? WHERE id=?",'si',trim($_POST['v']),$u);flash('Business name updated.');}
 elseif($a=='user'&&preg_match('/^\w{3,50}$/',$_POST['v']??'')){$x=q("UPDATE users SET username=? WHERE id=?",'si',$_POST['v'],$u);flash($x->errno?'Username taken.':'Username changed.',!$x->errno);}
 elseif($a=='pw'&&password_verify($_POST['old']??'',$me['password_hash'])&&strlen($_POST['v']??'')>=6){q("UPDATE users SET password_hash=? WHERE id=?",'si',password_hash($_POST['v'],PASSWORD_DEFAULT),$u);flash('Password changed.');}
 elseif($a=='clear'){q("DELETE FROM transactions");flash('All records cleared.');}
 else flash('Invalid input (password needs 6+ characters and the correct current password).',false);
 go('settings.php');}
head('Settings');?>
<form method="post" class="card row"><input type="hidden" name="a" value="biz"><input name="v" placeholder="Business Name" required><button class="btn">Save Business Name</button></form>
<form method="post" class="card row"><input type="hidden" name="a" value="user"><input name="v" placeholder="New Username" required><button class="btn">Change Username</button></form>
<form method="post" class="card row"><input type="hidden" name="a" value="pw"><input type="password" name="old" placeholder="Current Password" required><input type="password" name="v" placeholder="New Password" required><button class="btn">Change Password</button></form>
<form method="post" class="card" data-confirm="This permanently deletes ALL transactions. Continue?"><input type="hidden" name="a" value="clear"><button class="btn danger">Clear All Records</button></form><?php foot();
