<?php
require_once "session.php";
require_once "db.php";

$fid = isset($_GET['family_id']) ? (int)$_GET['family_id'] : 0;
$msg = "";
$msg_type = "";
$statuses = array('Pending', 'In Progress', 'Completed');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fid = (int)($_POST['family_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $fam_res = $fid > 0 ? mysqli_query($conn, "SELECT id FROM families WHERE id = $fid") : false;
    $contract = null;
    if ($fam_res && mysqli_num_rows($fam_res) > 0 && $fid > 0) {
        $cres = mysqli_query($conn, "SELECT * FROM contracts WHERE family_id = $fid");
        $contract = $cres ? mysqli_fetch_assoc($cres) : null;
    }

    if (!$fam_res || mysqli_num_rows($fam_res) === 0) {
        $msg = "Select a registered family first.";
        $msg_type = "error";
    } elseif ($action === 'create_contract') {
        $title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ""));
        $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ""));
        if ($title === "") {
            $msg = "Enter the contract title.";
            $msg_type = "error";
        } elseif ($contract) {
            $msg = "This family already has a performance contract.";
            $msg_type = "error";
        } elseif (mysqli_query($conn, "INSERT INTO contracts (family_id, title, description) VALUES ($fid, '$title', '$description')")) {
            $msg = "Performance contract created successfully.";
            $msg_type = "success";
        } else {
            $msg = "Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
    } elseif ($action === 'add_individual') {
        $member_id = (int)($_POST['member_id'] ?? 0);
        $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ""));
        $target = mysqli_real_escape_string($conn, trim($_POST['target'] ?? ""));
        $deadline = mysqli_real_escape_string($conn, trim($_POST['deadline'] ?? ""));
        $status = mysqli_real_escape_string($conn, trim($_POST['status'] ?? ""));
        $member = null;
        if ($member_id > 0) {
            $mres = mysqli_query($conn, "SELECT family_id FROM family_members WHERE id = $member_id");
            $member = $mres ? mysqli_fetch_assoc($mres) : null;
        }
        if (!$contract) {
            $msg = "Create the performance contract before adding duties.";
            $msg_type = "error";
        } elseif ($description === "" || !in_array($status, $statuses)) {
            $msg = "Enter the duty description and select a valid status.";
            $msg_type = "error";
        } elseif (!$member || (int)$member['family_id'] !== $fid) {
            $msg = "The selected member does not belong to this family.";
            $msg_type = "error";
        } elseif (mysqli_query($conn, "INSERT INTO individual_duties (contract_id, member_id, description, target, deadline, status) VALUES (" . (int)$contract['id'] . ", $member_id, '$description', '$target', '$deadline', '$status')")) {
            $msg = "Individual duty added successfully.";
            $msg_type = "success";
        } else {
            $msg = "Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
    } elseif ($action === 'add_shared') {
        $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ""));
        $target = mysqli_real_escape_string($conn, trim($_POST['target'] ?? ""));
        $deadline = mysqli_real_escape_string($conn, trim($_POST['deadline'] ?? ""));
        $status = mysqli_real_escape_string($conn, trim($_POST['status'] ?? ""));
        if (!$contract) {
            $msg = "Create the performance contract before adding duties.";
            $msg_type = "error";
        } elseif ($description === "" || !in_array($status, $statuses)) {
            $msg = "Enter the duty description and select a valid status.";
            $msg_type = "error";
        } elseif (mysqli_query($conn, "INSERT INTO shared_duties (contract_id, description, target, deadline, status) VALUES (" . (int)$contract['id'] . ", '$description', '$target', '$deadline', '$status')")) {
            $msg = "Shared duty added successfully.";
            $msg_type = "success";
        } else {
            $msg = "Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
    }
}

$fam = null;
$contract = null;
$members = array();
if ($fid > 0) {
    $fres = mysqli_query($conn, "SELECT * FROM families WHERE id = $fid");
    $fam = $fres ? mysqli_fetch_assoc($fres) : null;
    if ($fam) {
        $cres = mysqli_query($conn, "SELECT * FROM contracts WHERE family_id = $fid");
        $contract = $cres ? mysqli_fetch_assoc($cres) : null;
        $mres = mysqli_query($conn, "SELECT * FROM family_members WHERE family_id = $fid ORDER BY first_name");
        if ($mres) {
            while ($r = mysqli_fetch_assoc($mres)) { $members[] = $r; }
        }
    }
}

