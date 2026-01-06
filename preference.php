<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';

if (isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + 86400 * 30);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Theme Preference</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>

<body class="<?php echo $theme; ?>">

<div class="container">
    <h2>Select Theme</h2>

    <form method="post">
        <label>Choose Theme</label>

        <select name="theme">
            <option value="light" <?php if ($theme == 'light') echo 'selected'; ?>>
                Light Mode
            </option>
            <option value="dark" <?php if ($theme == 'dark') echo 'selected'; ?>>
                Dark Mode
            </option>
        </select>

        <button type="submit">Save Preference</button>
    </form>
</div>

</body>
</html>
