<?php
include '../includes/db.php';
include '../includes/head.php';
include '../includes/navbar.php';

if (!isset($_GET['id'])) {
    die("Invalid event");
}

$event_id = $_GET['id'];

/* fetch published event */
$stmt = mysqli_prepare($conn, "
    SELECT *
    FROM events
    WHERE event_id = ?
      AND status = 'PUBLISHED'
");

mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    die("Event not found");
}

/* date label logic */
if ($event['start_date'] === $event['end_date']) {
    $dateText = date('d M Y', strtotime($event['start_date']));
} else {
    $dateText =
        date('d M Y', strtotime($event['start_date'])) .
        " – " .
        date('d M Y', strtotime($event['end_date']));
}

/* event status badge */
$today = date('Y-m-d');
if ($event['end_date'] < $today) {
    $badge = '<span class="event-badge past">Past Event</span>';
} elseif ($event['start_date'] <= $today && $event['end_date'] >= $today) {
    $badge = '<span class="event-badge ongoing">Ongoing Event</span>';
} else {
    $badge = '<span class="event-badge upcoming">Upcoming Event</span>';
}
?>

<section class="section event-detail">

    <div class="event-header">
        <img
            src="../assets/events/<?php echo $event['poster'] ?: 'default.jpg'; ?>"
            alt="Event Poster"
            class="event-poster"
        >
    </div>

    <div class="event-body">

        <h1><?php echo htmlspecialchars($event['title']); ?></h1>

        <?php echo $badge; ?>

        <p class="event-date">
            <strong>Date:</strong> <?php echo $dateText; ?>
        </p>

        <?php if (!empty($event['start_time'])): ?>
            <p class="event-time">
                <strong>Time:</strong>
                <?php
                    echo date('h:i A', strtotime($event['start_time']));
                    if (!empty($event['end_time'])) {
                        echo " – " . date('h:i A', strtotime($event['end_time']));
                    }
                ?>
            </p>
        <?php endif; ?>

        <p class="event-venue">
            <strong>Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
        </p>

        <div class="event-description">
            <?php echo nl2br(htmlspecialchars($event['description'])); ?>
        </div>

        <a href="events.php" class="back-link">← Back to Events</a>

    </div>
</section>

<?php include '../includes/footer.php'; ?>
