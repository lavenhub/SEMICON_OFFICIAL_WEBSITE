<?php
session_start();
include '../includes/db.php';

/* access control */
if (!isset($_SESSION['Rights']) || !in_array($_SESSION['Rights'], ['CORE','ADMIN','FACULTY'])) {
    die("Access denied");
}

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$event_id = $_GET['id'];

/* fetch event */
$stmt = mysqli_prepare($conn, "
    SELECT * FROM events
    WHERE event_id = ?
");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    die("Event not found");
}
?>

<?php include '../includes/head.php'; ?>
<?php include '../includes/navbar.php'; ?>

<section class="section">
    <h1>Edit Event</h1>
    <p>Update event details</p>
</section>

<section class="event-form-section">

<form method="post" action="update_event.php" enctype="multipart/form-data" class="event-form">

    <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">

    <!-- TITLE -->
    <label>Event Title</label>
    <input
        type="text"
        name="title"
        value="<?php echo htmlspecialchars($event['title']); ?>"
        required
    >

    <!-- DESCRIPTION -->
    <label>Description</label>
    <textarea name="description" rows="6" required><?php
        echo htmlspecialchars($event['description']);
    ?></textarea>

    <!-- DATES -->
    <div class="form-row">
        <div>
            <label>Start Date</label>
            <input
                type="date"
                name="start_date"
                value="<?php echo $event['start_date']; ?>"
                required
            >
        </div>

        <div>
            <label>End Date</label>
            <input
                type="date"
                name="end_date"
                value="<?php echo $event['end_date']; ?>"
                required
            >
        </div>
    </div>

    <!-- TIMES -->
    <div class="form-row">
        <div>
            <label>Start Time (optional)</label>
            <input
                type="time"
                name="start_time"
                value="<?php echo $event['start_time']; ?>"
            >
        </div>

        <div>
            <label>End Time (optional)</label>
            <input
                type="time"
                name="end_time"
                value="<?php echo $event['end_time']; ?>"
            >
        </div>
    </div>

    <!-- VENUE -->
    <label>Venue</label>
    <input
        type="text"
        name="venue"
        value="<?php echo htmlspecialchars($event['venue']); ?>"
        required
    >

    <!-- CURRENT POSTER -->
    <?php if (!empty($event['poster'])): ?>
        <p><strong>Current Poster:</strong></p>
        <img
            src="../assets/events/<?php echo $event['poster']; ?>"
            style="max-width:200px;border-radius:10px;margin-bottom:1rem;"
        >
    <?php endif; ?>

    <!-- NEW POSTER -->
    <label>Change Poster (optional)</label>
    <input type="file" name="poster" accept="image/*">

    <!-- STATUS -->
    <label>Status</label>
    <select name="status">
        <option value="DRAFT" <?php if ($event['status']==='DRAFT') echo 'selected'; ?>>
            Draft
        </option>
        <option value="PUBLISHED" <?php if ($event['status']==='PUBLISHED') echo 'selected'; ?>>
            Published
        </option>
    </select>

    <!-- ACTION BUTTONS -->
    <div class="form-actions">
        <button type="submit" class="btn-publish">Update Event</button>
        <a href="events.php" class="btn-draft">Cancel</a>
    </div>

</form>

</section>

<?php include '../includes/footer.php'; ?>
