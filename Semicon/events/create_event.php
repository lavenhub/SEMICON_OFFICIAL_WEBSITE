<?php
session_start();
include '../includes/db.php';

/* access control */
if (!isset($_SESSION['Rights']) || !in_array($_SESSION['Rights'], ['CORE','ADMIN','FACULTY'])) {
    die("Access denied");
}
?>

<?php include '../includes/head.php'; ?>
<?php include '../includes/navbar.php'; ?>

<section class="section">
    <h1>Create Event</h1>
    <p>Add a new event (single‑day or multi‑day)</p>
</section>

<section class="event-form-section">

<form method="post" action="save_event.php" enctype="multipart/form-data" class="event-form">

    <!-- TITLE -->
    <label>Event Title</label>
    <input type="text" name="title" required>

    <!-- DESCRIPTION -->
    <label>Description</label>
    <textarea name="description" rows="6" required></textarea>

    <!-- DATES -->
    <div class="form-row">
        <div>
            <label>Start Date</label>
            <input type="date" name="start_date" required>
        </div>

        <div>
            <label>End Date</label>
            <input type="date" name="end_date" required>
        </div>
    </div>

    <!-- TIMES (OPTIONAL) -->
    <div class="form-row">
        <div>
            <label>Start Time (optional)</label>
            <input type="time" name="start_time">
        </div>

        <div>
            <label>End Time (optional)</label>
            <input type="time" name="end_time">
        </div>
    </div>

    <!-- VENUE -->
    <label>Venue</label>
    <input type="text" name="venue" required>

    <!-- POSTER -->
    <label>Event Poster (optional)</label>
    <input type="file" name="poster" accept="image/*">

    <!-- ACTION BUTTONS -->
    <div class="form-actions">
        <button type="submit" name="status" value="DRAFT" class="btn-draft">
            Save as Draft
        </button>

        <button type="submit" name="status" value="PUBLISHED" class="btn-publish">
            Publish Event
        </button>
    </div>

</form>

</section>

<?php include '../includes/footer.php'; ?>
