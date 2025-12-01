
<?php
$host = "localhost";
$user = "root";
$password="";
$database = "restaurant2";


$conn2 =new mysqli ($host,$user,$password,$database);

if($conn2){
    echo "connection sucessful";
}
else{
    echo "connection failed";
}
?>