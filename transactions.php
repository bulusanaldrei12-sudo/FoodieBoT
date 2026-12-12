<?php require 'includes/auth.php';need();
if($_SERVER['REQUEST_METHOD']=='POST'){$id=(int)($_POST['id']??0);$cu=trim($_POST['customer']??'');$qt=(int)($_POST['qty']??0);
 if($cu===''||$qt<1){flash('Customer name and quantity (1 or more) are required.',false);go('transactions.php'.($id?"?edit=$id":''));}
 if($id){$x=q("SELECT * FROM transactions WHERE id=?",'i',$id)[0]??null;if(!$x)go('sales-history.php');$rv=$x['unit_price']*$qt;$cp=$x['unit_cost']*$qt;
  q("UPDATE transactions SET customer=?,qty=?,revenue=?,capital=?,profit=? WHERE id=?",'sidddi',$cu,$qt,$rv,$cp,$rv-$cp,$id);flash('Transaction updated!');go('sales-history.php');}
 $p=q("SELECT * FROM products WHERE id=?",'i',(int)($_POST['product_id']??0))[0]??null;
 if(!$p){flash('Select a food product.',false);go('transactions.php');}
 $rv=$p['price']*$qt;$cp=$p['cost']*$qt;
 q("INSERT INTO transactions(customer,product_id,food_name,qty,unit_price,unit_cost,revenue,capital,profit,created_at) VALUES(?,?,?,?,?,?,?,?,?,NOW())",'sisiddddd',$cu,$p['id'],$p['name'],$qt,$p['price'],$p['cost'],$rv,$cp,$rv-$cp);
 flash('Transaction saved! 🎉');go('transactions.php');}
head('New Transaction');$e=isset($_GET['edit'])?q("SELECT * FROM transactions WHERE id=?",'i',(int)$_GET['edit'])[0]??null:null;?>
<form method="post" class="card" id="tf"><input type="hidden" name="id" value="<?=$e['id']??0?>">
<input name="customer" placeholder="Customer Name" value="<?=h($e['customer']??'')?>" required>
<?php if($e){?><p><?=h($e['food_name'])?> @ <?=peso($e['unit_price'])?> (capital <?=peso($e['unit_cost'])?>)</p><span id="up" hidden><?=$e['unit_price']?></span><span id="uc" hidden><?=$e['unit_cost']?></span>
<?php }else{?><select name="product_id" id="pid" required><option value="">Select Food Product</option><?php foreach(q("SELECT * FROM products ORDER BY name")as$p)echo"<option value='{$p['id']}' data-p='{$p['price']}' data-c='{$p['cost']}'>".h($p['name'])."</option>";?></select><?php }?>
<input name="qty" id="qty" type="number" min="1" placeholder="Quantity" value="<?=$e['qty']??1?>" required>
<p>Selling Price: <b id="sp">₱0.00</b> | Capital Cost: <b id="cc">₱0.00</b></p><p>Revenue: <b id="rv">₱0.00</b> | Capital: <b id="cp">₱0.00</b> | Profit: <b id="pf">₱0.00</b></p><p>🕒 <?=date('M j, Y g:i A')?> (Asia/Manila)</p>
<button class="btn glow">Save Transaction</button> <a class="btn" href="<?=$e?'sales-history.php':'transactions.php'?>">Cancel</a></form><?php foot();
