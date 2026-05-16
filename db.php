<?php
$conn = mysqli_connect("localhost", "root", "root", "babycare");
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>
