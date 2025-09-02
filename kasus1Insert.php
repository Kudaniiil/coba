<?php
      $url = "localhost";
      $user = "root";
      $passwd = "";
      $db = "toko";
      $conn = mysqli_connect($url, $user, $passwd, $db);


      $sql_insert = "INSERT INTO list_barang (code_id,Name, Price, Stock)
      VALUES 
      (1,'Coat', 500, 10),
      (2,'Jeans', 120, 20),
      (3,'Shirt', 100, 35),
      (4,'Vest', 90, 15)";

      if (mysqli_query($conn, $sql_insert)) {
        echo "Data berhasil diInsert!";
      }
?>