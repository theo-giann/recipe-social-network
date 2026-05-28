<?php
session_start();
include "config.php";
// Αν δεν υπάρχει id συνταγής στο URL, επιστροφή στην αρχική

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}
// Παίρνουμε τα στοιχεία της συνταγής μαζί με το όνομα του χρήστη

$recipe_id = $_GET["id"];

$sql = "SELECT recipes.*, users.username 
        FROM recipes 
        JOIN users ON recipes.user_id = users.id 
        WHERE recipes.id = '$recipe_id'";

$result = mysqli_query($conn, $sql);
// Αν δεν βρεθεί η συνταγή, εμφανίζεται μήνυμα

if (mysqli_num_rows($result) == 0) {
    echo "Recipe not found.";
    exit();
}

$recipe = mysqli_fetch_assoc($result);
// Διαχείριση σχολίων και likes από συνδεδεμένους χρήστες
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];
    // Προσθήκη σχολίου

    if (isset($_POST["comment"])) {
        $comment = $_POST["comment"];

        $comment_sql = "INSERT INTO comments (recipe_id, user_id, comment)
                        VALUES ('$recipe_id', '$user_id', '$comment')";

        mysqli_query($conn, $comment_sql);
    }
    // Προσθήκη like, μόνο μία φορά ανά χρήστη

    if (isset($_POST["like"])) {
        $check_like = "SELECT * FROM likes 
                       WHERE recipe_id = '$recipe_id' AND user_id = '$user_id'";

        $like_result = mysqli_query($conn, $check_like);

        if (mysqli_num_rows($like_result) == 0) {
            $like_sql = "INSERT INTO likes (recipe_id, user_id)
                         VALUES ('$recipe_id', '$user_id')";

            mysqli_query($conn, $like_sql);
        }
    }

    header("Location: recipe.php?id=" . $recipe_id);
    exit();
}
// Παίρνουμε όλα τα σχόλια της συνταγής

$comments_sql = "SELECT comments.*, users.username
        FROM comments
        JOIN users ON comments.user_id = users.id
    WHERE comments.recipe_id = '$recipe_id'
        ORDER BY comments.created_at DESC";

$comments_result = mysqli_query($conn, $comments_sql);
// Μετράμε τα συνολικά likes της συνταγής
$likes_sql = "SELECT COUNT(*) AS total_likes FROM likes WHERE recipe_id = '$recipe_id'";
$likes_result = mysqli_query($conn, $likes_sql);
$likes_row = mysqli_fetch_assoc($likes_result);
$total_likes = $likes_row["total_likes"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $recipe["title"]; ?></title>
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
    <div class="recipe-details">
        <img src="<?php echo $recipe["image"]; ?>" alt="Recipe image">

        <h2><?php echo $recipe["title"]; ?></h2>

        <p><strong>Uploaded by:</strong> <?php echo $recipe["username"]; ?></p>

        <h3>Description</h3>
        <p><?php echo $recipe["description"]; ?></p>

        <h3>Ingredients</h3>
        <p><?php echo nl2br($recipe["ingredients"]); ?></p>

        <h3>Instructions</h3>
        <p><?php echo nl2br($recipe["instructions"]); ?></p>
        <h3>Likes</h3>
<p>Total likes: <?php echo $total_likes; ?></p>

<?php if (isset($_SESSION["user_id"])): ?>
    <form method="POST" action="recipe.php?id=<?php echo $recipe_id; ?>">
        <button type="submit" name="like">Like</button>
    </form>
<?php else: ?>
    <p>Please login to like this recipe.</p>
<?php endif; ?>
        <h3>Comments</h3>

<?php if (isset($_SESSION["user_id"])): ?>
    <form method="POST" action="recipe.php?id=<?php echo $recipe_id; ?>">
        <textarea name="comment" placeholder="Write a comment..." required></textarea>
        <br><br>
        <button type="submit">Post Comment</button>
    </form>
<?php else: ?>
    <p>Please login to write a comment.</p>
<?php endif; ?>

<div class="comments-section">
    <?php while ($comment = mysqli_fetch_assoc($comments_result)): ?>
        <div class="comment-box">
            <p><strong><?php echo $comment["username"]; ?>:</strong></p>
            <p><?php echo $comment["comment"]; ?></p>
        </div>
    <?php endwhile; ?>
</div>
    </div>
</main>

</body>
</html>