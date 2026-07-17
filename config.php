<?php
$conn = mysqli_connect("localhost", "root", "YOUR_DB_PASSWORD_HERE", "chatapp");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>