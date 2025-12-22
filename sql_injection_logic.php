<?php
$host="localhost";
$username="root";
$password="";
$databaseName="database_sql_injection";

$connection = new mysqli($host,$username,$password,$databaseName);

if(isset($_POST["search"])){

    $username = $_POST["username"];

    $stmt = $connection->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows >= 1){
        echo "login successfully";
    }else{
        echo "login fail";
    }
}

?>
