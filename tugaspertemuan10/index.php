<!DOCTYPE html>
<html>
<head>
    <title>Halaman Login</title>
</head>
<body>
    <h2>Login Sistem Toko Buku</h2>
    <form action="proses_login.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required placeholder="Masukkan username"><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required placeholder="Masukkan password"><br><br>
        
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>