<?php
$host="localhost";
$username="root";
$password="";
$databaseName="database_sql_injection";

$connection = new mysqli($host,$username,$password,$databaseName);

if(isset($_POST["search"])){
    $username=$_POST["username"];

    $sql = "SELECT * FROM users WHERE username = '$username'";

    $result = $connection->query($sql);
    if($result->num_rows>=1){
        echo "login successfully";
    }else{
        echo "login fail";
    }
}
 

?>