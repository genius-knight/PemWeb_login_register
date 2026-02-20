<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    <form action="register_process.php" method="post">
        <label>Username:
            <input type="text" name="username">
        </label><br>
        <label>Password:
            <input type="password" name="password">
        </label><br>
        <input type="submit" value="Register">
    </form>
    
    <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
</body>
</html>