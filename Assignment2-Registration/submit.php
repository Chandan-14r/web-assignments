<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

function clean($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$fullname   = clean($_POST["fullname"] ?? "");
$usn        = strtoupper(clean($_POST["usn"] ?? ""));
$email      = clean($_POST["email"] ?? "");
$phone      = clean($_POST["phone"] ?? "");
$dob        = clean($_POST["dob"] ?? "");
$department = clean($_POST["department"] ?? "");
$gender     = clean($_POST["gender"] ?? "");
$address    = nl2br(clean($_POST["address"] ?? ""));
$tracks     = isset($_POST["tracks"]) ? array_map('clean', $_POST["tracks"]) : ["None Selected"];
$regId      = "REG-" . date("Y") . "-" . rand(1000, 9999);
$timestamp  = date("d M Y, h:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation | <?php echo $regId; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-banner">
            <span class="status-pill">Registration Successful</span>
            <h2>Application Confirmation Slip</h2>
            <p>Reference ID: <strong><?php echo $regId; ?></strong> | Submitted on <?php echo $timestamp; ?></p>
        </div>

        <table class="output-table">
            <tr>
                <th>Applicant Name</th>
                <td><?php echo $fullname; ?></td>
            </tr>
            <tr>
                <th>USN / Roll Number</th>
                <td><?php echo $usn; ?></td>
            </tr>
            <tr>
                <th>Department</th>
                <td><?php echo $department; ?></td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td><?php echo $dob; ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?php echo $gender; ?></td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><?php echo $email; ?></td>
            </tr>
            <tr>
                <th>Mobile Number</th>
                <td>+91 <?php echo $phone; ?></td>
            </tr>
            <tr>
                <th>Selected Tracks</th>
                <td>
                    <?php foreach ($tracks as $track): ?>
                        <span class="badge-tag"><?php echo $track; ?></span>
                    <?php endforeach; ?>
                </td>
            </tr>
            <tr>
                <th>Residential Address</th>
                <td><?php echo $address; ?></td>
            </tr>
        </table>

        <div class="action-bar">
            <button onclick="window.print()" class="submit-btn">Print Slip</button>
            <a href="index.html" class="back-btn">Register Another Student</a>
        </div>
    </div>
</body>
</html>
