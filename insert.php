<?php

require_once "db.php";

$in=$_POST['invoice'];
$cn=$_POST['cn'];
$item=$_POST['item'];
$price=$_POST['price'];
$quan=$_POST['quan'];
$bill=$price*$quan;

$sql="INSERT INTO sales(invoice, cusname, item, price, quantity, bill) VALUES ('$in','$cn','$item','$price','$quan','$bill');";

mysqli_query($con, $sql);
    echo "<center>";
    echo "<h1>Added a Record</h1>";
    echo "<a href='index.html'>Home</a>";
?>