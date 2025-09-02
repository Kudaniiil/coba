
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
</head>
<body>
    <?php include 'kasus1Tampil.php';?>
    <h2>Form Add New Barang</h2>
    <form action="" method="get">
        Code ID: <input type="number" name="id_barang"> <br>
        Nama Barang: <input type="text" name="nama_barang"> <br>
        Price: <input type="number" name="price"> <br>
        Stock: <input type="number" name="stock"> <br>
        <input type="submit" value="Insert" name="Submit">
    </form>

    <?php
        $url = "localhost";
        $user = "root";
        $passwd = "";
        $db = "toko";
        $conn = mysqli_connect($url, $user, $passwd, $db);

        $id = $_GET['id_barang'];
        $nama_barang = $_GET['nama_barang'];
        $price = $_GET['price'];
        $stock = $_GET['stock'];

        $query = mysqli_query($conn,"INSERT INTO list_barang VALUES($id,'$nama_barang',$price,$stock)");
    ?>
</body>
</html>