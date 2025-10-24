<?php
//id가져오기
$idx=$_POST['id'];
$email=$_POST['email'];
$name=$_POST['name'];
$region=$_POST['region'];
$gender=$_POST['gender'];

//디비연동
include('./db_conn.php');
$sql="update member set email='$email', name = '$name', region='$region', gender = '$gender' where id=$idx";
echo "updated!";

mysqli_close($conn);

//1.디비변경


//echo "<script>location.href='index.html'</script>";


?>