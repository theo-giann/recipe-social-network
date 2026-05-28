<?php
session_start();
include "config.php";
// Μήνυμα για επιτυχία ή αποτυχία στο ανέβασμα συνταγής

$message = "";
// Αν ο χρήστης δεν είναι συνδεδεμένος, τον στέλνουμε στο login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
// Έλεγχος αν η φόρμα συνταγής έχει σταλεί
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["user_id"];
    $title = $_POST["title"];
    $description = $_POST["description"];
    $ingredients = $_POST["ingredients"];
    $instructions = $_POST["instructions"];
// Αποθήκευση της εικόνας στον φάκελο uploads
    $image_name = $_FILES["image"]["name"];
    $image_tmp = $_FILES["image"]["tmp_name"];
    $image_path = "uploads/" . $image_name;

    if (move_uploaded_file($image_tmp, $image_path)) {
        // Εισαγωγή της συνταγής στη βάση δεδομένων
        $sql = "INSERT INTO recipes (user_id, title, description, ingredients, instructions, image)
                VALUES ('$user_id', '$title', '$description', '$ingredients', '$instructions', '$image_path')";

        if (mysqli_query($conn, $sql)) {
            $message = "Recipe uploaded successfully!";
        } else {
            $message = "Database error: " . mysqli_error($conn);
        }
    } else {
        $message = "Image upload failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Recipe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Recipe Social Network</h1>

    <nav>
            <a href="index.php">Home</a>

    <?php if (isset($_SESSION["user_id"])): ?>
        <a href="profile.php">Profile</a>
        <a href="add_recipe.php">Add Recipe</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    <?php endif; ?>

    </nav>
</header>

<main>
    <h2>Add New Recipe</h2>

    <p><?php echo $message; ?></p>

    <form method="POST" action="add_recipe.php" enctype="multipart/form-data" onsubmit="return validateRecipeForm()">
    <input type="text" id="title" name="title" placeholder="Recipe title" required>
    <br><br>

    <textarea id="description" name="description" placeholder="Short description" required></textarea>
    <br><br>

    <textarea id="ingredients" name="ingredients" placeholder="Ingredients" required></textarea>
    <br><br>

    <textarea id="instructions" name="instructions" placeholder="Instructions" required></textarea>
    <br><br>

    <input type="file" id="image" name="image" accept="image/*" required>
    <br><br>

    <button type="submit">Upload Recipe</button>
</form>
</main>
<script src="script.js"></script>
</body>
</html>