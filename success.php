
<?php
session_start();

if (!isset($_SESSION["student"])) {
    header("Location: index.html");
    exit();
}

$student = $_SESSION["student"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Registration Successful!</h1>

    <p class="subtitle">
        Your student registration details have been submitted.
    </p>

    <h3>Student Details</h3>

    <div class="details">

        <p><strong>Full Name:</strong>
            <?= $student["fullname"] ?></p>

        <p><strong>Email:</strong>
            <?= $student["email"] ?></p>

        <p><strong>Phone:</strong>
            <?= $student["phone"] ?></p>

        <p><strong>Date of Birth:</strong>
            <?= $student["dob"] ?></p>

        <p><strong>Gender:</strong>
            <?= $student["gender"] ?></p>

        <p><strong>Course:</strong>
            <?= $student["course"] ?></p>

        <p><strong>College:</strong>
            <?= $student["college"] ?></p>

        <p><strong>Address:</strong>
            <?= nl2br($student["address"]) ?></p>

    </div>

    <button onclick="window.location.href='index.html'">
        Back to Registration
    </button>

</div>

</body>
</html>
