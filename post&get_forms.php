<?php
// Function to validate email
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate age
function is_valid_age($age) {
    return is_numeric($age) && $age > 0;
}

$errors = [];
$name = $email = $age = "";

// Detect request method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $age   = $_POST["age"] ?? "";
    $methodUsed = "POST";
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["submit"])) {
    $name  = $_GET["name"] ?? "";
    $email = $_GET["email"] ?? "";
    $age   = $_GET["age"] ?? "";
    $methodUsed = "GET";
}

// Only validate if form was submitted
if (!empty($name) || !empty($email) || !empty($age)) {

    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!is_valid_email($email)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($age)) {
        $errors[] = "Age is required.";
    } elseif (!is_valid_age($age)) {
        $errors[] = "Age must be a positive number.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>GET and POST Form</title>
</head>
<body>

<h2>POST Form</h2>
<form method="POST" action="post&get_forms.php">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    <input type="submit" value="Submit via POST">
</form>

<hr>

<h2>GET Form</h2>
<form method="GET" action="post&get_forms.php">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    Age: <input type="text" name="age" required><br><br>
    <input type="submit" name="submit" value="Submit via GET">
</form>

<hr>

<?php
// Show results
if (!empty($methodUsed)) {
    echo "<h3>Form submitted using $methodUsed</h3>";

    if (count($errors) > 0) {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    } else {
        echo "<p style='color:green;'>Form is valid!</p>";
        echo "Name: $name <br>";
        echo "Email: $email <br>";
        echo "Age: $age <br>";
    }
}
?>

</body>
</html>
