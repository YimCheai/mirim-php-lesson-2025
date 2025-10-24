<style>
    div {
        border: 1px solid red;
        font-size: 3rem;
    }

    
</style>

<?php
// 1. strlen
$str = "PHP is a popular general-popular general-purpose scripting languages";
echo "<div>strlen의 용법 ".strlen($str)."</div>";
echo "<br/>";
?>

<?php

//strpos
$myString = "mango";
$findme = "n";
$pos = strpos($myString, $findme);
echo "위치는 ", $pos."</br>";
?>

<?php
//substr
$temp = substr('hellophpwelcome', 5, 5);
echo $temp;

?>
<?php
//explode
$pizza = "Mary:had:a:little:Lamb:and:She:loved:it:50";
//explode를 써서 :를 기준으로 쪼개서 배열 arr에 넣어봐::
//배열 출력
$pieces = explode(":", $pizza);

foreach($pieces as $values) {
    echo $values;


}
?>

<?php
//implode 배열을: 구분자를 기준으로 문자열로 변환
$arr=array("lastname", "email", "phone");
$temp=implode(",",$arr); //$temp: string
echo "temp"
?>

<?php
//replace
$txt="you should eat fruits, should not buy";
$result=str_replace('should','could',$txts);
echo $result;
?>