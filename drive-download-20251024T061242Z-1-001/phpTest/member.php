<?php
$a= $_POST["userid"];
$b= $_POST["userpass"];
$c= $_POST["username"];
//사용자가 입력한 값을 member테이블에 insert
// 1.연결 mysql_connect()
// 2. insert 쿼리 사용 mysql_query()
// 3. 종료 mysqli_close()

include('./db_conn.php');
$sql="insert into member(userid, passwd, username) values(null, '$a', '$b',  '$c')";
mysqli_query($conn, $sql);
mysqli_close($conn);

?>

<meta http-equiv="refresh" content="0;url=member.html">