<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>perpustakaan | SMK Negeri 1 Sayung</title>
</head>
<body>
    <h3>Form Tambah Petugas</h3>
    <br>
    <form action="halaman/petugas/petugastambah_aksi.php" method="post">
        <table>
            <tr>
                <td>ID Petugas</td>
                <td><input type="text" name="idpetugas" placeholder="Masukan ID Petugas"></td>
            </tr>
            <tr>
                <td>Nama Petugas</td>
                <td><input type="text" name="namapetugas" placeholder="Masukan Nama Petugas"></td>
            </tr>
            <tr>
                <td>Nomer HP</td>
                <td><input type="text" name="hp" placeholder="Masukan Nomer HP"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" placeholder="Masukan Username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="text" name="password" placeholder="Password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>