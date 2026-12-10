<?php
require_once "session.php";
require_login();
require_once "db.php";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM families WHERE id=$id");
    header("Location: families.php");
    exit;
}

$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_row = null;
if ($edit_id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM families WHERE id=$edit_id");
    $edit_row = mysqli_fetch_assoc($res);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_edit'])) {
    $id = (int)$_POST['id'];
    $valid_family = trim($_POST['head_name'] ?? "") !== "" && trim($_POST['contact'] ?? "") !== "" && trim($_POST['sector'] ?? "") !== "" && trim($_POST['cell'] ?? "") !== "" && trim($_POST['village'] ?? "") !== "";
    if (!$valid_family) {
        $_SESSION['msg'] = "Complete all required family fields.";
        $_SESSION['msg_type'] = 'error';
        header("Location: families.php?edit=$id");
        exit;
    }
    $head_name = mysqli_real_escape_string($conn, trim($_POST['head_name']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $sector = mysqli_real_escape_string($conn, trim($_POST['sector']));
    $cell = mysqli_real_escape_string($conn, trim($_POST['cell']));
    $village = mysqli_real_escape_string($conn, trim($_POST['village']));
    $other_details = mysqli_real_escape_string($conn, trim($_POST['other_details']));
    mysqli_query($conn, "UPDATE families SET head_name='$head_name',contact='$contact',email='$email',sector='$sector',cell='$cell',village='$village',other_details='$other_details' WHERE id=$id");
    header("Location: families.php");
    exit;
}

include "header.php";
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Registered Families</h2>
        <?php if (!$edit_row) { ?><a href="register.php" class="btn btn-primary btn-sm">Register Family</a><?php } ?>
    </div>
    <?php if ($edit_row) { ?>
    <div class="card-body">
    <h3>Edit Family</h3>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $edit_row['id']; ?>">
        <input type="hidden" name="save_edit" value="1">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Head Name</label>
                <input type="text" name="head_name" class="form-control" value="<?php echo htmlspecialchars($edit_row['head_name']); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Contact</label>
                <input type="text" name="contact" class="form-control" value="<?php echo htmlspecialchars($edit_row['contact']); ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($edit_row['email']); ?>">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Sector</label>
                <input type="text" name="sector" class="form-control" value="<?php echo htmlspecialchars($edit_row['sector']); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Cell</label>
                <input type="text" name="cell" class="form-control" value="<?php echo htmlspecialchars($edit_row['cell']); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label"><span class="required">*</span> Village</label>
                <input type="text" name="village" class="form-control" value="<?php echo htmlspecialchars($edit_row['village']); ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Other Details</label>
            <textarea name="other_details" class="form-control" rows="3"><?php echo htmlspecialchars($edit_row['other_details']); ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="families.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
    </div>
    <?php } ?>
    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Head Name</th>
                    <th>Contact</th>
                    <th>Sector</th>
                    <th>Cell</th>
                    <th>Village</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM families ORDER BY id DESC");
                if (mysqli_num_rows($res) > 0) {
                    while ($r = mysqli_fetch_assoc($res)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($r['head_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['contact']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['sector']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['cell']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['village']) . "</td>";
                        echo "<td class='actions'><a href='families.php?edit=" . $r['id'] . "' class='btn btn-edit btn-sm'>Edit</a> <a href='families.php?delete=" . $r['id'] . "' class='btn btn-delete btn-sm' onclick='return confirm(\"Delete this family?\")'>Delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='empty-row'>No families registered yet</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
