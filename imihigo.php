<?php
require_once "session.php";
require_login();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valid_statuses = array('Pending', 'In Progress', 'Completed');
    if (isset($_POST['create_contract'])) {
        $family_id = (int)$_POST['family_id'];
        $title = mysqli_real_escape_string($conn, trim($_POST['title']));
        $description = mysqli_real_escape_string($conn, trim($_POST['description']));
        $fam_res = $family_id > 0 ? mysqli_query($conn, "SELECT id FROM families WHERE id=$family_id") : false;
        $existing = ($fam_res && mysqli_num_rows($fam_res) > 0) ? mysqli_query($conn, "SELECT id FROM contracts WHERE family_id=$family_id") : false;
        if (!$fam_res || mysqli_num_rows($fam_res) === 0 || $title === "" || ($existing && mysqli_num_rows($existing) > 0)) {
            $_SESSION['msg'] = "Select a registered family without a contract and enter the contract title.";
            $_SESSION['msg_type'] = 'error';
            header("Location: imihigo.php?tab=contracts");
            exit;
        }
        mysqli_query($conn, "INSERT INTO contracts (family_id,title,description) VALUES ($family_id,'$title','$description')");
        $_SESSION['msg'] = "Performance contract created successfully.";
        $_SESSION['msg_type'] = 'success';
        header("Location: imihigo.php?tab=contracts");
        exit;
    }
    if (isset($_POST['add_individual'])) {
        $contract_id = (int)$_POST['contract_id'];
        $member_id = (int)$_POST['member_id'];
        $description = mysqli_real_escape_string($conn, trim($_POST['description']));
        $target = mysqli_real_escape_string($conn, trim($_POST['target']));
        $deadline = mysqli_real_escape_string($conn, trim($_POST['deadline']));
        $status = mysqli_real_escape_string($conn, trim($_POST['status']));
        $cres = $contract_id > 0 ? mysqli_query($conn, "SELECT family_id FROM contracts WHERE id=$contract_id") : false;
        $contract = $cres ? mysqli_fetch_assoc($cres) : null;
        $mres = $member_id > 0 ? mysqli_query($conn, "SELECT family_id FROM family_members WHERE id=$member_id") : false;
        $member = $mres ? mysqli_fetch_assoc($mres) : null;
        if (!$contract || !$member || (int)$member['family_id'] !== (int)$contract['family_id'] || $description === "" || !in_array($status, $valid_statuses)) {
            $_SESSION['msg'] = "The duty was not added. Select a member of the contract's family and complete the required fields.";
            $_SESSION['msg_type'] = 'error';
            header("Location: imihigo.php?tab=individual");
            exit;
        }
        mysqli_query($conn, "INSERT INTO individual_duties (contract_id,member_id,description,target,deadline,status) VALUES ($contract_id,$member_id,'$description','$target','$deadline','$status')");
        $_SESSION['msg'] = "Individual duty added successfully.";
        $_SESSION['msg_type'] = 'success';
        header("Location: imihigo.php?tab=individual");
        exit;
    }
    if (isset($_POST['add_shared'])) {
        $contract_id = (int)$_POST['contract_id'];
        $description = mysqli_real_escape_string($conn, trim($_POST['description']));
        $target = mysqli_real_escape_string($conn, trim($_POST['target']));
        $deadline = mysqli_real_escape_string($conn, trim($_POST['deadline']));
        $status = mysqli_real_escape_string($conn, trim($_POST['status']));
        $cres = $contract_id > 0 ? mysqli_query($conn, "SELECT id FROM contracts WHERE id=$contract_id") : false;
        if (!$cres || mysqli_num_rows($cres) === 0 || $description === "" || !in_array($status, $valid_statuses)) {
            $_SESSION['msg'] = "The shared duty was not added. Select a contract and complete the required fields.";
            $_SESSION['msg_type'] = 'error';
            header("Location: imihigo.php?tab=shared");
            exit;
        }
        mysqli_query($conn, "INSERT INTO shared_duties (contract_id,description,target,deadline,status) VALUES ($contract_id,'$description','$target','$deadline','$status')");
        $_SESSION['msg'] = "Shared duty added successfully.";
        $_SESSION['msg_type'] = 'success';
        header("Location: imihigo.php?tab=shared");
        exit;
    }
}

if (isset($_GET['delete_contract'])) {
    $id=(int)$_GET['delete_contract'];
    mysqli_query($conn,"DELETE FROM contracts WHERE id=$id");
    header("Location: imihigo.php"); exit;
}
if (isset($_GET['delete_ind'])) {
    $id=(int)$_GET['delete_ind'];
    mysqli_query($conn,"DELETE FROM individual_duties WHERE id=$id");
    header("Location: imihigo.php"); exit;
}
if (isset($_GET['delete_shared'])) {
    $id=(int)$_GET['delete_shared'];
    mysqli_query($conn,"DELETE FROM shared_duties WHERE id=$id");
    header("Location: imihigo.php"); exit;
}

