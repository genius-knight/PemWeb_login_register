<!DOCTYPE html>
<html>
<head>
    <title>Register Process</title>
</head>
<body>
    <?php
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    echo "Registering $username with password $password";
    echo "<br>";
    echo "<a href='login.php'>Ke halaman login</a>";
    ?>
</body>
</html>