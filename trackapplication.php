<!-- 3. Create a PHP application that tracks how many times a user has visited a specific page during their current browsing session.

Requirements:


Start a session using session_start().

Create or update a session variable named visit_count.

Each time the user refreshes or revisits the page, increase the count by 1.

Display a message like:

“You have visited this page X times in this session.”

Add a button or link that resets the counter by clearing the specific session variable. -->
<!-- trackapplication.php -->
<?php
session_start();
if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 0;
}
if (isset($_POST['reset'])) {
    $_SESSION['visit_count'] = 0;
} else {
    $_SESSION['visit_count']++;
}
$visit_count = $_SESSION['visit_count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visit Tracker</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 400px; margin: auto; text-align: center; }
        button { padding: 10px 20px; font-size: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Page Visit Tracker</h1>
        <p>You have visited this page <strong><?php echo $visit_count; ?></strong> times in this session.</p>
        <form method="POST" action="">
            <button type="submit" name="reset">Reset Counter</button>
        </form>
    </div>
</body>
</html>

