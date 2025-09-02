<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        Nama Barang : <br>
        <input type="text" name="keyword" > <br>
        <input type="radio" name="like" id=""> ASC
        <input type="radio" name="like" id=""> DES
        
        <br>
        <input type="submit" value="Search">

    </form>
    <?php
           $url = "localhost";
           $user = "root";
           $passwd = "";
           $db = "toko";
           $conn = mysqli_connect($url, $user, $passwd, $db);
       
           // Jika tombol search ditekan
           if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['keyword'])) {
               $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);
               $sort = isset($_POST['sort']) ? $_POST['sort'] : 'ASC';
       
               $query = "SELECT * FROM list_barang WHERE Name LIKE '%$keyword%' ORDER BY Name $sort";
               $result = mysqli_query($conn, $query);
       
               if (mysqli_num_rows($result) > 0) {
                   echo "<h3>Hasil Pencarian: '$keyword' (Urutan: $sort)</h3>";
                   echo "<table border='1' cellpadding='8'>";
                   echo "<tr><th>Code ID</th><th>Nama Barang</th><th>Price</th><th>Stock</th></tr>";
       
                   while ($row = mysqli_fetch_assoc($result)) {
                       echo "<tr>";
                       echo "<td>{$row['code_id']}</td>";
                       echo "<td>{$row['Name']}</td>";
                       echo "<td>{$row['Price']}</td>";
                       echo "<td>{$row['stock']}</td>";
                       echo "</tr>";
                   }
       
                   echo "</table>";
               } else {
                   echo "<p>Tidak ditemukan barang dengan nama '$keyword'.</p>";
               }
           }
        ?>
</body>
</html>