<?php
require_once "db.php";

$invoice = $_GET['invoice'];
$sql = "DELETE FROM sales WHERE invoice='$invoice'";

if(mysqli_query($con, $sql)){
    echo "<center>";
    echo "<h1>Record Deleted Successfully</h1>";
    echo "<a href='delete.php'>Back to Delete</a> | ";
    echo "<a href='index.html'>Home</a>";
    echo "</center>";
} else {
    echo "Error: " . mysqli_error($con);
}
?>