<?php
$idx = $_GET['idx']; // id값이 들어있음

//1.디비연동
include('./db_conn.php');
//2. $sql=쿼리날리기
$sql = "select * from member where id = $idx;";

//3.mysqli_query함수실행
$result = mysqli_query($conn, $sql);

//4.mysqli_fetch_row
$re = mysqli_fetch_row($result);

//5.출력
echo "<table>";
echo "<tr>";
echo "<td>$re[0]</td>";
echo "<td>$re[1]</td>";
echo "<td>$re[2]</td>";
echo "<td>$re[4]</td>";
echo "<td>$re[5]</td>";
echo "<td>$re[6]</td>";
echo "</tr>";
echo "</table>";
?>
<span style="padding:5px"><a href="update_form.php?idx=<?= $re[0] ?>">수정</a></span><a href="delete_check.php?idx=<?=$re[0] ?>">삭제</a>