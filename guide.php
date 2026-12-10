<?php
require_once "session.php";
include "header.php";
?>
<div class="page-header">
    <h1 class="page-title">User Guide</h1>
    <p class="page-subtitle">How to register your family and record its performance commitments.</p>
</div>

<div class="guide-category">
    <h3 class="guide-category-title">A. Family Registration</h3>
    <ol class="guide-steps">
        <li><span>Open the <a href="register.php">Register Family</a> page.</span></li>
        <li><span>Enter the head of family name, contact, sector, cell and village. Complete the fields marked with an asterisk. An email address and other details are optional.</span></li>
        <li><span>Submit the form. The message &ldquo;Family registered successfully&rdquo; confirms that your family has been recorded.</span></li>
    </ol>
</div>

<div class="guide-category">
    <h3 class="guide-category-title">B. Adding Family Members</h3>
    <ol class="guide-steps">
        <li><span>Open the <a href="add_member.php">Add Family Members</a> page and select your registered family. Members are recorded after the family registration.</span></li>
        <li><span>For each member, the recorded information includes names, gender, date of birth and relationship to the head of family.</span></li>
        <li><span>Repeat this for every family member, and check that the information is accurate.</span></li>
    </ol>
</div>

<div class="guide-category">
    <h3 class="guide-category-title">C. Individual Performance Duties</h3>
    <ol class="guide-steps">
        <li><span>On the <a href="create_contract.php">Performance Contract</a> page, individual responsibilities are assigned to specific family members under the family performance contract.</span></li>
        <li><span>Each duty may have a target and a deadline.</span></li>
        <li><span>Progress is recorded as <strong>Pending</strong>, <strong>In Progress</strong> or <strong>Completed</strong>.</span></li>
    </ol>
</div>

<div class="guide-category">
    <h3 class="guide-category-title">D. Shared Family Duties</h3>
    <ol class="guide-steps">
        <li><span>On the <a href="create_contract.php">Performance Contract</a> page, shared duties are responsibilities of the whole family, carried out by the members together.</span></li>
        <li><span>Each shared duty may have a target and a deadline.</span></li>
        <li><span>Progress is recorded as <strong>Pending</strong>, <strong>In Progress</strong> or <strong>Completed</strong>.</span></li>
    </ol>
</div>

<div class="guide-category">
    <h3 class="guide-category-title">E. Getting Assistance</h3>
    <p>If you need help entering your family&rsquo;s information, an <strong>Intore mu Ikoranabuhanga</strong> or an <strong>administrative authority</strong> can assist you.</p>
</div>
<?php include "footer.php"; ?>
