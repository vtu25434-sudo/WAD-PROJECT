<?php
session_start();

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Movie Review System</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #141E30, #243B55);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            overflow: hidden;
        }

        .logout-container {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 50px 70px;
            text-align: center;
            box-shadow: 0 0 25px rgba(0, 173, 181, 0.3), 
                        0 0 50px rgba(0, 173, 181, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            animation: fadeIn 1.2s ease-in-out;
        }

        .logout-container:hover {
            box-shadow: 0 0 35px rgba(0, 173, 181, 0.6), 
                        0 0 60px rgba(0, 173, 181, 0.4);
        }

        .header {
            position: absolute;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 28px;
            font-weight: bold;
            color: #00adb5;
            text-shadow: 0 0 10px rgba(0, 173, 181, 0.7);
        }

        h2 {
            margin-bottom: 30px;
            font-size: 26px;
            color: #ffffff;
            text-shadow: 0 0 15px rgba(0, 173, 181, 0.5);
        }

        .btn {
            background-color: #00adb5;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 0 15px rgba(0, 173, 181, 0.4);
            transition: 0.3s;
            margin: 10px;
            width: 150px;
        }

        .btn:hover {
            background-color: #019ca3;
            box-shadow: 0 0 25px rgba(0, 173, 181, 0.8);
        }

        .btn-container {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="header">🎬 Movie Review System</div>

    <div class="logout-container">
        <h2>Are you sure you want to log out?</h2>
        <div class="btn-container">
            <form method="POST">
                <button type="submit" name="logout" class="btn">Yes, Logout</button>
            </form>
            <a href="movies.php" class="btn">Cancel and Go Back</a>
        </div>
    </div>
</body>
</html>
