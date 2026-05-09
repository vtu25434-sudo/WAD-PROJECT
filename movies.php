<?php
session_start();
include('config.php');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Add rating
if(isset($_POST['rate'])) {
    $movie_id = $_POST['movie_id'];
    $rating_value = $_POST['rating'];
    $user_id = $_SESSION['user_id'];

    $check = $conn->query("SELECT * FROM ratings WHERE user_id=$user_id AND movie_id=$movie_id");
    if($check->num_rows > 0){
        $conn->query("UPDATE ratings SET rating_value=$rating_value WHERE user_id=$user_id AND movie_id=$movie_id");
    } else {
        $conn->query("INSERT INTO ratings (user_id, movie_id, rating_value) VALUES ($user_id, $movie_id, $rating_value)");
    }
}

// Add comment
if(isset($_POST['comment'])) {
    $movie_id = $_POST['movie_id'];
    $comment_text = $_POST['comment_text'];
    $user_id = $_SESSION['user_id'];

    $conn->query("INSERT INTO comments (user_id, movie_id, comment_text) VALUES ($user_id, $movie_id, '$comment_text')");
}

// Fetch movies
$movies = $conn->query("SELECT * FROM movies");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie List - Movie Review System</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
        }

        header {
            background-color: rgba(0, 0, 0, 0.4);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        }

        header h2 {
            margin: 0;
            font-size: 26px;
            text-shadow: 0 0 8px #00c3ff;
        }

        header a {
            text-decoration: none;
            background: linear-gradient(90deg, #007bff, #00c3ff);
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        header a:hover {
            background: linear-gradient(90deg, #00c3ff, #007bff);
            transform: scale(1.05);
        }

        .movie-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px; /* space between movies */
            padding: 40px 20px;
        }

        .movie-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            width: 230px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
            text-align: center;
            backdrop-filter: blur(8px);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .movie-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 195, 255, 0.4);
        }

        .movie-card img {
            width: 100%;
            border-radius: 10px;
            height: 300px;
            object-fit: cover;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.4);
        }

        .movie-card h3 {
            margin: 12px 0 8px;
            font-size: 18px;
            color: #fff;
        }

        .movie-card p {
            margin: 5px 0;
            color: #dcdcdc;
        }

        form {
            margin-top: 10px;
        }

        input[type="number"], textarea {
            width: 100%;
            border: none;
            border-radius: 8px;
            padding: 8px;
            font-size: 14px;
            margin-top: 5px;
            outline: none;
        }

        button {
            background: linear-gradient(90deg, #007bff, #00c3ff);
            border: none;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        button:hover {
            background: linear-gradient(90deg, #00c3ff, #007bff);
            transform: scale(1.05);
        }

        textarea {
            resize: none;
            height: 50px;
        }

        .comments {
            text-align: left;
            margin-top: 10px;
            font-size: 14px;
            color: #fff;
        }

        .comments p {
            margin: 5px 0;
        }

        .comments b {
            color: #00c3ff;
        }

        @media (max-width: 600px) {
            .movie-card {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<header>
    <h2>🎬 Movie List</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="movie-container">
<?php
while($movie = $movies->fetch_assoc()){
    echo "<div class='movie-card'>";
    echo "<h3>".$movie['title']." (".$movie['release_year'].")</h3>";
    echo "<p>Genre: ".$movie['genre']."</p>";

    if(!empty($movie['poster_url'])){
        echo "<img src='".$movie['poster_url']."' alt='".$movie['title']." poster'>";
    } else {
        echo "<img src='default_poster.jpg' alt='No poster available'>";
    }

    if(isset($_SESSION['user_id'])){
        // Rating form
        echo "<form method='post' action=''>
                <input type='hidden' name='movie_id' value='".$movie['movie_id']."'>
                <label>Rate (1–5):</label>
                <input type='number' name='rating' min='1' max='5' required>
                <button type='submit' name='rate'>Submit</button>
              </form>";

        // Comment form
        echo "<form method='post' action=''>
                <input type='hidden' name='movie_id' value='".$movie['movie_id']."'>
                <textarea name='comment_text' placeholder='Add a comment...' required></textarea><br>
                <button type='submit' name='comment'>Submit</button>
              </form>";
    } else {
        echo "<p><i>Login to rate or comment</i></p>";
    }

    // Show comments
    $comments = $conn->query("SELECT c.comment_text, u.name FROM comments c 
                              JOIN users u ON c.user_id=u.user_id 
                              WHERE c.movie_id=".$movie['movie_id']);
    if($comments->num_rows > 0){
        echo "<div class='comments'><b>Comments:</b><br>";
        while($c = $comments->fetch_assoc()){
            echo "<p><b>".$c['name'].":</b> ".$c['comment_text']."</p>";
        }
        echo "</div>";
    }

    echo "</div>";
}
?>
</div>

</body>
</html>
