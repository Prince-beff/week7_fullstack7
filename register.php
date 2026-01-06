<?php
include "db.php";
$theme = $_COOKIE['theme'] ?? 'light';
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = $_POST['student_id'];
    $full_name  = $_POST['full_name'];
    $password   = $_POST['password'];

    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash)
            VALUES (:student_id, :full_name, :password_hash)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':student_id' => $student_id,
        ':full_name' => $full_name,
        ':password_hash' => $password_hash
    ]);

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $theme; ?>">

<div class="container">
    <h2>Create Account</h2>

    <form method="post">
        <label>Student ID</label>
        <input type="text" name="student_id" required>

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