include "header.php";
?>
<div class="page-header">
    <h1 class="page-title">Performance Contract</h1>
    <p class="page-subtitle">Create your family&rsquo;s performance contract and record its individual and shared duties.</p>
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
                    $all_fams = mysqli_query($conn, "SELECT id, head_name FROM families ORDER BY head_name");
                    while ($f = mysqli_fetch_assoc($all_fams)) {
                        $sel = ($fid == $f['id']) ? "selected" : "";
                        echo "<option value='" . $f['id'] . "' $sel>" . htmlspecialchars($f['head_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
        </form>

        <?php if ($fam) { ?>
        <hr class="divider">

        <?php if (!$contract) { ?>
        <h3>Create Performance Contract</h3>
        <form method="post">
            <input type="hidden" name="action" value="create_contract">
            <input type="hidden" name="family_id" value="<?php echo $fid; ?>">
            <div class="form-group">
                <label class="form-label" for="title"><span class="required">*</span> Contract Title</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="e.g., Family Development Contract 2026">
            </div>
            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Contract</button>
            </div>
        </form>
        <?php } else { ?>
        <h3><?php echo htmlspecialchars($contract['title']); ?></h3>
        <?php if ($contract['description']) { ?><p><?php echo htmlspecialchars($contract['description']); ?></p><?php } ?>
        <p class="text-sm text-muted">Created: <?php echo $contract['created_at'] ? date('M d, Y', strtotime($contract['created_at'])) : '-'; ?></p>

        <hr class="divider">
        <h3>Add Individual Duty</h3>
        <?php if (count($members) > 0) { ?>
        <form method="post">
            <input type="hidden" name="action" value="add_individual">
            <input type="hidden" name="family_id" value="<?php echo $fid; ?>">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="member_id"><span class="required">*</span> Family Member</label>
                    <select id="member_id" name="member_id" class="form-control" required>
                        <?php foreach ($members as $m) { echo "<option value='" . $m['id'] . "'>" . htmlspecialchars($m['first_name'] . " " . $m['last_name']) . "</option>"; } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="status"><span class="required">*</span> Status</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="ind_description"><span class="required">*</span> Description</label>
                <textarea id="ind_description" name="description" class="form-control" rows="2" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="ind_target">Target</label>
                    <input type="text" id="ind_target" name="target" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="ind_deadline">Deadline</label>
                    <input type="date" id="ind_deadline" name="deadline" class="form-control">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Individual Duty</button>
            </div>
        </form>
        <?php } else { ?>
        <p>No family members recorded yet. <a href="add_member.php?family_id=<?php echo $fid; ?>">Add family members first</a>.</p>
        <?php } ?>

        <hr class="divider">
        <h3>Individual Duties</h3>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Member</th><th>Description</th><th>Target</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                    <?php
                    $dres = mysqli_query($conn, "SELECT id.*, fm.first_name, fm.last_name FROM individual_duties id JOIN family_members fm ON id.member_id = fm.id WHERE id.contract_id = " . (int)$contract['id'] . " ORDER BY fm.first_name, id.id");
                    if ($dres && mysqli_num_rows($dres) > 0) {
                        while ($r = mysqli_fetch_assoc($dres)) {
                            $sc = $r['status'] === 'Completed' ? 'badge-completed' : ($r['status'] === 'In Progress' ? 'badge-in-progress' : 'badge-pending');
                            echo "<tr><td>" . htmlspecialchars($r['first_name'] . " " . $r['last_name']) . "</td><td>" . htmlspecialchars($r['description']) . "</td><td>" . htmlspecialchars($r['target'] ?: '-') . "</td><td>" . ($r['deadline'] ? date('M d, Y', strtotime($r['deadline'])) : '-') . "</td><td><span class='badge $sc'>" . htmlspecialchars($r['status']) . "</span></td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='empty-row'>No individual duties recorded yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <hr class="divider">
        <h3>Add Shared Duty</h3>
        <form method="post">
            <input type="hidden" name="action" value="add_shared">
            <input type="hidden" name="family_id" value="<?php echo $fid; ?>">
            <div class="form-group">
                <label class="form-label" for="shared_description"><span class="required">*</span> Description</label>
                <textarea id="shared_description" name="description" class="form-control" rows="2" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="shared_target">Target</label>
                    <input type="text" id="shared_target" name="target" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="shared_deadline">Deadline</label>
                    <input type="date" id="shared_deadline" name="deadline" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="shared_status"><span class="required">*</span> Status</label>
                    <select id="shared_status" name="status" class="form-control" required>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Shared Duty</button>
            </div>
        </form>

        <hr class="divider">
        <h3>Shared Family Duties</h3>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Description</th><th>Target</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                    <?php
                    $sres = mysqli_query($conn, "SELECT * FROM shared_duties WHERE contract_id = " . (int)$contract['id'] . " ORDER BY id");
                    if ($sres && mysqli_num_rows($sres) > 0) {
                        while ($r = mysqli_fetch_assoc($sres)) {
                            $sc = $r['status'] === 'Completed' ? 'badge-completed' : ($r['status'] === 'In Progress' ? 'badge-in-progress' : 'badge-pending');
                            echo "<tr><td>" . htmlspecialchars($r['description']) . "</td><td>" . htmlspecialchars($r['target'] ?: '-') . "</td><td>" . ($r['deadline'] ? date('M d, Y', strtotime($r['deadline'])) : '-') . "</td><td><span class='badge $sc'>" . htmlspecialchars($r['status']) . "</span></td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='empty-row'>No shared duties recorded yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
        <?php } ?>
    </div>
</div>
<?php include "footer.php"; ?>
