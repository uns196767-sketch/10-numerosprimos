<?php
$primos = [];
for ($n = 2; count($primos) < 10; $n++) {
    $esPrimo = true;
    for ($i = 2; $i * $i <= $n; $i++) if ($n % $i == 0) $esPrimo = false;
    if ($esPrimo) $primos[] = $n;
}
?>
<h1>Los 10 primeros números primos</h1>
<ol><?php foreach ($primos as $p) echo "<li>$p</li>"; ?></ol>
