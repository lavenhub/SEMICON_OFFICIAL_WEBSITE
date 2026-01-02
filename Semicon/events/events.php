<?php
include '../includes/db.php';
include '../includes/head.php';
include '../includes/navbar.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* determine event type */
$type = $_GET['type'] ?? 'upcoming';

switch ($type) {
    case 'past':
        $condition = "end_date < CURDATE()";
        $pageTitle = "Past Events";
        break;

    case 'ongoing':
        $condition = "CURDATE() BETWEEN start_date AND end_date";
        $pageTitle = "Ongoing Events";
        break;

    default:
        $condition = "start_date > CURDATE()";
        $pageTitle = "Upcoming Events";
        break;
}

/* fetch events */
$q = mysqli_query($conn, "
    SELECT * FROM events 
    WHERE status = 'PUBLISHED' 
      AND $condition 
    ORDER BY start_date ASC
");
?>

<section class="section">
    <h2><?php echo $pageTitle; ?></h2>
    <p class="section-subtext">Stay updated with our latest activities and workshops.</p>

    <div class="events-menu" style="justify-content: center;">
        <a href="events.php?type=upcoming" class="<?= $type=='upcoming'?'active':'' ?>">Upcoming</a>
        <a href="events.php?type=ongoing"  class="<?= $type=='ongoing'?'active':'' ?>">Ongoing</a>
        <a href="events.php?type=past"     class="<?= $type=='past'?'active':'' ?>">Past</a>
    </div>
</section>

<section class="section section-light" style="padding-top: 0;">
    
    <?php if (mysqli_num_rows($q) === 0): ?>
        <p class="no-events">No events found.</p>
    <?php else: ?>
        
        <div class="domains">
            
            <?php while ($e = mysqli_fetch_assoc($q)): ?>
                <?php
                    /* date display logic */
                    if ($e['start_date'] === $e['end_date']) {
                        $dateText = date('d M Y', strtotime($e['start_date']));
                    } else {
                        $dateText = date('d M', strtotime($e['start_date'])) . " – " . date('d M Y', strtotime($e['end_date']));
                    }
                ?>

                <div class="domain-card" style="display: flex; flex-direction: column;">
                    
                    <img src="../assets/events/<?php echo $e['poster'] ?: 'default.jpg'; ?>" 
                         alt="Event Poster" 
                         style="width: 100%; height: 200px; object-fit: cover; border-radius: var(--radius-md); margin-bottom: 1rem;">

                    <h3><?php echo htmlspecialchars($e['title']); ?></h3>
                    
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">
                        <i class="fa fa-calendar"></i> <?php echo $dateText; ?>
                    </p>

                    <div style="margin-bottom: 1rem;">
                        <?php if ($type === 'ongoing'): ?>
                            <span class="event-badge ongoing">Ongoing</span>
                        <?php elseif ($type === 'past'): ?>
                            <span class="event-badge past">Past</span>
                        <?php else: ?>
                             <span class="event-badge upcoming">Upcoming</span>
                        <?php endif; ?>
                    </div>

                    <div style="margin-top: auto;">
                        <a href="event.php?id=<?php echo $e['event_id']; ?>" class="btn">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>

        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['Rights']) && $_SESSION['Rights'] === 'ADMIN'): ?>
        <div style="margin-top: 3rem; text-align: center;">
            <a href="create_event.php" class="btn-save" style="text-decoration: none; padding: 1rem 2rem;">
                + Create New Event
            </a>
        </div>
    <?php endif; ?>

</section>

<?php include '../includes/footer.php'; ?>