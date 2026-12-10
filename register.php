<?php
require_once "session.php";
require_once "db.php";

$msg = "";
$msg_type = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $head_name = mysqli_real_escape_string($conn, trim($_POST["head_name"] ?? ""));
    $contact = mysqli_real_escape_string($conn, trim($_POST["contact"] ?? ""));
    $email = mysqli_real_escape_string($conn, trim($_POST["email"] ?? ""));
    $sector = mysqli_real_escape_string($conn, trim($_POST["sector"] ?? ""));
    $cell = mysqli_real_escape_string($conn, trim($_POST["cell"] ?? ""));
    $village = mysqli_real_escape_string($conn, trim($_POST["village"] ?? ""));
    $other_details = mysqli_real_escape_string($conn, trim($_POST["other_details"] ?? ""));
    if ($head_name === "" || $contact === "" || $sector === "" || $cell === "" || $village === "") {
        $msg = "All required fields must be filled.";
        $msg_type = "error";
    } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email address.";
        $msg_type = "error";
    } else {
        $sql = "INSERT INTO families (head_name,contact,email,sector,cell,village,other_details) VALUES ('$head_name','$contact','$email','$sector','$cell','$village','$other_details')";
        if (mysqli_query($conn, $sql)) {
            $msg = "Family registered successfully.";
            $msg_type = "success";
        } else {
            $msg = "Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
    }
}
include "header.php";
?>
<div class="page-header">
    <?php if (!is_logged_in()) { ?><h1 class="page-title">Register Family</h1><?php } ?>
    <p class="page-subtitle">Enter the general information of your family. Fields marked with an asterisk are required.</p>
</div>

<?php if ($msg !== "") { ?>
    <div class="alert alert-<?php echo htmlspecialchars($msg_type); ?>"><?php echo htmlspecialchars($msg); ?></div>
<?php } ?>

<div class="register-intro">
    After your family is registered, add its <a href="add_member.php">family members</a> and create its <a href="create_contract.php">performance contract</a>. See the <a href="guide.php">User Guide</a> if you need help.
</div>

<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="head_name"><span class="required">*</span> Head of Family Name</label>
                    <input type="text" id="head_name" name="head_name" class="form-control" required placeholder="Enter full name">
                </div>
                <div class="form-group">
                    <label class="form-label" for="contact"><span class="required">*</span> Contact</label>
                    <input type="text" id="contact" name="contact" class="form-control" required placeholder="Phone number">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="email@example.com">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="sector"><span class="required">*</span> Sector</label>
                    <input type="text" id="sector" name="sector" class="form-control" required placeholder="e.g., Gatunda">
                </div>
                <div class="form-group">
                    <label class="form-label" for="cell"><span class="required">*</span> Cell</label>
                    <input type="text" id="cell" name="cell" class="form-control" required placeholder="e.g., Kibare">
                </div>
                <div class="form-group">
                    <label class="form-label" for="village"><span class="required">*</span> Village</label>
                    <input type="text" id="village" name="village" class="form-control" required placeholder="e.g., Nyagahinga">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="other_details">Other Details</label>
                <textarea id="other_details" name="other_details" class="form-control" rows="3" placeholder="Additional information about the family..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register Family</button>
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
            </div>
        </form>
    </div>
</div>
<?php include "footer.php"; ?>
