<?php
    $title = "Home";
    $header = "Welcome to My Biography";
?>

<html>
    <head>
        <title><?php echo $title; ?></title>
    </head>

    <body>
        <h1><?php echo $header; ?></h1>

        <p>
            Welcome to my biography website. This website introduces who I am,
            my background, and some of my hobbies and interests.
        </p>

        <img src="images/intro.jpg" width="300">

        <h2>Navigation</h2>

        <a href="index.php">Home</a>
        <br>
        <a href="about.php">About Me</a>
        <br>
        <a href="hobbies.php">Hobbies</a>
    </body>
</html>