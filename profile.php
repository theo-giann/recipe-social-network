<?php
session_start();
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM recipes WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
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
    <h2>My Profile</h2>

    <p>Welcome, <strong><?php echo $_SESSION["username"]; ?></strong></p>

    <h2>My Recipes</h2>

    <div class="recipes-container">
        <?php while ($recipe = mysqli_fetch_assoc($result)): ?>
            <div class="recipe-card">
                <img src="<?php echo $recipe["image"]; ?>" alt="Recipe image">

                <h3><?php echo $recipe["title"]; ?></h3>

                <p><?php echo $recipe["description"]; ?></p>

                <a href="recipe.php?id=<?php echo $recipe["id"]; ?>">View Recipe</a>
            </div>
        <?php endwhile; ?>
    </div>
</main>

</body>
</html>