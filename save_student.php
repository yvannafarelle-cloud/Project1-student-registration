<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $course = $_POST['course'];

    // Validation: check empty
    if (empty($full_name) || empty($email) || empty($phone) || empty($gender) || empty($course)) {
        die("Error: All fields are required. <a href='index.php'>Go Back</a>");
    }

    // BONUS: Prevent duplicate email
    $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        die("Error: This email already exists. <a href='index.php'>Go Back</a>");
    }
    $check->close();

    // Insert using Prepared Statement (safe from SQL Injection)
    $stmt = $conn->prepare("INSERT INTO students (full_name, email, phone, gender, course) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $full_name, $email, $phone, $gender, $course);

    if ($stmt->execute()) {
        echo "<h2>Student registered successfully!</h2>";
        echo "<a href='index.php'>Add Another Student</a> | <a href='students.php'>View All Students</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>