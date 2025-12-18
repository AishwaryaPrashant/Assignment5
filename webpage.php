<!-- 1.Create a PHP webpage that uses file inclusion to display a common header and footer.
Requirements:

Create a file header.php containing a simple heading and navigation menu.
Create a file footer.php containing a copyright message.
Create a file home.php that includes both header and footer using the include statement.
Display your main page content in the middle of the included header and footer. -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background-color: #4CAF50; color: white; padding: 10px 0; text-align: center; }
        nav a { margin: 0 15px; color: white; text-decoration: none; }
        footer { background-color: #f1f1f1; text-align: center; padding: 10px 0; position: fixed; width: 100%; bottom: 0; }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to My Website</h1>
        <nav>
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <footer>
        <p>&copy; 2024 My Website. All rights reserved.</p>
    </footer>
</body>
</html>

<?php
include 'header.php';
?>
    <main style="padding: 20px; margin-bottom: 60px;">
        <h2>Main Content</h2>
        <p>This is the main content of the homepage. Here you can find various information about our website.</p>
    </main>
<?php
include 'footer.php';
?>



