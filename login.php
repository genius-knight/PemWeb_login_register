<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form action="login_process.php" method="post">
        <label>Username:
            <input type="text" name="username">
        </label><br>
        <label>Password:
            <input type="password" name="password">
        </label><br>
        <input type="submit" value="Login">
    </form>
    
    <p>Belum punya akun? <a href="index.php">Register disini</a></p>
</body>
</html>