<?php
    include('./db_conn.php');
    $id = $_POST['id'];
    $email = $_POST['email'];
    $content = $_POST['content'];
    $passwd = $_POST['passwd'];
    $reDate = date('Y-m-d H:i:s');;

    $sql = "insert into memo (email, content, passwd, reDate) values('$email','$content','$passwd', '$$reDate')";

    if (mysqli_query($conn, $sql)){
        echo "저장되었습니다";
    }

?>