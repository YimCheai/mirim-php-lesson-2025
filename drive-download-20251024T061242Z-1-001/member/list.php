<style>
    table, tr, td{
        border:1px solid red;
    }
    </style>
<?php
// $email = $_POST['email'];
// $passwd = $_POST['passwd'];

$conn = mysqli_connect("localhost", "test", "1111", "testdb");

$sql = "select * from member order by id desc";

$result = mysqli_query($conn, $sql);
$length = mysqli_num_rows($result);
echo "<table>";
for ($i = 0; $i < $length; $i++) {
    echo "<tr>";
    $re = mysqli_fetch_row($result);

    echo '<td>'. $re[0] . "</td>";
    echo "<td><a href='detail.php?idx=$re[0]'>$re[1]</a></td>";
    echo '<td>'. $re[6] . "</td>";
    echo "</tr>";
}
echo "</table>";


mysqli_close($conn)

    ?>
