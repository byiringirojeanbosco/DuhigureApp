<?php
require_once "session.php";
require_login();
require_once "db.php";
$fid = isset($_GET['family_id']) ? (int)$_GET['family_id'] : 0;
include "header.php";
?>
<div class="card no-print">
    <div class="card-header">
        <h2 class="card-title">Performance Reports</h2>
    </div>
    <div class="card-body">
    <form method="get">
        <div class="form-group" style="max-width: 400px;">
            <label class="form-label"><span class="required">*</span> Select Family</label>
            <select name="family_id" class="form-control" onchange="this.form.submit()" required>
                <option value="">-- Choose a family --</option>
                <?php 
                $fres = mysqli_query($conn, "SELECT id, head_name FROM families ORDER BY head_name");
                while($f = mysqli_fetch_assoc($fres)) { 
                    $sel = ($fid == $f['id']) ? "selected" : ""; 
                    echo "<option value='".$f['id']."' $sel>".htmlspecialchars($f['head_name'])."</option>"; 
                } 
                ?>
            </select>
        </div>
    </form>
    </div>
</div>

<?php
if ($fid > 0) {
    $fam_res = mysqli_query($conn, "SELECT * FROM families WHERE id=$fid");
    $fam = mysqli_fetch_assoc($fam_res);
    
    $contract_res = mysqli_query($conn, "SELECT * FROM contracts WHERE family_id=$fid");
    $contract = mysqli_fetch_assoc($contract_res);
    
    $members_res = mysqli_query($conn, "SELECT * FROM family_members WHERE family_id=$fid");
    
    $ind_duties = [];
    $shared_duties = [];
    if ($contract) {
        $cid = $contract['id'];
        $ind_res = mysqli_query($conn, "SELECT id.*, fm.first_name, fm.last_name FROM individual_duties id JOIN family_members fm ON id.member_id=fm.id WHERE id.contract_id=$cid");
        while ($r = mysqli_fetch_assoc($ind_res)) $ind_duties[] = $r;
        
        $shared_res = mysqli_query($conn, "SELECT * FROM shared_duties WHERE contract_id=$cid");
        while ($r = mysqli_fetch_assoc($shared_res)) $shared_duties[] = $r;
    }
?>

<div class="card report-card">
    <div class="card-header">
        <h3 class="card-title" style="font-size: 1.25rem;">Family Report: <?php echo htmlspecialchars($fam['head_name']); ?></h3>
        <button onclick="window.print()" class="btn btn-secondary btn-sm no-print">Print Report</button>
    </div>
    
    <div class="card-body">
    <div class="section">
        <h4 class="mb-2">Head of Family Information</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div><strong>Head Name:</strong> <?php echo htmlspecialchars($fam['head_name']); ?></div>
            <div><strong>Contact:</strong> <?php echo htmlspecialchars($fam['contact']); ?></div>
            <div><strong>Email:</strong> <?php echo htmlspecialchars($fam['email'] ?: 'N/A'); ?></div>
            <div><strong>Location:</strong> <?php echo htmlspecialchars($fam['sector'] . ' / ' . $fam['cell'] . ' / ' . $fam['village']); ?></div>
            <?php if ($fam['other_details']): ?>
            <div style="grid-column: 1 / -1;"><strong>Other Details:</strong> <?php echo htmlspecialchars($fam['other_details']); ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="section">
        <h4 class="mb-2">Family Members</h4>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Relationship</th>
                        <th>Other Info</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($members_res) > 0) {
                        while ($r = mysqli_fetch_assoc($members_res)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['first_name'] . " " . $r['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($r['gender']); ?></td>
                            <td><?php echo htmlspecialchars($r['dob']); ?></td>
                            <td><?php echo htmlspecialchars($r['relationship']); ?></td>
                            <td><?php echo htmlspecialchars($r['other_info'] ?: '-'); ?></td>
                        </tr>
                        <?php }
                    } else { ?>
                        <tr><td colspan="5" class="empty-row">No members registered</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($contract) { ?>
    <div class="section">
        <h4 class="mb-2">Performance Contract: <?php echo htmlspecialchars($contract['title']); ?></h4>
        <?php if ($contract['description']): ?>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($contract['description']); ?></p>
        <?php endif; ?>
        <p><strong>Created:</strong> <?php echo date('M d, Y', strtotime($contract['created_at'])); ?></p>
    </div>

    <div class="section">
        <h4 class="mb-2">Individual Performance Duties</h4>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Description</th>
                        <th>Target</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ind_duties) > 0) {
                        foreach ($ind_duties as $r) {
                            $statusClass = $r['status']==='Completed'?'badge-completed':($r['status']==='In Progress'?'badge-in-progress':'badge-pending');
                            echo "<tr>";
                            echo "<td>".htmlspecialchars($r['first_name']." ".$r['last_name'])."</td>";
                            echo "<td>".htmlspecialchars($r['description'])."</td>";
                            echo "<td>".htmlspecialchars($r['target'] ?: '-')."</td>";
                            echo "<td>".($r['deadline']?date('M d, Y', strtotime($r['deadline'])):'-')."</td>";
                            echo "<td><span class='badge $statusClass'>".htmlspecialchars($r['status'])."</span></td>";
                            echo "</tr>";
                        }
                    } else { ?>
                        <tr><td colspan="5" class="empty-row">No individual duties assigned</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="section">
        <h4 class="mb-2">Shared Family Responsibilities</h4>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Target</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($shared_duties) > 0) {
                        foreach ($shared_duties as $r) {
                            $statusClass = $r['status']==='Completed'?'badge-completed':($r['status']==='In Progress'?'badge-in-progress':'badge-pending');
                            echo "<tr>";
                            echo "<td>".htmlspecialchars($r['description'])."</td>";
                            echo "<td>".htmlspecialchars($r['target'] ?: '-')."</td>";
                            echo "<td>".($r['deadline']?date('M d, Y', strtotime($r['deadline'])):'-')."</td>";
                            echo "<td><span class='badge $statusClass'>".htmlspecialchars($r['status'])."</span></td>";
                            echo "</tr>";
                        }
                    } else { ?>
                        <tr><td colspan="4" class="empty-row">No shared duties assigned</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php } else { ?>
    <div class="alert alert-warning">
        <p style="margin: 0;">No performance contract found for this family. Create one in the <a href="imihigo.php" style="color: var(--primary);">Imihigo Management</a> section.</p>
    </div>
    <?php } ?>
    </div>
</div>
<?php } ?>
<?php include "footer.php"; ?>
