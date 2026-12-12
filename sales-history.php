<?php require 'includes/auth.php';need();
if(isset($_POST['del'])){q("DELETE FROM transactions WHERE id=?",'i',(int)$_POST['id']);flash('Transaction deleted.');go('sales-history.php');}
$s='%'.($_GET['s']??'').'%';$d=$_GET['d']??'';
$rows=q("SELECT * FROM transactions WHERE (customer LIKE ? OR food_name LIKE ?) AND (?='' OR DATE(created_at)=?) ORDER BY id DESC",'ssss',$s,$s,$d,$d);
if(isset($_GET['csv'])){header('Content-Type: text/csv');header('Content-Disposition: attachment; filename=sales.csv');$o=fopen('php://output','w');fputcsv($o,['ID','Customer','Food','Qty','Revenue','Capital','Profit','Date']);foreach($rows as$r)fputcsv($o,[$r['id'],$r['customer'],$r['food_name'],$r['qty'],$r['revenue'],$r['capital'],$r['profit'],$r['created_at']]);exit;}
head('Sales History');?>
<form class="row"><input name="s" placeholder="🔍 Search" value="<?=h($_GET['s']??'')?>"><input type="date" name="d" value="<?=h($d)?>"><button class="btn">Filter</button><a class="btn" href="?csv=1&s=<?=urlencode($_GET['s']??'')?>&d=<?=h($d)?>">Export Excel (CSV)</a></form>
<?php tbl(array_map(fn($r)=>[$r['id'],h($r['customer']),h($r['food_name']),$r['qty'],peso($r['revenue']),peso($r['capital']),peso($r['profit']),$r['created_at'],"<a href='transactions.php?edit={$r['id']}'>✏️ Edit</a> <form method='post' style='display:inline' data-confirm='Delete this transaction?'><input type='hidden' name='id' value='{$r['id']}'><button name='del' class='lnk'>🗑</button></form>"],$rows),['ID','Customer','Food','Qty','Revenue','Capital','Profit','Date & Time','Actions']);foot();
