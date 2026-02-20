<!DOCTYPE html>
<html>
<head>
    <title>Login Process</title>
</head>
<body>
    <?php
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    echo "Login sebagai: $username";
    echo "<br>";
    echo "Password: $password";
    echo "<br>";
    echo "<a href='login.php'>Kembali</a>";
    ?>
</body>
</html>