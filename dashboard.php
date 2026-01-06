<?php
session_start();
$theme = $_COOKIE['theme'] ?? 'light';

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $theme; ?>">


<div class="container">
    <h2>Welcome 🎓</h2>

    <p><strong><?php echo $_SESSION['full_name']; ?></strong></p>

    <a href="dashboard.php?logout=true">
        <button style="margin-top:15px;">Logout</button>
    </a>
</div>

</body>
</html>
