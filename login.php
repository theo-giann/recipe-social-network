<?php
session_start();
include "config.php";
// Μήνυμα για λάθος login ή λάθος κωδικό
$message = "";
// Έλεγχος αν η φόρμα login έχει σταλεί
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
// Αναζήτηση χρήστη με βάση το email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
// Έλεγχος αν ο κωδικός είναι σωστός
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            header("Location: index.php");
            exit();
        } else {
            $message = "Wrong password.";
        }
    } else {
        $message = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Recipe Social Network</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Recipe Social Network</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="add_recipe.php">Add Recipe</a>
    </nav>
</header>

<main>
    <h2>Login</h2>

    <p><?php echo $message; ?></p>

    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Email" required>
        <br><br>

        <input type="password" name="password" placeholder="Password" required>
        <br><br>

        <button type="submit">Login</button>
    </form>
</main>

</body>
</html>