include "header.php";
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Performance Contracts</h2>
    </div>
    
    <div class="imihigo-tabs">
        <button class="imihigo-tab active" data-tab="contracts">Contracts</button>
        <button class="imihigo-tab" data-tab="individual">Individual Duties</button>
        <button class="imihigo-tab" data-tab="shared">Shared Duties</button>
    </div>

    <!-- Contracts Tab -->
    <div class="tab-panel active" id="tab-contracts">
        <div class="section">
            <h3 class="mb-2">Create Performance Contract</h3>
            <form method="post" class="mb-3">
                <input type="hidden" name="create_contract" value="1">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><span class="required">*</span> Family</label>
                        <select name="family_id" class="form-control" required>
                            <?php $fres=mysqli_query($conn,"SELECT id,head_name FROM families ORDER BY head_name"); while($f=mysqli_fetch_assoc($fres)) echo "<option value='".$f['id']."'>".htmlspecialchars($f['head_name'])."</option>"; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><span class="required">*</span> Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g., 2024-2025 Family Performance Contract">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Describe the contract objectives..."></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Contract</button>
                </div>
            </form>
        </div>
        
        <hr class="divider">
        
        <div class="section">
            <div class="section-header">
                <h3 class="section-title">Existing Contracts</h3>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Family</th>
                            <th>Title</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res=mysqli_query($conn,"SELECT c.id,f.head_name,c.title,c.created_at FROM contracts c JOIN families f ON c.family_id=f.id ORDER BY c.id DESC");
                        if (mysqli_num_rows($res) > 0) {
                            while($r=mysqli_fetch_assoc($res)) { 
                                echo "<tr>";
                                echo "<td>".htmlspecialchars($r['head_name'])."</td>";
                                echo "<td>".htmlspecialchars($r['title'])."</td>";
                                echo "<td>".date('M d, Y', strtotime($r['created_at']))."</td>";
                                echo "<td class='actions'><a href='imihigo.php?delete_contract=".$r['id']."' class='btn btn-delete btn-sm' onclick='return confirm(\"Delete this contract?\")'>Delete</a></td>";
                                echo "</tr>"; 
                            }
                        } else {
                            echo "<tr><td colspan='4' class='empty-row'>No contracts created yet</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Individual Duties Tab -->
    <div class="tab-panel" id="tab-individual">
        <div class="section">
            <h3 class="mb-2">Add Individual Duty</h3>
            <form method="post" class="mb-3">
                <input type="hidden" name="add_individual" value="1">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><span class="required">*</span> Contract</label>
                        <select name="contract_id" class="form-control" required id="contract-select-ind">
                            <option value="">Select a contract</option>
                            <?php $cres=mysqli_query($conn,"SELECT c.id, c.family_id, f.head_name, c.title FROM contracts c JOIN families f ON c.family_id=f.id ORDER BY c.id DESC"); while($c=mysqli_fetch_assoc($cres)) echo "<option value='".$c['id']."' data-family='".$c['family_id']."'>".htmlspecialchars($c['head_name']." - ".$c['title'])."</option>"; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><span class="required">*</span> Member</label>
                        <select name="member_id" class="form-control" required id="member-select-ind">
                            <option value="">Select contract first</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label"><span class="required">*</span> Description</label>
                    <textarea name="description" class="form-control" rows="3" required placeholder="Describe the duty..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Target</label>
                        <input type="text" name="target" class="form-control" placeholder="e.g., 5000 kg maize harvest">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Duty</button>
                </div>
            </form>
        </div>
        
        <hr class="divider">
        
        <div class="section">
            <div class="section-header">
                <h3 class="section-title">Individual Duties</h3>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Contract</th>
                            <th>Member</th>
                            <th>Description</th>
                            <th>Target</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res=mysqli_query($conn,"SELECT id.*, c.title, f.head_name, fm.first_name, fm.last_name FROM individual_duties id JOIN contracts c ON id.contract_id=c.id JOIN families f ON c.family_id=f.id JOIN family_members fm ON id.member_id=fm.id ORDER BY id.id DESC");
                        if (mysqli_num_rows($res) > 0) {
                            while($r=mysqli_fetch_assoc($res)) { 
                                $statusClass = $r['status']==='Completed'?'badge-completed':($r['status']==='In Progress'?'badge-in-progress':'badge-pending');
                                echo "<tr>";
                                echo "<td>".htmlspecialchars($r['head_name']." - ".$r['title'])."</td>";
                                echo "<td>".htmlspecialchars($r['first_name']." ".$r['last_name'])."</td>";
                                echo "<td>".htmlspecialchars($r['description'])."</td>";
                                echo "<td>".htmlspecialchars($r['target'])."</td>";
                                echo "<td>".($r['deadline']?date('M d, Y', strtotime($r['deadline'])):'-')."</td>";
                                echo "<td><span class='badge $statusClass'>".htmlspecialchars($r['status'])."</span></td>";
                                echo "<td class='actions'><a href='imihigo.php?delete_ind=".$r['id']."' class='btn btn-delete btn-sm' onclick='return confirm(\"Delete this duty?\")'>Delete</a></td>";
                                echo "</tr>"; 
                            }
                        } else {
                            echo "<tr><td colspan='7' class='empty-row'>No individual duties added yet</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Shared Duties Tab -->
    <div class="tab-panel" id="tab-shared">
        <div class="section">
            <h3 class="mb-2">Add Shared Family Duty</h3>
            <form method="post" class="mb-3">
                <input type="hidden" name="add_shared" value="1">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><span class="required">*</span> Contract</label>
                        <select name="contract_id" class="form-control" required>
                            <option value="">Select a contract</option>
                            <?php $cres=mysqli_query($conn,"SELECT c.id,f.head_name,c.title FROM contracts c JOIN families f ON c.family_id=f.id ORDER BY c.id DESC"); while($c=mysqli_fetch_assoc($cres)) echo "<option value='".$c['id']."'>".htmlspecialchars($c['head_name']." - ".$c['title'])."</option>"; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label"><span class="required">*</span> Description</label>
                    <textarea name="description" class="form-control" rows="3" required placeholder="Describe the shared duty..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Target</label>
                        <input type="text" name="target" class="form-control" placeholder="e.g., Build family house">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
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
        </div>
        
        <hr class="divider">
        
        <div class="section">
            <div class="section-header">
                <h3 class="section-title">Shared Family Duties</h3>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Contract</th>
                            <th>Description</th>
                            <th>Target</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res=mysqli_query($conn,"SELECT sd.*, c.title, f.head_name FROM shared_duties sd JOIN contracts c ON sd.contract_id=c.id JOIN families f ON c.family_id=f.id ORDER BY sd.id DESC");
                        if (mysqli_num_rows($res) > 0) {
                            while($r=mysqli_fetch_assoc($res)) { 
                                $statusClass = $r['status']==='Completed'?'badge-completed':($r['status']==='In Progress'?'badge-in-progress':'badge-pending');
                                echo "<tr>";
                                echo "<td>".htmlspecialchars($r['head_name']." - ".$r['title'])."</td>";
                                echo "<td>".htmlspecialchars($r['description'])."</td>";
                                echo "<td>".htmlspecialchars($r['target'])."</td>";
                                echo "<td>".($r['deadline']?date('M d, Y', strtotime($r['deadline'])):'-')."</td>";
                                echo "<td><span class='badge $statusClass'>".htmlspecialchars($r['status'])."</span></td>";
                                echo "<td class='actions'><a href='imihigo.php?delete_shared=".$r['id']."' class='btn btn-delete btn-sm' onclick='return confirm(\"Delete this duty?\")'>Delete</a></td>";
                                echo "</tr>"; 
                            }
                        } else {
                            echo "<tr><td colspan='6' class='empty-row'>No shared duties added yet</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
   
    const tabs = document.querySelectorAll('.imihigo-tab');
    const panels = document.querySelectorAll('.tab-panel');
    const topbarTitle = document.getElementById('topbar-title');
    const tabInfo = {
        contracts: 'Performance Contracts',
        individual: 'Individual Duties',
        shared: 'Shared Duties'
    };

    function activateTab(target) {
        tabs.forEach(t => t.classList.toggle('active', t.dataset.tab === target));
        panels.forEach(p => p.classList.toggle('active', p.id === 'tab-' + target));
        if (tabInfo[target] && topbarTitle) {
            topbarTitle.textContent = tabInfo[target];
        }
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', 'imihigo.php?tab=' + target);
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            activateTab(this.dataset.tab);
        });
    });

    const initialTab = new URLSearchParams(window.location.search).get('tab');
    if (initialTab && tabInfo[initialTab]) {
        activateTab(initialTab);
    }

    // Contract -> Member filtering for Individual Duties
    const contractSelectInd = document.getElementById('contract-select-ind');
    const memberSelectInd = document.getElementById('member-select-ind');
    
    if (contractSelectInd && memberSelectInd) {
        contractSelectInd.addEventListener('change', function() {
            const contractId = this.value;
            memberSelectInd.innerHTML = '<option value="">Loading members...</option>';
            
            if (contractId) {
                fetch('get_members.php?contract_id=' + contractId)
                    .then(response => response.json())
                    .then(data => {
                        memberSelectInd.innerHTML = '<option value="">Select a member</option>';
                        data.forEach(member => {
                            const opt = document.createElement('option');
                            opt.value = member.id;
                            opt.textContent = member.name;
                            memberSelectInd.appendChild(opt);
                        });
                    })
                    .catch(() => {
                        memberSelectInd.innerHTML = '<option value="">Error loading members</option>';
                    });
            } else {
                memberSelectInd.innerHTML = '<option value="">Select contract first</option>';
            }
        });
    }
});
</script>
<?php include "footer.php"; ?>
