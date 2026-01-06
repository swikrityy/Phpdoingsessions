<?php 
// echo $_POST['message'];
// echo "<br>";
// echo $_POST['number'];
// echo "<br>";
// echo $_POST['text'];
// echo "<br>";
//echo $_POST['message'];
// echo "<br>";

$txt=$_POST['text'];
if($txt=="swikrity"){
    echo'<script>alert("You are authenticated")</script>';

}else{
     echo'<script>alert("Imposter alert!!")</script>';
}
?>
?>