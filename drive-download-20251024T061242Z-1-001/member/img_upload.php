<?php
$f_name= $_FILES['userfile']['name'];
$f_size= $_FILES['userfile']['size'];
$f_tmpName= $_FILES['userfile']['tmp_name'];
$f_type= $_FILES['userfile']['type'];

echo $f_size."a" .$f_tmpName;

$file=addslashes(file_get_contents($_FILES['userfile']['tmp_name']));
$conn=mysqli_connect('localhost', 'test', '1111', 'testdb');

if($conn){
    echo "sucess";
}
else{
    echo "fail";
}공부해라 임채이

$sql="insert into image_upload1(name,content,size) values('$f_name','$file',$f_size)";

mysqli_query($conn, $sql);



// insert into image_upload(name,content,size) values('$f_name','$file',$f_size);
//쿼리날리기
//종료

?>  