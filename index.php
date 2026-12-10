<?php
require_once "session.php";
include "header.php";
?>

<section class="hero">
    <div class="hero-inner">
        <div>
            
            <h1>DUHIGURE MU MIRYANGO</h1>
            <p class="hero-sub">Building stronger families through shared responsibilities.</p>
            <p class="hero-desc">DUHIGURE MU MIRYANGO is a family-level performance contract management program in Gatunda Sector. It helps families organize their development commitments by recording individual and shared responsibilities.</p>
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary btn-lg">Register Your Family</a>
                <a href="guide.php" class="btn btn-outline btn-lg">Read the User Guide</a>
            </div>
        </div>
        <div class="hero-panel" aria-label="What the system records">
            <div class="hero-panel-title">What the system records</div>
            <ul class="hero-panel-list">
                <li>General information about the family</li>
                <li>Information about every family member</li>
                <li>The family performance contract (Imihigo)</li>
                <li>Individual duties of each family member</li>
                <li>Duties shared by the whole family</li>
            </ul>
        </div>
    </div>
</section>

<div class="container">

    <section class="content-section" id="about">
        <div class="section-header-center">
            <h2>About DUHIGURE MU MIRYANGO</h2>
        </div>

        <div class="two-column">
            <div class="text-block">
                <h3>What the program is</h3>
                <p>The DUHIGURE MU MIRYANGO program is a family-level performance contract system that encourages families to participate in their own development.</p>
                <p>It records family information, individual responsibilities and duties shared by family members. The system supports accountability by helping families understand and organize their commitments.</p>
                <p>Families can enter their information through the forms on this website, or receive assistance from an Intore mu Ikoranabuhanga or an administrative authority. The family provides the information and identifies its commitments; the person assisting only helps enter them.</p>
            </div>
            <div>
                <h3>Purpose and objectives</h3>
                <ol class="objectives-list">
                    <li><div><strong>Record complete family information</strong><span>Head of family, contact details and location.</span></div></li>
                    <li><div><strong>Record information about every family member</strong><span>Names, gender, date of birth and relationship.</span></div></li>
                    <li><div><strong>Organize individual performance duties</strong><span>Responsibilities assigned to specific members.</span></div></li>
                    <li><div><strong>Record shared family responsibilities</strong><span>Commitments that the whole family works on together.</span></div></li>
                    <li><div><strong>Support accountability and follow-up</strong><span>Reports that show progress at family level.</span></div></li>
                </ol>
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="section-header-center">
            <h2>How the system works</h2>
            <p>From learning about the program to administrative reporting, in five steps.</p>
        </div>
        <div class="process-steps">
            <div class="process-step">
                <div class="process-step-number">1</div>
                <div>
                    <h3 class="process-step-title">Read about the program</h3>
                    <p class="process-step-desc">Visitors understand the purpose of DUHIGURE MU MIRYANGO and how the system works.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-step-number">2</div>
                <div>
                    <h3 class="process-step-title">Register your family</h3>
                    <p class="process-step-desc">The family provides its general information through the family registration form.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-step-number">3</div>
                <div>
                    <h3 class="process-step-title">Add family members</h3>
                    <p class="process-step-desc">Record the required information for each family member.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-step-number">4</div>
                <div>
                    <h3 class="process-step-title">Record performance commitments</h3>
                    <p class="process-step-desc">Individual duties are assigned to family members, while shared duties are recorded as responsibilities of the entire family.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-step-number">5</div>
                <div>
                    <h3 class="process-step-title">Administrative management and reporting</h3>
                    <p class="process-step-desc">Authorized administrators manage family information, performance contracts and duties, and present reports.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <h2 class="cta-title">Start by registering your family.</h2>
        <p class="cta-desc">Provide your family&rsquo;s information and organize your individual and shared development commitments through DUHIGURE MU MIRYANGO.</p>
        <div class="cta-buttons">
            <a href="register.php" class="btn btn-primary btn-lg">Register Your Family</a>
            <a href="guide.php" class="btn btn-outline btn-lg">Read the User Guide</a>
        </div>
    </section>

</div>
<?php include "footer.php"; ?>
