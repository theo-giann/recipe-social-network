<?php
session_start();
include "config.php";

$sql = "SELECT recipes.*, users.username 
        FROM recipes 
        JOIN users ON recipes.user_id = users.id 
        ORDER BY recipes.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recipe Social Network</title>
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
    <h2>Welcome to our recipe community</h2>
    <p>Users can share recipes, view other recipes, like and comment.</p>

    <?php if (isset($_SESSION["username"])): ?>
        <p>You are logged in as <strong><?php echo $_SESSION["username"]; ?></strong></p>
    <?php else: ?>
        <p>You are browsing as a visitor.</p>
    <?php endif; ?>

    <h2>Latest Recipes</h2>

    <div class="recipes-container">
        <?php while ($recipe = mysqli_fetch_assoc($result)): ?>
            <div class="recipe-card">
                <img src="<?php echo $recipe['image']; ?>" alt="Recipe image">

                <h3><?php echo $recipe['title']; ?></h3>

                <p><?php echo $recipe['description']; ?></p>

                <p><strong>Uploaded by:</strong> <?php echo $recipe['username']; ?></p>

                <a href="recipe.php?id=<?php echo $recipe['id']; ?>">View Recipe</a>
            </div>
        <?php endwhile; ?>
    </div>
</main>

</body>
</html>