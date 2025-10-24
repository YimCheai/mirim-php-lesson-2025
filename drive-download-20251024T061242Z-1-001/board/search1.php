<?php
    //1.db연결
    include('./db_conn.php');
    $keyword = $_POST['keyword'];
    $option = $_POST['option'];
    //2.쿼리만들기

    if ($option == 'title+content') {
        $sql = "select * from board where title like '%$keyword%' or content like '%$keyword'";
    }
    else {
        $sql = "select * from board where $option like '%$keyword%'";
    }

    
    //3.쿼리날리기 
    $result = mysqli_query($conn, $sql);

    //4.한줄가지고오기 
    $num = mysqli_num_rows($result); 
    //for문으로 출력
    for ($i=0; $i<$num; $i++) {
        $re = mysqli_fetch_row($result);
        echo "$re[0]"."$re[1]";
    }
?>