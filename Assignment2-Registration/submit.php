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

$regId      = "REG-" . date("Y") . "-" . rand(1000, 9999);
$timestamp  = date("d M Y, h:i A");
$verifyHash = strtoupper(substr(hash('sha256', $regId . "|" . $usn . "|" . $timestamp), 0, 12));

// Deterministic 5x5 verification matrix SVG from $verifyHash
function renderVerifySvg($hash) {
    $cells = "";
    $bin = "";
    for ($i = 0; $i < strlen($hash); $i++) {
        $bin .= str_pad(base_convert($hash[$i], 16, 2), 4, "0", STR_PAD_LEFT);
    }
    $size = 7;
    $idx = 0;
    for ($y = 0; $y < $size; $y++) {
        for ($x = 0; $x < $size; $x++) {
            $isCorner = (($x < 2 && $y < 2) || ($x > 4 && $y < 2) || ($x < 2 && $y > 4));
            $on = $isCorner || ($bin[$idx % strlen($bin)] === "1");
            $idx++;
            if ($on) {
                $px = 4 + $x * 8;
                $py = 4 + $y * 8;
                $cells .= "<rect x=\"{$px}\" y=\"{$py}\" width=\"6\" height=\"6\" rx=\"1.2\" fill=\"#0f172a\" />";
            }
        }
    }
    return "<svg width=\"64\" height=\"64\" viewBox=\"0 0 64 64\" aria-hidden=\"true\">{$cells}</svg>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo empty($errors) ? "Registration Pass | $regId" : "Validation Error"; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="ambient-backdrop" aria-hidden="true">
        <div class="ambient-grid"></div>
    </div>

    <main class="receipt-shell">
        <?php if (!empty($errors)): ?>
            <header class="receipt-hero">
                <div>
                    <span class="status-badge is-error">Submission Incomplete</span>
                    <h1 class="receipt-title">Application <span class="serif-word" style="color:#fca5a5;">Incomplete</span></h1>
                    <p class="receipt-meta">Please correct the details below and submit again.</p>
                </div>
            </header>
            <div style="padding:1.75rem 2.25rem;">
                <ul style="padding-left:1.25rem; line-height:1.9; color:#fca5a5;">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo $err; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="receipt-actions">
                <a href="index.html" class="btn-primary">← Back to Registration Studio</a>
            </div>
        <?php else: ?>
            <header class="receipt-hero">
                <div>
                    <span class="status-badge">
                        <svg class="check-svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 13l4 4L19 7" />
                        </svg>
                        Verified Registration Pass
                    </span>
                    <h1 class="receipt-title">Application <span class="serif-word">Confirmed</span></h1>
                    <div class="receipt-meta">
                        <span>Ref: <strong id="refIdText"><?php echo $regId; ?></strong></span>
                        <button type="button" class="copy-id-btn" id="copyRefBtn">Copy ID</button>
                        <span>· <?php echo $timestamp; ?></span>
                    </div>
                </div>
                <div class="qr-box">
                    <?php echo renderVerifySvg($verifyHash); ?>
                    <span class="qr-caption"><?php echo substr($verifyHash, 0, 8); ?></span>
                </div>
            </header>

            <section class="receipt-grid" aria-label="Submitted student details">
                <div class="receipt-cell">
                    <div class="cell-label">Applicant Name</div>
                    <div class="cell-value"><?php echo $fullname; ?></div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">USN / Roll Number</div>
                    <div class="cell-value" style="font-family:var(--font-mono);"><?php echo $usn; ?></div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">Department &amp; Semester</div>
                    <div class="cell-value"><?php echo $department; ?> (<?php echo $semester; ?>)</div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">Participation Mode</div>
                    <div class="cell-value"><span class="badge-tag"><?php echo $mode; ?></span></div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">Date of Birth &amp; Gender</div>
                    <div class="cell-value"><?php echo $dob; ?> · <?php echo $gender; ?></div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">Email Address</div>
                    <div class="cell-value"><?php echo $email; ?></div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">Mobile Number</div>
                    <div class="cell-value" style="font-family:var(--font-mono);">+91 <?php echo $phone; ?></div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">Verification Hash</div>
                    <div class="cell-value" style="font-family:var(--font-mono); color:#34d399;">VERIFIED · <?php echo $verifyHash; ?></div>
                </div>
                <?php if (!empty($emergencyPhone) || !empty($portfolioUrl)): ?>
                <div class="receipt-cell">
                    <div class="cell-label">Emergency Contact</div>
                    <div class="cell-value" style="font-family:var(--font-mono);"><?php echo !empty($emergencyPhone) ? "+91 " . $emergencyPhone : "—"; ?></div>
                </div>
                <div class="receipt-cell">
                    <div class="cell-label">GitHub / Portfolio</div>
                    <div class="cell-value">
                        <?php if (!empty($portfolioUrl)): ?>
                            <a href="<?php echo $portfolioUrl; ?>" target="_blank" rel="noopener noreferrer"><?php echo $portfolioUrl; ?></a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="receipt-cell span-2">
                    <div class="cell-label">Selected Technical Tracks</div>
                    <div class="cell-value">
                        <?php foreach ($tracks as $track): ?>
                            <span class="badge-tag"><?php echo $track; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="receipt-cell span-2">
                    <div class="cell-label">Residential Address</div>
                    <div class="cell-value"><?php echo $address; ?></div>
                </div>
            </section>

            <div class="receipt-actions">
                <button type="button" onclick="window.print()" class="btn-primary">Print / Save PDF</button>
                <button type="button" id="downloadTxtBtn" class="btn-secondary">Download Slip (.txt)</button>
                <a href="index.html" class="btn-secondary">Register Another</a>
            </div>

            <div class="toast" id="toast" role="status" aria-live="polite"></div>

            <script>
                document.getElementById("copyRefBtn").addEventListener("click", function () {
                    const btn = this;
                    const refId = document.getElementById("refIdText").textContent;
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(refId).then(function () {
                            btn.textContent = "Copied!";
                            const t = document.getElementById("toast");
                            t.textContent = "Reference ID copied to clipboard";
                            t.classList.add("show");
                            setTimeout(function () {
                                btn.textContent = "Copy ID";
                                t.classList.remove("show");
                            }, 1900);
                        });
                    }
                });

                document.getElementById("downloadTxtBtn").addEventListener("click", function () {
                    const lines = [
                        "STUDENT REGISTRATION CONFIRMATION PASS",
                        "======================================",
                        "Reference ID : <?php echo $regId; ?>",
                        "Submitted On : <?php echo $timestamp; ?>",
                        "Verify Hash  : <?php echo $verifyHash; ?>",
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
