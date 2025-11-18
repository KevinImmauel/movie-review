<?php
$conn = mysqli_connect("localhost", "root", "", "reviews_db");

$id = $_GET['id'];

if (isset($_POST['submit_comment'])) {
    $name = $_POST['user_name'];
    $text = $_POST['comment_text'];
    $sql = "INSERT INTO comments (movie_id, user_name, comment_text) VALUES ($id, '$name', '$text')";
    mysqli_query($conn, $sql);
}

$movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id = $id"));

$comments = mysqli_query($conn, "SELECT * FROM comments WHERE movie_id = $id");
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $movie['title']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Back to Home</a>

        <div class="details">
            <img src="<?php echo $movie['image_url']; ?>" width="250">
            <div class="info">
                <h1><?php echo $movie['title']; ?></h1>
                <p><?php echo $movie['description']; ?></p>

                <hr>
                
                <h3>Add Your Review</h3>
                <form method="POST">
                    <input type="text" name="user_name" placeholder="Your Name" required><br>
                    <textarea name="comment_text" placeholder="Write your review..." required></textarea><br>
                    <button type="submit" name="submit_comment">Post Comment</button>
                </form>
            </div>
        </div>

        <div class="comments-list">
            <h3>User Reviews</h3>
            <?php while($c = mysqli_fetch_assoc($comments)) { ?>
                <div class="comment-item">
                    <strong><?php echo $c['user_name']; ?>:</strong>
                    <span><?php echo $c['comment_text']; ?></span>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>