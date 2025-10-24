<?php
//1. 파일을 오픈한다.
    $fp = fopen("data.txt", "r");
//2. 원하는 작업을 한다.
    while(!feof($fp)){
        $char = fgetc($fp);
        echo $char;
    }
//3. 파일을 닫는다.
    fclose($fp);
?>

<h1>fgets</h1>
<?php
//1. 파일을 오픈한다.
    $fp = fopen("data.txt", "r");
//2. 원하는 작업을 한다.
    while(!feof($fp)){
        $str = fgets($fp);
        echo $str;
    }
//3. 파일을 닫는다.
    fclose($fp);
?>

<h1>fread</h1>
<?php
//1. 파일을 오픈한다.
    $fp = fopen("data.txt", "r");
//2. 원하는 작업을 한다.
    $txt = fread($fp, filesize("data.txt"));
    echo $txt;
//3. 파일을 닫는다.
    fclose($fp);
?>