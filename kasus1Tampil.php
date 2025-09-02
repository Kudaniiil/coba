<?php
    $url = "localhost";
    $user = "root";
    $passwd = "";
    $db = "toko";
    $conn = mysqli_connect($url, $user, $passwd, $db);

    $result = mysqli_query($conn, "SELECT * FROM list_barang");

    
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>". $row['code_id']. "</td>";
        echo "<td>". $row['Name']. "</td>";
        echo "<td>". $row['Price']. "</td>";
        echo "<td>". $row['stock']. "</td>";
        echo "</tr>";
    }

    echo "</table>";


?>