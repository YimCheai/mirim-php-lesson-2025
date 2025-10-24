<?php
file_put_contents("data3.txt", "mary had a little lamb");
$content = file_get_contents("data3.txt");
echo $content;
?>