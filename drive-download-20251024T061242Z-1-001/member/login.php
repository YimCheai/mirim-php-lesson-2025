<?php
include('db_conn.php');
$email = $_POST['email'];
$passwd = $_POST['passwd'];

$sql = "select * from member where email = '$email';";
$result = mysqli_query($conn, $sql);
$re = mysqli_fetch_row($result);

if ($email == $re[1] & $passwd == $re[3]) {
    echo "로그인되었습니다<br>";
    // $ip = $_SERVER['REMOTE_ADDR'];
    // echo "IP 주소 : $ip";
} else {
    echo "다시 입력하십시오.";
}

mysqli_close($conn)

?>
<meta http-equiv="refresh" content="3;url=list.php">