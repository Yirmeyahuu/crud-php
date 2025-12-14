<?php
require_once "db.php";

$old_invoice = $_POST['old_invoice'];
$invoice = $_POST['invoice'];
$cn = $_POST['cn'];
$item = $_POST['item'];
$price = $_POST['price'];
$quan = $_POST['quan'];
$bill = $price * $quan;

$sql = "UPDATE sales SET invoice='$invoice', cusname='$cn', item='$item', price='$price', quantity='$quan', bill='$bill' WHERE invoice='$old_invoice'";

if(mysqli_query($con, $sql)){
    echo "<center>";
    echo "<h1>Record Updated Successfully</h1>";
    echo "<a href='update.php'>Back to Update</a> | ";
    echo "<a href='index.html'>Home</a>";
    echo "</center>";
} else {
    echo "Error: " . mysqli_error($con);
}
?>