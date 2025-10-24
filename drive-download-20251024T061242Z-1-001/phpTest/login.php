<?php
$id = $_POST['userId'];
// echo "아이디는".$id."<br/>";
echo "아이디는 ${id} <br/>";

$pw1 = $_POST['userPasswd'];
$pw2 = $_POST['userPasswdCheck'];

if($pw1 != $pw2) {
    echo "<script>alert('비밀번호가 일치하지않습니다.');history.go(-1);</script>";
}else{
    echo "비밀번호는 ${pw2} </br>";
}

$name = $_POST['name'];
echo "성명은 ${name} </br>";

$gender1 = $_POST['male'];
$gender2 = $_POST['female']

if($gender1=="male"){
    echo "성별은 ${gender1}";
}else{
    echo "성별은 ${gender2}";
}
?>