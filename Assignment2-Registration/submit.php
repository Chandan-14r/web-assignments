<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

function clean($data) {
    return htmlspecialchars(stripslashes(trim((string)$data)), ENT_QUOTES, 'UTF-8');
}

$fullname        = clean($_POST["fullname"] ?? "");
$usn             = strtoupper(clean($_POST["usn"] ?? ""));
$email           = clean($_POST["email"] ?? "");
$phone           = clean($_POST["phone"] ?? "");
$dob             = clean($_POST["dob"] ?? "");
$department      = clean($_POST["department"] ?? "");
$semester        = clean($_POST["semester"] ?? "Not Specified");
$emergencyPhone  = clean($_POST["emergency_phone"] ?? "");
$gender          = clean($_POST["gender"] ?? "Not Specified");
$mode            = clean($_POST["mode"] ?? "In-Person");
$portfolioUrl    = clean($_POST["portfolio_url"] ?? "");
$addressRaw      = trim((string)($_POST["address"] ?? ""));
$address         = nl2br(clean($addressRaw));
$tracks          = isset($_POST["tracks"]) && is_array($_POST["tracks"]) ? array_map('clean', $_POST["tracks"]) : ["None Selected"];

$errors = [];
if (strlen($fullname) < 3) $errors[] = "Full Name must be at least 3 characters.";
if (strlen($usn) < 4) $errors[] = "USN / Roll Number is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid Email Address is required.";
if (!preg_match('/^\d{10}$/', $phone)) $errors[] = "Valid 10-digit Mobile Number is required.";
if (empty($dob)) $errors[] = "Date of Birth is required.";
if (empty($department)) $errors[] = "Department is required.";
if (strlen($addressRaw) < 5) $errors[] = "Residential Address is required.";

$regId     = "REG-" . date("Y") . "-" . rand(1000, 9999);
$timestamp = date("d M Y, h:i A");
$verifyHash = strtoupper(substr(hash('sha256', $regId . "|" . $usn . "|" . $timestamp), 0, 12));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo empty($errors) ? "Registration Confirmation | $regId" : "Validation Error"; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="receipt-container">
        <?php if (!empty($errors)): ?>
            <header class="receipt-banner">
                <span class="status-pill" style="background:#dc2626;">Submission Incomplete</span>
                <h2>Please Fix the Following Details</h2>
                <p>Some required fields were missing or invalid.</p>
            </header>
            <div style="padding:1.8rem 2rem;">
                <ul style="padding-left:1.25rem; line-height:1.8; color:#dc2626;">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo $err; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="action-bar">
                <a href="index.html" class="back-btn">Back to Registration Form</a>
            </div>
        <?php else: ?>
            <header class="receipt-banner">
                <span class="status-pill">
                    <svg class="check-svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 13l4 4L19 7" />
                    </svg>
                    Registration Successful
                </span>
                <h2>Application Confirmation Slip</h2>
                <div class="receipt-meta">
                    <span>Reference ID: <strong id="refIdText"><?php echo $regId; ?></strong></span>
                    <button type="button" class="copy-id-btn" id="copyRefBtn">Copy ID</button>
                    <span>| Submitted on <?php echo $timestamp; ?></span>
                </div>
            </header>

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
                    <th>Department &amp; Semester</th>
                    <td><?php echo $department; ?> (<?php echo $semester; ?>)</td>
                </tr>
                <tr>
                    <th>Participation Mode</th>
                    <td><span class="badge-tag"><?php echo $mode; ?></span></td>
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
                <?php if (!empty($emergencyPhone)): ?>
                <tr>
                    <th>Emergency Contact</th>
                    <td>+91 <?php echo $emergencyPhone; ?></td>
                </tr>
                <?php endif; ?>
                <?php if (!empty($portfolioUrl)): ?>
                <tr>
                    <th>GitHub / Portfolio</th>
                    <td><a href="<?php echo $portfolioUrl; ?>" target="_blank" rel="noopener noreferrer"><?php echo $portfolioUrl; ?></a></td>
                </tr>
                <?php endif; ?>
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
                <tr>
                    <th>Verification Code</th>
                    <td><span class="verify-hash">VERIFIED • <?php echo $verifyHash; ?></span></td>
                </tr>
            </table>

            <div class="action-bar">
                <button type="button" onclick="window.print()" class="submit-btn">Print / Save PDF</button>
                <button type="button" id="downloadTxtBtn" class="secondary-btn">Download Slip (.txt)</button>
                <a href="index.html" class="back-btn">Register Another</a>
            </div>

            <script>
                document.getElementById("copyRefBtn").addEventListener("click", function () {
                    const btn = this;
                    const refId = document.getElementById("refIdText").textContent;
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(refId).then(function () {
                            btn.textContent = "Copied!";
                            setTimeout(function () { btn.textContent = "Copy ID"; }, 1800);
                        });
                    }
                });

                document.getElementById("downloadTxtBtn").addEventListener("click", function () {
                    const lines = [
                        "STUDENT REGISTRATION CONFIRMATION SLIP",
                        "======================================",
                        "Reference ID : <?php echo $regId; ?>",
                        "Submitted On : <?php echo $timestamp; ?>",
                        "Verify Code  : <?php echo $verifyHash; ?>",
                        "Name         : <?php echo addslashes($fullname); ?>",
                        "USN          : <?php echo addslashes($usn); ?>",
                        "Department   : <?php echo addslashes($department); ?> (<?php echo addslashes($semester); ?>)",
                        "Mode         : <?php echo addslashes($mode); ?>",
                        "Email        : <?php echo addslashes($email); ?>",
                        "Phone        : +91 <?php echo addslashes($phone); ?>",
                        "Tracks       : <?php echo addslashes(implode(', ', $tracks)); ?>"
                    ];
                    const blob = new Blob([lines.join("\n")], { type: "text/plain;charset=utf-8" });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement("a");
                    a.href = url;
                    a.download = "<?php echo $regId; ?>.txt";
                    a.click();
                    URL.revokeObjectURL(url);
                });
            </script>
        <?php endif; ?>
    </main>
</body>
</html>
