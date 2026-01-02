<?php
include 'includes/db.php';
include 'includes/head.php';
include 'includes/navbar.php';

/* helper: profile image */
function teamImage($img) {
    return (!empty($img) && file_exists("assets/images/".$img))
        ? "assets/images/".$img
        : "assets/images/team-placeholder.png";
}

/* helper: render card */
function renderCard($img, $roleText, $name, $roleClass, $extra = '') {
    ?>
    <div class="team-card <?= $roleClass ?>">
        <img src="<?= htmlspecialchars(teamImage($img)) ?>" alt="Profile">
        <h3><?= htmlspecialchars($roleText) ?></h3>
        <p><?= htmlspecialchars($name) ?></p>
        <?php if ($extra): ?>
            <small><?= htmlspecialchars($extra) ?></small>
        <?php endif; ?>
    </div>
    <?php
}
?>

<!-- ================= PAGE HEADER ================= -->
<section class="section team-heading">
    <h1>Our Team</h1>
    <p class="team-subtitle">Semicon Society Team</p>
</section>

<!-- ================= FACULTY ================= -->
<?php
$q = mysqli_query($conn, "
    SELECT u.Username, u.profile_img, f.role
    FROM users u
    JOIN faculty f ON u.User_ID = f.User_ID
    WHERE u.status = 'APPROVED'
");
?>

<section class="team-section">
    <h2 class="team-heading">Faculty</h2>
    <div class="team-grid">
        <?php while ($r = mysqli_fetch_assoc($q)):
            renderCard($r['profile_img'], $r['role'], $r['Username'], 'faculty');
        endwhile; ?>
    </div>
</section>

<!-- ================= CORE COUNCIL ================= -->
<?php
$q = mysqli_query($conn, "
    SELECT u.Username, u.profile_img, c.role
    FROM users u
    JOIN core_council c ON u.User_ID = c.User_ID
    WHERE u.status = 'APPROVED'
");
?>

<section class="team-section">
    <h2 class="team-heading">Core Council</h2>
    <div class="team-grid">
        <?php while ($r = mysqli_fetch_assoc($q)):
            renderCard($r['profile_img'], $r['role'], $r['Username'], 'core');
        endwhile; ?>
    </div>
</section>

<!-- ================= SENIOR COUNCIL ================= -->
<?php
$q = mysqli_query($conn, "
    SELECT u.Username, u.profile_img, s.role
    FROM users u
    JOIN senior_council s ON u.User_ID = s.User_ID
    WHERE u.status = 'APPROVED'
");
?>

<section class="team-section">
    <h2 class="team-heading">Senior Council</h2>
    <div class="team-grid">
        <?php while ($r = mysqli_fetch_assoc($q)):
            renderCard($r['profile_img'], $r['role'], $r['Username'], 'senior');
        endwhile; ?>
    </div>
</section>

<!-- ================= MEMBERS ================= -->
<?php
$q = mysqli_query($conn, "
    SELECT u.Username, u.profile_img,
           m.Technical_Department, m.Non_Technical_Department
    FROM users u
    JOIN members m ON u.User_ID = m.User_ID
    WHERE u.status = 'APPROVED'
");
?>

<section class="team-section">
    <h2 class="team-heading">Members</h2>
    <div class="team-grid">
        <?php while ($r = mysqli_fetch_assoc($q)):
            $dept = $r['Technical_Department'].' / '.$r['Non_Technical_Department'];
            renderCard(
                $r['profile_img'],
                'Member',
                $r['Username'],
                'member',
                $dept
            );
        endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
