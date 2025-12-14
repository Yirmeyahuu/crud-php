<?php
require_once "db.php";

$invoice = $_GET['invoice'];
$sql = "SELECT * FROM sales WHERE invoice='$invoice'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update Form</title>
</head>
<body>
    <center>
    <h1>Update Record</h1>
    <form action="update_process.php" method="POST">
        <input type="hidden" name="old_invoice" value="<?php echo $row['invoice']; ?>">
        Invoice No: <input type="text" name="invoice" value="<?php echo $row['invoice']; ?>"><br>
        Customer Name: <input type="text" name="cn" value="<?php echo $row['cusname']; ?>"><br>
        Item: <input type="text" name="item" value="<?php echo $row['item']; ?>"><br>
        Price: <input type="text" name="price" value="<?php echo $row['price']; ?>"><br>
        Quantity: <input type="text" name="quan" value="<?php echo $row['quantity']; ?>"><br>
        <input type="submit" value="Update">
    </form>
    <a href="update.php">Back</a>
    </center>
</body>
</html>