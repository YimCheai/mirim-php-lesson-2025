<?php
$conn=mysqli_connect('localhost', 'test', '1111', 'testdb');
$sql="delete from member where id=3";
//mysql_query()
mysqli_query($conn, $sql);
?>

<script>alert("삭제되었습니다!!");</script>
<meta http-equiv="refresh" content="0;url=member.html">