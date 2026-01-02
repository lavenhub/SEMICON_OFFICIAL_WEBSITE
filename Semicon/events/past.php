<?php
include '../includes/db.php';
include '../includes/head.php';
include '../includes/navbar.php';

/* fetch past events */
$q = mysqli_query($conn, "
    SELECT *
    FROM events
    WHERE status = 'PUBLISHED'
      AND end_date < CURDATE()
    ORDER BY end_date DESC
");
?>

<section class="section">
    <h1>Past Events</h1>
    <p>Events that have already concluded</p>
</section>

<section class="events-grid">

<?php if (mysqli_num_rows($q) === 0): ?>
    <p class="no-events">No past events available.</p>
<?php endif; ?>

<?php while ($e = mysqli_fetch_assoc($q)): ?>

    <?php
        /* date display logic */
        if ($e['start_date'] === $e['end_date']) {
            $dateText = date('d M Y', strtotime($e['start_date']));
        } else {
            $dateText =
                date('d M', strtotime($e['start_date'])) .
                " – " .
                date('d M Y', strtotime($e['end_date']));
        }
    ?>

    <div class="event-card">
        <img
            src="../assets/events/<?php echo $e['poster'] ?: 'default.jpg'; ?>"
            alt="Event Poster"
            class="event-poster"
        >

        <div class="event-content">
            <h3><?php echo htmlspecialchars($e['title']); ?></h3>
            <p class="event-date"><?php echo $dateText; ?></p>

            <span class="event-badge past">Past</span>

            <a
                href="event.php?id=<?php echo $e['event_id']; ?>"
                class="event-link"
            >
                View Details
            </a>
        </div>
    </div>

<?php endwhile; ?>

</section>

<?php include '../includes/footer.php'; ?>
