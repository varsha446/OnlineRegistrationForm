<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$fullname = clean($_POST["fullname"]);
$email = clean($_POST["email"]);
$mobile = clean($_POST["mobile"]);
$dob = clean($_POST["dob"]);
$gender = clean($_POST["gender"]);
$college = clean($_POST["college"]);
$course = clean($_POST["course"]);
$year = clean($_POST["year"]);
$address = clean($_POST["address"]);
$pincode = clean($_POST["pincode"]);

if (
    $fullname === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $mobile) ||
    !preg_match("/^[0-9]{6}$/", $pincode)
) {
    exit("Invalid form information. Please go back and check your entries.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Student Registration Portal</h1>
    <p>Application Submission Status</p>
</header>

<main class="container">
    <h2>✓ Application Submitted Successfully!</h2>
    <p class="subtitle">Thank you, <?php echo $fullname; ?>. Your details are displayed below.</p>

    <h3>Personal Information</h3>
    <p><strong>Full Name:</strong> <?php echo $fullname; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Mobile:</strong> <?php echo $mobile; ?></p>
    <p><strong>Date of Birth:</strong> <?php echo $dob; ?></p>
    <p><strong>Gender:</strong> <?php echo $gender; ?></p>

    <h3>Educational Information</h3>
    <p><strong>College:</strong> <?php echo $college; ?></p>
    <p><strong>Course:</strong> <?php echo $course; ?></p>
    <p><strong>Year:</strong> <?php echo $year; ?></p>

    <h3>Address Information</h3>
    <p><strong>Address:</strong> <?php echo nl2br($address); ?></p>
    <p><strong>PIN Code:</strong> <?php echo $pincode; ?></p>

    <br>
    <a href="index.html" class="home-link">Back to Registration Form</a>
</main>

<footer>
    <p>&copy; 2026 Student Registration Portal</p>
</footer>
</body>
</html>
