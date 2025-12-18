<!-- 2. Write a PHP script that sets a cookie named user_color with a value chosen by the user (e.g., "red", "blue", "green"). Then create another page that reads this cookie and displays:

              “Your selected color is: (value)”. -->
<!-- user_color.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['color'])) {
    $color = $_POST['color'];
    // Set the cookie to expire in 30 days
    setcookie("user_color", $color, time() + (30 * 24 * 60 * 60));
    // Redirect to the same page to avoid form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Color Selection</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; }
        label { margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Select Your Favorite Color</h1>
    <form method="POST" action="">
        <label for="color">Choose a color:</label>
        <select name="color" id="color" required>
            <option value="">--Select--</option>
            <option value="red">Red</option>
            <option value="blue">Blue</option>
            <option value="green">Green</option>
            <option value="yellow">Yellow</option>
            <option value="purple">Purple</option>
        </select>
        <input type="submit" value="Submit">
    </form>

    <?php
    if (isset($_COOKIE['user_color'])) {
        $user_color = htmlspecialchars($_COOKIE['user_color']);
        echo "<p>Your selected color is: <strong>$user_color</strong></p>";
    } else {
        echo "<p>No color selected yet.</p>";
    }
    ?>
</body>
</html>

