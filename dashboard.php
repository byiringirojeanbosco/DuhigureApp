<?php
require_once "session.php";
require_login();
require_once "db.php";

$total_families = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM families"))[0];
$total_members = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM family_members"))[0];
$total_contracts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM contracts"))[0];
$total_duties = mysqli_fetch_row(mysqli_query($conn, "SELECT (SELECT COUNT(*) FROM individual_duties) + (SELECT COUNT(*) FROM shared_duties)"))[0];

$recent_families = mysqli_query($conn, "SELECT f.id, f.head_name, f.sector, f.cell, f.village, f.created_at, COUNT(fm.id) AS member_count FROM families f LEFT JOIN family_members fm ON fm.family_id = f.id GROUP BY f.id ORDER BY f.id DESC LIMIT 5");

$recent_contracts = mysqli_query($conn, "SELECT c.id, f.head_name, c.title, c.created_at, (SELECT COUNT(*) FROM individual_duties WHERE contract_id = c.id) + (SELECT COUNT(*) FROM shared_duties WHERE contract_id = c.id) AS duty_total, (SELECT COUNT(*) FROM individual_duties WHERE contract_id = c.id AND status = 'Completed') + (SELECT COUNT(*) FROM shared_duties WHERE contract_id = c.id AND status = 'Completed') AS duty_completed, (SELECT COUNT(*) FROM individual_duties WHERE contract_id = c.id AND status = 'In Progress') + (SELECT COUNT(*) FROM shared_duties WHERE contract_id = c.id AND status = 'In Progress') AS duty_in_progress FROM contracts c JOIN families f ON c.family_id = f.id ORDER BY c.id DESC LIMIT 5");

$overview_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(*) FROM individual_duties WHERE status = 'Pending') + (SELECT COUNT(*) FROM shared_duties WHERE status = 'Pending') AS pending, (SELECT COUNT(*) FROM individual_duties WHERE status = 'In Progress') + (SELECT COUNT(*) FROM shared_duties WHERE status = 'In Progress') AS in_progress, (SELECT COUNT(*) FROM individual_duties WHERE status = 'Completed') + (SELECT COUNT(*) FROM shared_duties WHERE status = 'Completed') AS completed"));
$pending_duties = $overview_row ? (int)$overview_row['pending'] : 0;
$in_progress_duties = $overview_row ? (int)$overview_row['in_progress'] : 0;
$completed_duties = $overview_row ? (int)$overview_row['completed'] : 0;

include "header.php";
?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value"><?php echo (int)$total_families; ?></div>
        <div class="stat-label">Total Families</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?php echo (int)$total_members; ?></div>
        <div class="stat-label">Total Family Members</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?php echo (int)$total_contracts; ?></div>
        <div class="stat-label">Total Performance Contracts</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?php echo (int)$total_duties; ?></div>
        <div class="stat-label">Total Duties</div>
    </div>
</div>

<div class="dashboard-columns">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Recently Registered Families</h2>
            <a href="families.php" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Family Head</th>
                        <th>Location</th>
                        <th>Members</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recent_families && mysqli_num_rows($recent_families) > 0) {
                        while ($r = mysqli_fetch_assoc($recent_families)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['head_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['sector'] . ' / ' . $r['cell'] . ' / ' . $r['village']); ?></td>
                        <td><?php echo (int)$r['member_count']; ?></td>
                        <td><?php echo $r['created_at'] ? date('M d, Y', strtotime($r['created_at'])) : '-'; ?></td>
                        <td class="actions"><a href="reports.php?family_id=<?php echo (int)$r['id']; ?>" class="btn-view">View</a></td>
                    </tr>
                    <?php }
                    } else { ?>
                    <tr><td colspan="5" class="empty-row">No families registered yet</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Recent Performance Contracts</h2>
            <a href="imihigo.php?tab=contracts" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Family</th>
                        <th>Contract Title</th>
                        <th>Created</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recent_contracts && mysqli_num_rows($recent_contracts) > 0) {
                        while ($r = mysqli_fetch_assoc($recent_contracts)) {
                            if ((int)$r['duty_total'] > 0 && (int)$r['duty_completed'] >= (int)$r['duty_total']) {
                                $contract_status = 'Completed';
                                $status_class = 'badge-completed';
                            } elseif ((int)$r['duty_completed'] > 0 || (int)$r['duty_in_progress'] > 0) {
                                $contract_status = 'In Progress';
                                $status_class = 'badge-in-progress';
                            } else {
                                $contract_status = 'Pending';
                                $status_class = 'badge-pending';
                            }
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['head_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo $r['created_at'] ? date('M d, Y', strtotime($r['created_at'])) : '-'; ?></td>
                        <td><span class="badge <?php echo $status_class; ?>"><?php echo $contract_status; ?></span></td>
                        <td class="actions"><a href="imihigo.php?tab=contracts" class="btn-view">View</a></td>
                    </tr>
                    <?php }
                    } else { ?>
                    <tr><td colspan="5" class="empty-row">No performance contracts created yet</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Performance Overview</h2>
        <a href="reports.php" class="btn btn-secondary btn-sm">View Reports</a>
    </div>
    <div class="performance-overview">
        <div class="perf-item pending">
            <div class="perf-value"><?php echo $pending_duties; ?></div>
            <div class="perf-label">Pending</div>
        </div>
        <div class="perf-item in-progress">
            <div class="perf-value"><?php echo $in_progress_duties; ?></div>
            <div class="perf-label">In Progress</div>
        </div>
        <div class="perf-item completed">
            <div class="perf-value"><?php echo $completed_duties; ?></div>
            <div class="perf-label">Completed</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Quick Actions</h2>
    </div>
    <div class="card-body">
        <div class="quick-actions">
            <a href="register.php" class="btn btn-primary">Register Family</a>
            <a href="members.php" class="btn btn-secondary">Add Family Member</a>
            <a href="imihigo.php?tab=contracts" class="btn btn-secondary">Create Performance Contract</a>
            <a href="reports.php" class="btn btn-secondary">View Reports</a>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
