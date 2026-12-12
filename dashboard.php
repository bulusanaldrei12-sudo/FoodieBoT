<?php require 'includes/auth.php';head('Dashboard');
$t=st("WHERE DATE(created_at)=CURDATE()");$a=st();
$best=q("SELECT food_name,SUM(qty) n FROM transactions GROUP BY food_name ORDER BY n DESC LIMIT 1")[0]??null;
$days=q("SELECT DATE(created_at) d,SUM(revenue) r FROM transactions GROUP BY d ORDER BY d DESC LIMIT 7");?>
<p>👋 Welcome! Today is <?=date('l, F j, Y')?></p>
<div class="grid"><div class="card">Today's Revenue<b><?=peso($t['r'])?></b></div><div class="card">Today's Profit<b><?=peso($t['p'])?></b></div><div class="card">Total Sales<b><?=peso($a['r'])?></b></div><div class="card">Total Transactions<b><?=$a['t']?></b></div></div>
<div class="card">🏆 Best-Selling Food: <b><?=$best?h($best['food_name']).' ('.$best['n'].' sold)':'No sales yet'?></b></div>
<div class="card"><canvas id="ch" height="90"></canvas></div>
<h3>Recent Transactions</h3><?php tbl(array_map(fn($r)=>[$r['id'],h($r['customer']),h($r['food_name']),$r['qty'],peso($r['revenue']),peso($r['profit']),$r['created_at']],q("SELECT * FROM transactions ORDER BY id DESC LIMIT 5")),['ID','Customer','Food','Qty','Revenue','Profit','Date']);?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>new Chart(ch,{type:'bar',data:{labels:<?=json_encode(array_reverse(array_column($days,'d')))?>,datasets:[{label:'Daily Sales (₱)',data:<?=json_encode(array_map('floatval',array_reverse(array_column($days,'r'))))?>,backgroundColor:'#38bdf8',borderRadius:8}]}})</script>
<?php foot();
