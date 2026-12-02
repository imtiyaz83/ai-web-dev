
<?php

require_once "config/config.php";

// Check POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $mobile = trim($_POST['mobile'] ?? '');

    // Basic validation
    if (empty($name) || empty($email) ||
        empty($password) || empty($mobile)) {

        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address.");
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL query
    $sql = "INSERT INTO users (name, email, password, mobile)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Query preparation failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param(
        "ssss",
        $name,
        $email,
        $hashedPassword,
        $mobile
    );

    // Execute query
    if ($stmt->execute()) {

        echo "<h1>Registration Successful!</h1>";

        echo "User ID: " . $stmt->insert_id . "<br>";
        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Mobile: " . htmlspecialchars($mobile) . "<br>";

        echo "<p>Your record has been saved successfully.</p>";

        header("Location: register.php?status=success");
        exit();

    } else {

        if ($conn->errno == 1062) {
            echo "This email address is already registered.";
        } else {
            echo "Registration Failed: " .
                 htmlspecialchars($stmt->error);
        }
    }

    // Close statement
    $stmt->close();

} else {

    echo "Invalid Request";

}

// Close connection
$conn->close();

?>
