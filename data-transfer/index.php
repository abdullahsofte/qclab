<?php
// Create connection
$conn = new mysqli('localhost', 'root','', 'tools_mulitvendor');
$conn1 = new mysqli('localhost', 'root','', 'tools');

// Check connection
if ($conn->connect_error || $conn1->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    die("Connection failed: " . $conn1->connect_error);
}


$sql = "SELECT * FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . "<br>";
        echo "Name: " . $row["title"] . "<br>";
        echo "Price: " . $row["price"] . "<br>";
        // Add more fields as needed
        echo "<br>";
    }
} else {
    echo "0 results";
}


$conn->close();
?>
