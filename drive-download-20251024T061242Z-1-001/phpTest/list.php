<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<link rel="stylesheet" href="list.css">

<table class = "table table-hover">
    <h2>MemberList</h2>
    <tr><td>id</td><td>userid</td><td>username</td></tr>
<?php
//1.연결
//2. $sql = select      id 기준으로 내림차순
//3. mysqli_query()

include('./db_conn.php');
$sql = "select * from member order by id desc";
$result=mysqli_query($conn,$sql);
$num=mysqli_num_rows($result);
for($i=0;$i<$num;$i++){
    $re=mysqli_fetch_row($result);
    echo '<tr>';
    echo '<td>'.$re[0].'</td>';
    echo "<td><a href='detail.php?idx=$re[0]'>$re[1]</a></td>";
    echo '<td>'.$re[3].'</td>';
    echo "</tr>";   
}

?>
</table>