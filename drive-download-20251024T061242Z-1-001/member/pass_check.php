<?php
    include('./db_conn.php');

    $idx=$_GET['idx']
    $sql = "select passwd from member where idx = '$idx';";
    $result = mysqli_query($conn, $sql);
    $re = mysqli_fetch_row($result);
    
    if($passwd==$re[0]){
        echo "먀먀먀먀먀먀먀먀!!!!!!!!!!!!!!!!!!!!!!우웩!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!웁스!!!!!!!!!!!!!!!!!!!!!!!!!!"
    }


?>