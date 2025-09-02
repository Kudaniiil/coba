<form action="insert.php" method="post" enctype="multipart/form-data">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    Jenis Kelamin:
    <input type="radio" name="jk" value="P" required>Perempuan
    <input type="radio" name="jk" value="L">Laki - Laki<br>
    Tanggal Lahir: <input type="date" name="tanggal" required><br>
    Foto: <input type="file" name="foto" accept="image/*" required><br>
    <input type="submit" value="Registrasi">
</form>