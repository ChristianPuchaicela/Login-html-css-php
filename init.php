<?php
//echo '<pre>'.print_r($_POST,true).'</pre>';
$username = $_POST['username'];
$password = $_POST['password'];
$checkRemember = isset($_POST['checkRemember']) ? $_POST['checkRemember'] : false;

if($checkRemember){
    setcookie('c_username',$username, 0);
    setcookie('c_password',$password, 0);
    setcookie('c_checkRemember', $checkRemember, 0);
}else {
    if(isset($_COOKIE)) {
        foreach($_COOKIE as $key => $value) {
            setcookie($key, '', 1);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
            </svg>
        </div>
        
        <h1>¡Welcome again!</h1>
        <span class="username"><?php echo htmlspecialchars($username); ?></span>
        
        <p class="success-message">
            Your session has been successfully started. Enjoy your experience.
        </p>

        <a href="index.php" class="logout-btn">Log Out</a>

        <div class="decorative-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>
</body>
</html>