<?php require 'includes/auth.php';need();
if($_SERVER['REQUEST_METHOD']=='POST'){$id=(int)($_POST['id']??0);
 if(isset($_POST['del'])){q("DELETE FROM products WHERE id=?",'i',$id);flash('Food deleted.');go('products.php');}
 $n=trim($_POST['name']??'');$p=(float)($_POST['price']??0);$c=(float)($_POST['cost']??-1);
 if($n===''||$p<=0||$c<0){flash('Enter a name, a price above 0 and a valid capital cost.',false);go('products.php');}
 if($id)q("UPDATE products SET name=?,price=?,cost=? WHERE id=?",'sddi',$n,$p,$c,$id);else q("INSERT INTO products(name,price,cost) VALUES(?,?,?)",'sdd',$n,$p,$c);
 flash('Food saved!');go('products.php');}
head('Food Management');$e=isset($_GET['edit'])?q("SELECT * FROM products WHERE id=?",'i',(int)$_GET['edit'])[0]??null:null;$s='%'.($_GET['s']??'').'%';?>
<form method="post" class="card row"><input type="hidden" name="id" value="<?=$e['id']??0?>"><input name="name" placeholder="Food Name" value="<?=h($e['name']??'')?>" required><input name="price" type="number" step="0.01" min="0.01" placeholder="Selling Price" value="<?=$e['price']??''?>" required><input name="cost" type="number" step="0.01" min="0" placeholder="Capital Cost" value="<?=$e['cost']??''?>" required><button class="btn"><?=$e?'Update':'Add'?> Food</button></form>
<form class="row"><input name="s" placeholder="🔍 Search food" value="<?=h($_GET['s']??'')?>"><button class="btn">Search</button></form>
<?php tbl(array_map(fn($r)=>[h($r['name']),peso($r['price']),peso($r['cost']),"<a href='?edit={$r['id']}'>✏️ Edit</a> <form method='post' style='display:inline' data-confirm='Delete this food?'><input type='hidden' name='id' value='{$r['id']}'><button name='del' class='lnk'>🗑 Delete</button></form>"],q("SELECT * FROM products WHERE name LIKE ? ORDER BY name",'s',$s)),['Food Name','Selling Price','Capital Cost','Actions']);foot();
