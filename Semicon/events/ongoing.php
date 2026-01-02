<?php
include '../includes/db.php';
include '../includes/head.php';
include '../includes/navbar.php';

/* fetch ongoing events */
$q = mysqli_query($conn, "
    SELECT *
    FROM events
    WHERE status = 'PUBLISHED'
      AND CURDATE() BETWEEN start_date AND end_date
    ORDER BY start_date ASC
");
?>

<section class="section">
    <h1>Ongoing Events</h1>
    <p>Events currently happening</p>
</section>

<section class="events-grid">

<?php if (mysqli_num_rows($q) === 0): ?>
    <p class="no-events">No ongoing events right now.</p>
<?php endif; ?>

<?php while ($e = mysqli_fetch_assoc($q)): ?>

    <?php
        /* date display */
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
        >

        <div class="event-content">
            <h3><?php echo htmlspecialchars($e['title']); ?></h3>
            <p class="event-date"><?php echo $dateText; ?></p>

            <span class="event-badge ongoing">Ongoing</span>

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
