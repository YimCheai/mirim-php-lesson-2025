<?php
$a=$_GET['idx'];

include('./db_conn.php');
$sql="select * from member where id=$a";
$result=mysqli_query($conn, $sql);
$re=mysqli_fetch_row($result);

?>
<form method="post" action="update.php">
    <table>
        <tr><td>ID</td><td><input type="text" name="id" value="<?= $re[0]?>" disabled></td></tr>
            <td><input type="hidden" name="id" value="<?= $re[0]?>" ></td>
        <tr><td>mail</td><td><input type="text" name="email" value="<?= $re[1]?>" ></td></tr>
        <tr><td>name</td><td><input type="text" name="name" value="<?= $re[2]?>" ></td></tr>
     <tr>
                                    <td>지역</td>
                                    <td><select name="region">
                                        <option value="seoul">서울</option>
                                        <option value="busan">부산</option>
                                        <option value="daegu">대구</option>
                                    </select></td>
                                </tr>
                                <tr>
                                    <td>성별</td>
                                    <td><input type="radio" value="male" name="gender" style="width:10px; height:10px">남성
                                    <input type="radio" value="female" name="gender" style="width:10px; height:10px">여성</td>
                                </tr>
    </table>
    <button type="submit">수정완료</button>