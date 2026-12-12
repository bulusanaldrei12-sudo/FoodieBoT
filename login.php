<?php require 'includes/auth.php';
if(!q("SELECT id FROM users LIMIT 1"))q("INSERT INTO users(username,password_hash,business_name) VALUES('admin',?,'Foodie Bot Shop')",'s',password_hash('admin123',PASSWORD_DEFAULT));
if($_SERVER['REQUEST_METHOD']=='POST'){$u=trim($_POST['username']??'');$r=q("SELECT * FROM users WHERE username=?",'s',$u)[0]??null;
 if($r&&password_verify($_POST['password']??'',$r['password_hash'])){session_regenerate_id(true);$_SESSION['uid']=$r['id'];flash('Login successful! Welcome back!');go('dashboard.php');}
 flash('Incorrect username or password.',false);go('login.php');}
if(!empty($_SESSION['uid']))go('dashboard.php');
head('Login',false);?>
<div class="center"><h1 class="logo">FOODIE BOT</h1><div id="robot" class="big"></div><form method="post" class="card" style="max-width:340px;margin:auto"><input name="username" placeholder="Username" required><div class="pw"><input id="pw" type="password" name="password" placeholder="Password" required><button type="button" onclick="pw.type=pw.type=='password'?'text':'password'">👁</button></div><button class="btn glow">Login</button></form></div><div id="toast"></div><script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script><script>window.WAVE=1</script><script src="assets/js/script.js"></script></body></html>
