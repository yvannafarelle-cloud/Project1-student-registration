<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Student Registration Form</h2>
    <a href="students.php">View All Students</a>
    <br><br>

    <form action="save_student.php" method="POST">
        <label>Student Full Name:</label>
        <input type="text" name="full_name" required>

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <label>Phone Number:</label>
        <input type="text" name="phone" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value=""></option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <label>Course of Study:</label>
        <select name="course" required>
            <option value=""></option>
            <option value="Software Engineering">Software Engineering</option>
            <option value="Networking">Networking</option>
            <option value="Accounting">Accounting</option>
            <option value="Cybersecurity">Cybersecurity</option>
        </select>

        <button type="submit">Submit</button>
    </form>
</div>
</body>
</html>