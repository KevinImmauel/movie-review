<?php
$conn = mysqli_connect("localhost", "root", "", "reviews_db");

$sql = "SELECT * FROM movies";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie Reviews</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🎬 Movie Reviews</h1>
        <div class="grid">            
            <?php
            while($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="card">
                    <img src="<?php echo $row['image_url']; ?>" alt="Poster">
                    <h3><?php echo $row['title']; ?></h3>
                    <a href="details.php?id=<?php echo $row['id']; ?>" class="btn">Rate & Review</a>
                </div>
            <?php } ?>

        </div>
    </div>
</body>
</html>

<!-- CREATE TABLE movies ( id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(100), image_url VARCHAR(255), description TEXT );
CREATE TABLE comments ( id INT AUTO_INCREMENT PRIMARY KEY, movie_id INT, user_name VARCHAR(50), comment_text TEXT );
INSERT INTO movies (title, image_url, description) VALUES ('Inception', 'images/inception.jpg', 'A thief who steals corporate secrets.'), ('Breaking Bad', 'images/break.jpg', 'A chemistry teacher turned drug dealer.'), ('The Dark Knight', 'images/thedark.jpg', 'Batman faces the Joker.'), ('Stranger Things', 'images/st.jpg', 'Kids face supernatural forces.'); -->
