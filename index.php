<!DOCTYPE html>
<html>
<head>
    <title>Fitness Zone - Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</head>
<body>

<div class="container">
    <h1>FITNESS ZONE</h1>
    <h2>Gym Membership Registration</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<div class='success'>";
        echo "<h2>Registration Successful!</h2>";
        echo "<p><b>Name:</b> " . htmlspecialchars($_POST["name"]) . "</p>";
        echo "<p><b>Email:</b> " . htmlspecialchars($_POST["email"]) . "</p>";
        echo "<p><b>Phone:</b> " . htmlspecialchars($_POST["phone"]) . "</p>";
        echo "<p><b>Gender:</b> " . htmlspecialchars($_POST["gender"]) . "</p>";
        echo "<p><b>Fitness Goal:</b> " . htmlspecialchars($_POST["goal"]) . "</p>";
        echo "<p><b>Membership:</b> " . htmlspecialchars($_POST["plan"]) . "</p>";
        echo "</div>";
    } else {
    ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="name" id="name" required>

        <label>Email</label>
        <input type="email" name="email" id="email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" id="phone" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Fitness Goal</label>
        <select name="goal" required>
            <option value="">Select Goal</option>
            <option>Weight Loss</option>
            <option>Muscle Building</option>
            <option>General Fitness</option>
            <option>Strength Training</option>
        </select>

        <label>Membership Plan</label>
        <select name="plan" required>
            <option value="">Select Plan</option>
            <option>Monthly</option>
            <option>Quarterly</option>
            <option>Yearly</option>
        </select>

        <button type="submit">Register Now</button>

    </form>

    <?php } ?>
</div>

</body>
</html>