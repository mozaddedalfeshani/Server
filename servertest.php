<?php
//connecting to database system
include 'db_connection.php';

if($_SERVER['request_method']==='post')
{
	$username = $_POST['username'];
	$password=$_post['password'];

	$query="INSERT INTO users (username,password) VALUES ('$username"
}

?>