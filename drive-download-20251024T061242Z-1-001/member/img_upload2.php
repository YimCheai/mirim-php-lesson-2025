<?php

$upload_dir='upload/';

$f_name=$_FILES['userfile']['name'];
$f_size=$_FILES['userfile']['size'];
$f_tmpName=$_FILES['userfile']['tmp_name'];
$f_type=$_FILES['userfile']['type'];

if(!is_dir($upload_dir)) {
    mkdir($upload_dir);
}
$upload_file=$upload_dir.$f_name;
move_uploaded_file($_FILES['userfile']['tmp_name'],$upload_file);

$conn=mysqli_connect('localhost', 'test', '1111', 'testdb');

$sql = "insert into image_upload2 values('$f_name', '$upload_file')";
mysqli_query($conn, $sql);
mysqli_close($conn);


?>

<a href="show.php">이미지보기</a>
<a href="show2.php">이미지보기</a>