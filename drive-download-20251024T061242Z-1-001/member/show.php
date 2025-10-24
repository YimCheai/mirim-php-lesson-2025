<?php
include("db_conn.php");
$sql = "SELECT * FROM image_upload2";
$result = mysqli_query($conn, $sql);
for ($i = 0; $i<mysqli_num_rows($result); $i++) {
    $re = mysqli_fetch_row($result);
    echo "<img src='$re[1]'>";
}
?>