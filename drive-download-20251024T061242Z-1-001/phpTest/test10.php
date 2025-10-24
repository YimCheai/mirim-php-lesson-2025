<form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
    name: <input type="text" name="name"><br/>
    <button type="submit">입력완료</button>
</form>
<form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
    age: <input type="text" age="age"><br/>
    <button type="submit">입력완료</button>
</form>
<?php
if(!isset($_POST['name'])){
    exit;
}
echo $_POST['name'];

if(!isset($_POST['age'])){
    exit;
}
echo $_POST['age'];
?>