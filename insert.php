<?php

include("connect.php");

$name = $_POST['name'];
$phone= $_POST['phone'];
$address= $_POST['address']

 $sql ="INSERT INTO customers (name,phone,adress) VALUES ('victory','673358481','Buea')";

 $respones = mysqli_query($conn2,$sql);

if ($respones){
    echo " inserted successfully";
}
else {
    echo "failed:";

}

?>