<?php
// echo "First PHP";
$num1=3;
$num2=5;
$sum=0;
echo $num1. "과".$num2."합은".$num1+$num2;
echo "<br/>";
echo "<hr/>";
//1부터 10까지의 합 출력 for문 사용
for($i=1; $i<=10; $i++){
    $sum+=$i;
}
echo $sum;
?>