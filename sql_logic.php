<?php
$host= "localhost";
$username="root";
$password="";
$database_name= "testdatabase";
$connection = new mysqli($host,$username,$password,$database_name);
if(isset($_POST["search"])){
    $username = $_POST["username"];
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows>=1){
        echo "login data true";
    }else{
        echo "login data false";
    }
}