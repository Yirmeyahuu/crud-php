<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delete Records</title>
    <style>
        table{
            border-collapse: collapse;
            width: 80%;
        }
        table,th,td,tr{
            border: 2px solid black;
            text-align: center;
        }
    </style>
</head>
<body>
    <center>
        <h1>Delete Sales Records</h1>
        <table>
            <tr>
                <th>Invoice No</th>
                <th>Customer Name</th>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Bill</th>
                <th>Action</th>
            </tr>
            <?php
            require_once "db.php";
            $sql = "SELECT * FROM sales";
            $result = mysqli_query($con, $sql);

            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>" .$row['invoice']. "</td>";
                echo "<td>" .$row['cusname']. "</td>";
                echo "<td>" .$row['item']. "</td>";
                echo "<td>" .$row['price']. "</td>";
                echo "<td>" .$row['quantity']. "</td>";
                echo "<td>" .$row['bill']. "</td>";
                echo "<td><a href='delete_process.php?invoice=".$row['invoice']."'>Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <a href="index.html">Home</a>
</body>
</html>