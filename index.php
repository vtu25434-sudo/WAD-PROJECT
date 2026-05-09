<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Review System</title>
    <style>
        /* Background styling */
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            font-family: 'Poppins', sans-serif;
            color: #fff;
            overflow: hidden;
        }

        /* Floating animation for the container */
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Container styling */
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 50px 70px;
            border-radius: 20px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(8px);
            animation: float 3s ease-in-out infinite;
        }

        /* Title styling */
        .container h1 {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 25px;
            letter-spacing: 1px;
            color: #ffffff;
            text-shadow: 0 0 10px #00c3ff, 0 0 20px #00c3ff;
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 10px #00c3ff, 0 0 20px #00c3ff, 0 0 30px #007bff;
            }
            to {
                text-shadow: 0 0 20px #00c3ff, 0 0 40px #00c3ff, 0 0 60px #007bff;
            }
        }

        /* Stylish button */
        .container a {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background: linear-gradient(90deg, #007bff, #00c3ff);
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: bold;
            letter-spacing: 0.5px;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(0, 195, 255, 0.4);
            transition: all 0.3s ease;
        }

        .container a:hover {
            background: linear-gradient(90deg, #00c3ff, #007bff);
            transform: scale(1.08);
            box-shadow: 0 6px 15px rgba(0, 195, 255, 0.6);
        }

        /* Responsive styling for small devices */
        @media (max-width: 600px) {
            .container {
                padding: 30px 40px;
            }
            .container h1 {
                font-size: 28px;
            }
            .container a {
                font-size: 14px;
                padding: 10px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        echo "<h1>Hello, Movie Review System!</h1>";
        ?>
        <a href="http://localhost/movie_review_system/register.php">Go to Register Page</a>
    </div>
</body>
</html>
