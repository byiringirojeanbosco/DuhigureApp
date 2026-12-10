<?php
require_once "session.php";
require_login();
require_once "db.php";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM family_members WHERE id=$id");
    header("Location: members.php");
    exit;
}

$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_row = null;
if ($edit_id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM family_members WHERE id=$edit_id");
    $edit_row = mysqli_fetch_assoc($res);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valid_member = (int)($_POST['family_id'] ?? 0) > 0
        && trim($_POST['first_name'] ?? "") !== ""
        && trim($_POST['last_name'] ?? "") !== ""
        && in_array($_POST['gender'] ?? "", array('Male', 'Female'))
        && trim($_POST['dob'] ?? "") !== ""
        && trim($_POST['relationship'] ?? "") !== "";
    if (!$valid_member) {
        $_SESSION['msg'] = "Complete all required member fields correctly.";
        $_SESSION['msg_type'] = 'error';
        $redirect = isset($_POST['save_edit']) ? "members.php?edit=" . (int)$_POST['id'] : "members.php";
        header("Location: $redirect");
        exit;
    }
    if (isset($_POST['save_edit'])) {
        $id = (int)$_POST['id'];
        $family_id = (int)$_POST['family_id'];
        $first_name = mysqli_real_escape_string($conn, trim($_POST['first_name']));
        $last_name = mysqli_real_escape_string($conn, trim($_POST['last_name']));
        $gender = mysqli_real_escape_string($conn, trim($_POST['gender']));
        $dob = mysqli_real_escape_string($conn, trim($_POST['dob']));
        $relationship = mysqli_real_escape_string($conn, trim($_POST['relationship']));
        $other_info = mysqli_real_escape_string($conn, trim($_POST['other_info']));
        mysqli_query($conn, "UPDATE family_members SET family_id=$family_id,first_name='$first_name',last_name='$last_name',gender='$gender',dob='$dob',relationship='$relationship',other_info='$other_info' WHERE id=$id");
        header("Location: members.php");
        exit;
    } else {
        $family_id = (int)$_POST['family_id'];
        $first_name = mysqli_real_escape_string($conn, trim($_POST['first_name']));
        $last_name = mysqli_real_escape_string($conn, trim($_POST['last_name']));
        $gender = mysqli_real_escape_string($conn, trim($_POST['gender']));
        $dob = mysqli_real_escape_string($conn, trim($_POST['dob']));
        $relationship = mysqli_real_escape_string($conn, trim($_POST['relationship']));
        $other_info = mysqli_real_escape_string($conn, trim($_POST['other_info']));
        mysqli_query($conn, "INSERT INTO family_members (family_id,first_name,last_name,gender,dob,relationship,other_info) VALUES ($family_id,'$first_name','$last_name','$gender','$dob','$relationship','$other_info')");
        header("Location: members.php");
        exit;
    }
}

include "header.php";
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Family Members</h2>
    </div>
    <div class="card-body">
    <h3><?php echo $edit_row ? 'Edit Family Member' : 'Add Family Member'; ?></h3>
    <form method="post">
        <?php if ($edit_row) { echo '<input type="hidden" name="id" value="' . $edit_row['id'] . '"><input type="hidden" name="save_edit" value="1">'; } ?>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Family</label>
                <select name="family_id" class="form-control" required>
                    <?php
                    $fres = mysqli_query($conn, "SELECT id,head_name FROM families ORDER BY head_name");
                    while ($f = mysqli_fetch_assoc($fres)) {
                        $sel = ($edit_row && $edit_row['family_id']==$f['id']) ? "selected" : "";
                        echo "<option value='" . $f['id'] . "' $sel>" . htmlspecialchars($f['head_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> First Name</label>
                <input type="text" name="first_name" class="form-control" value="<?php echo $edit_row?htmlspecialchars($edit_row['first_name']):''; ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Last Name</label>
                <input type="text" name="last_name" class="form-control" value="<?php echo $edit_row?htmlspecialchars($edit_row['last_name']):''; ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?php if($edit_row && $edit_row['gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($edit_row && $edit_row['gender']=='Female') echo 'selected'; ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Date of Birth</label>
                <input type="date" name="dob" class="form-control" value="<?php echo $edit_row?htmlspecialchars($edit_row['dob']):''; ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Relationship</label>
                <input type="text" name="relationship" class="form-control" value="<?php echo $edit_row?htmlspecialchars($edit_row['relationship']):''; ?>" required placeholder="e.g., Spouse, Child, Parent">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Other Info</label>
            <textarea name="other_info" class="form-control" rows="3"><?php echo $edit_row?htmlspecialchars($edit_row['other_info']):''; ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?php echo $edit_row?'Update':'Add Member'; ?></button>
            <?php if ($edit_row) { echo '<a href="members.php" class="btn btn-secondary">Cancel</a>'; } ?>
        </div>
    </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Family</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Relationship</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT fm.*, f.head_name FROM family_members fm LEFT JOIN families f ON fm.family_id=f.id ORDER BY fm.id DESC");
                if (mysqli_num_rows($res) > 0) {
                    while ($r = mysqli_fetch_assoc($res)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($r['head_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['first_name'] . " " . $r['last_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['gender']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['dob']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['relationship']) . "</td>";
                        echo "<td class='actions'><a href='members.php?edit=" . $r['id'] . "' class='btn btn-edit btn-sm'>Edit</a> <a href='members.php?delete=" . $r['id'] . "' class='btn btn-delete btn-sm' onclick='return confirm(\"Delete this member?\")'>Delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='empty-row'>No family members registered yet</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
