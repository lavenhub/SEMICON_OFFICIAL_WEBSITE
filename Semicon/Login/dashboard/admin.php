<?php include '../../includes/head.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<div class="dashboard-container">

    <header class="dashboard-header">
        <h1>Admin Dashboard</h1>
        <p>System overview & controls</p>
    </header>

    <section class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p>—</p>
        </div>
        <div class="stat-card">
            <h3>Pending Approvals</h3>
            <p>—</p>
        </div>
        <div class="stat-card">
            <h3>Total Faculty</h3>
            <p>—</p>
        </div>
    </section>

    <section class="dashboard-section">
        <h2>Admin Actions</h2>
        <div class="card-grid">
            <a class="action-card" href="../../admin/approvals.php" style="color: white; text-decoration: none;">
                Approve Registrations
            </a>
            <a class="action-card" href="../" style="color: white; text-decoration: none;">Manage Members</a>
            <a class="action-card" href="../manage_events.php" style="color: white; text-decoration: none;">Manage Events</a>
        </div>
    </section>

</div>

<?php include '../../includes/footer.php'; ?>
