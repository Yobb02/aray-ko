<?php
$conn = mysqli_connect("localhost","root", "","carl");
 if(!$conn){
    die("Connection Failed!");
 }
$Email=$_POST['Email'];
$Password=$_POST['Password'];

$sql= "SELECT * FROM minor WHERE Email = '$Email' AND Password = '$Password'";
$result= mysqli_query($conn, $sql);

if(mysqli_num_rows($result)> 0){
    echo"Success";
    header("Location:  home.html");
}else{
    echo"Login Failed";
}
mysqli_close($conn);










?>