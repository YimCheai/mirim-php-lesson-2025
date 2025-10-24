<script>
function imageView(url) {
    if(url) {
    alert(url);
        var imgW = document.getElementById('img1').naturalWidth;

        var imgH = document.getElementById('img1').naturalHeight;

        var imgWindow = window.open("", "image_view", "width="+imgW+", height="+imgH);

        imgWindow.document.write("<img src='"+url+"' width=300,height=500>");

    }
}
</script>

<?php
$conn=mysqli_connect("localhost","test","1111","testdb");

$query = "SELECT * FROM image_upload2";
$result = mysqli_query($conn, $query);
$count=mysqli_num_rows($result);
echo "<ul>";
 for($i=0;$i<$count;$i++) {
     $re= mysqli_fetch_row($result);
        echo '<li style=\'float:left; margin: 2px;list-style-type:none;\'>';
        echo "<img id='img1' src=$re[1] width='100px' height='100px' onclick='imageView($re[1])'><br/>";
         echo ($re[0]);
        echo '</li>';
 }
echo "</ul>";
?>