<?php

$host = "localhost";
$user = "root";
$password = "";
$databaseName = "cabaltea_jenny";

$connection = new mysqli($host, $user, $password, $databaseName);

$query= "SELECT * from login_authentication";
$result = mysqli_query($connection, $query);

$username = $_POST['username'];
$password = $_POST['password'];

While ($row = mysqli_fetch_array ($result)) {

    if ($username == $row['username'] && $password == $row['password']) {
       echo "<script> alert('You Successfully login')</script>";
       header('location: home.php');
    
    } else{
        echo "<script> 
        alert('Incorrect Input');
        window.location='index.php'
        </script>";
    }
}

?>