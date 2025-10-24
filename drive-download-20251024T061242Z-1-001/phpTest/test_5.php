<?php
$fp = fopen("data2.txt", "w");
$cont = "아무말";
fwrite($fp, $cont);
fclose($fp);
?>