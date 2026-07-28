<?php 

//Connnection variables
$host ="localhost";
$user = "root";
$password = "";
$db_name = "pm_news";

$conn = mysqli_connect($host,$user,$password,$db_name) OR die("Connection failed!");

$URL =  "http://localhost/9pm-news-site";

?>