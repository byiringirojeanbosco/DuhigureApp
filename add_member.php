<?php
require_once "session.php";
require_once "db.php";

$fid = isset($_GET['family_id']) ? (int)$_GET['family_id'] : 0;
$msg = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fid = (int)($_POST['family_id'] ?? 0);
    $first_name = mysqli_real_escape_string($conn, trim($_POST['first_name'] ?? ""));
    $last_name = mysqli_real_escape_string($conn, trim($_POST['last_name'] ?? ""));
    $gender = mysqli_real_escape_string($conn, trim($_POST['gender'] ?? ""));
    $dob = mysqli_real_escape_string($conn, trim($_POST['dob'] ?? ""));
    $relationship = mysqli_real_escape_string($conn, trim($_POST['relationship'] ?? ""));
    $other_info = mysqli_real_escape_string($conn, trim($_POST['other_info'] ?? ""));

    $fam_res = $fid > 0 ? mysqli_query($conn, "SELECT id FROM families WHERE id = $fid") : false;
    if (!$fam_res || mysqli_num_rows($fam_res) === 0) {
        $msg = "Select a registered family first.";
        $msg_type = "error";
    } elseif ($first_name === "" || $last_name === "" || $dob === "" || $relationship === "" || !in_array($gender, array('Male', 'Female'))) {
        $msg = "Complete all required fields correctly.";
        $msg_type = "error";
    } else {
        $sql = "INSERT INTO family_members (family_id, first_name, last_name, gender, dob, relationship, other_info) VALUES ($fid, '$first_name', '$last_name', '$gender', '$dob', '$relationship', '$other_info')";
        if (mysqli_query($conn, $sql)) {
            $msg = "Family member added successfully.";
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
    <h1 class="page-title">Add Family Members</h1>
    <p class="page-subtitle">Add the members of a registered family. Repeat for every member.</p>
</div>

<?php if ($msg !== "") { ?>
    <div class="alert alert-<?php echo htmlspecialchars($msg_type); ?>"><?php echo htmlspecialchars($msg); ?></div>
<?php } ?>

<div class="card">
    <div class="card-body">
        <form method="get">
            <div class="form-group" style="max-width: 400px;">
                <label class="form-label" for="family_id"><span class="required">*</span> Select Family</label>
                <select name="family_id" id="family_id" class="form-control" onchange="this.form.submit()" required>
                    <option value="">-- Choose a registered family --</option>
                    <?php
                    $fres = mysqli_query($conn, "SELECT id, head_name FROM families ORDER BY head_name");
                    while ($f = mysqli_fetch_assoc($fres)) {
                        $sel = ($fid == $f['id']) ? "selected" : "";
                        echo "<option value='" . $f['id'] . "' $sel>" . htmlspecialchars($f['head_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
        </form>

        <?php if ($fid > 0) { ?>
        <hr class="divider">
        <h3>Add Member</h3>
        <form method="post">
            <input type="hidden" name="family_id" value="<?php echo $fid; ?>">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="first_name"><span class="required">*</span> First Name</label>
                    <input type="text" id="first_name" name="first_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="last_name"><span class="required">*</span> Last Name</label>
                    <input type="text" id="last_name" name="last_name" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="gender"><span class="required">*</span> Gender</label>
                    <select id="gender" name="gender" class="form-control" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="dob"><span class="required">*</span> Date of Birth</label>
                    <input type="date" id="dob" name="dob" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="relationship"><span class="required">*</span> Relationship</label>
                    <input type="text" id="relationship" name="relationship" class="form-control" required placeholder="e.g., Spouse, Child, Parent">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="other_info">Other Info</label>
                <textarea id="other_info" name="other_info" class="form-control" rows="2"></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Member</button>
            </div>
        </form>

        <hr class="divider">
        <h3>Registered Members</h3>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Name</th><th>Gender</th><th>Date of Birth</th><th>Relationship</th></tr>
                </thead>
                <tbody>
                    <?php
                    $mres = mysqli_query($conn, "SELECT * FROM family_members WHERE family_id = $fid ORDER BY first_name");
                    if ($mres && mysqli_num_rows($mres) > 0) {
                        while ($r = mysqli_fetch_assoc($mres)) {
                            echo "<tr><td>" . htmlspecialchars($r['first_name'] . " " . $r['last_name']) . "</td><td>" . htmlspecialchars($r['gender']) . "</td><td>" . htmlspecialchars($r['dob']) . "</td><td>" . htmlspecialchars($r['relationship']) . "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='empty-row'>No members added yet for this family</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <p class="text-sm text-muted" style="margin-top: 12px;">Next step: <a href="create_contract.php?family_id=<?php echo $fid; ?>">create the family performance contract</a> and record its duties.</p>
        <?php } ?>
    </div>
</div>
<?php include "footer.php"; ?>
