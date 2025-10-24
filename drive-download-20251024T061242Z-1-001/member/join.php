<?php
// (html에서)사용자가 입력한 값을 변수에 저장
$email =  $_POST['email'];
$name =  $_POST['name'];
$passwd =  $_POST['passwd'];
$region =  $_POST['region'];
$gender =  $_POST['gender'];

$conn = mysqli_connect('localhost', 'test', '1111', 'testdb');
if($conn) {
    echo "sucess";
} else {
    echo "failed";
}

$date = date("Y-m-d"); // 지금 날짜 구하는 함수

$sql = "INSERT INTO member(email, name, passwd, region, gender, regDate) 
        VALUES('$email', '$name', '$passwd', '$region', '$gender', '$date')";
    mysqli_query($conn, $sql);
    echo "Inserted!!!!";
    mysqli_close($conn);
?>