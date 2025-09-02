<?php
      $url = "localhost";
      $user = "root";
      $passwd = "";
      $db = "toko";
      $conn = mysqli_connect($url, $user, $passwd, $db);


      $sql_table = "CREATE TABLE list_barang(code_id int PRIMARY KEY, Name char(30), Price int, stock int)";
      if (mysqli_query($conn,$sql_table)) {
        echo "Table berhasil dibuat!";
      }
?>