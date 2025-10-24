<?php
//1.디비연결
$idx = $_GET['idx']; 
include('./db_conn.php');

//2. sql=delete
//delete from member where id=;
$sql="delete from member where id=$idx";
mysqli_query($conn, $sql);

//4. deleted 출력
echo "deleted"

//5.화면전환

//table에서 삭제되었는지 확인

?>

<!-- echo "ip주소";
echo $_SERVER["REMOTE_ADR"]; -->