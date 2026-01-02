<?php
include '../includes/head.php';
include '../includes/navbar.php';

$type = $_GET['type'] ?? 'error'; // default to error if missing
$msg  = $_GET['msg'] ?? 'unknown';

/* --- Message Mapping --- */
$messages = [
    'invalid_access' => [
        'title' => 'Invalid Access',
        'text'  => 'You are not allowed to access this page directly.',
        'sub'   => 'Please log in or register first.'
    ],
    'missing_fields' => [
        'title' => 'Incomplete Form',
        'text'  => 'Please fill all required fields and try again.',
        'sub'   => 'Check for empty inputs.'
    ],
    'faculty_role_required' => [
        'title' => 'Faculty Role Required',
        'text'  => 'Please select a valid faculty role before submitting the form.',
        'sub'   => 'This field is mandatory for faculty registration.'
    ],
    'registration_complete' => [
        'title' => 'Registration Submitted',
        'text'  => 'Your registration has been submitted successfully.',
        'sub'   => 'Please wait for <strong>admin approval</strong>. You will receive an email once approved.'
    ],
    'unknown' => [
        'title' => 'Something went wrong',
        'text'  => 'An unexpected error occurred.',
        'sub'   => 'Please try again or contact support.'
    ]
];

// Fallback to unknown if msg key doesn't exist
$data = $messages[$msg] ?? $messages['unknown'];

// Determine Icon Styles based on type
if ($type === 'success') {
    $icon = '✔';
    $iconStyle = ''; // Uses default .success-icon green styles
} else {
    $icon = '✖';
    // Override the Green with Red for errors
    $iconStyle = 'background: rgba(220, 38, 38, 0.1); color: var(--accent-red); border-color: var(--accent-red);';
}
?>

<section class="section success-section">
    <div class="success-card">

        <div class="success-icon" style="<?= $iconStyle ?>">
            <?= $icon ?>
        </div>

        <h1><?= $data['title'] ?></h1>

        <p class="success-text">
            <?= $data['text'] ?>
        </p>

        <?php if (!empty($data['sub'])): ?>
            <p class="info-text">
                <?= $data['sub'] ?>
            </p>
        <?php endif; ?>

        <div class="success-actions">
            <a href="/Semicon/index.php" class="btn-primary">
                Go to Home
            </a>

            <?php if ($type !== 'success'): ?>
                <a href="javascript:history.back()" class="btn-secondary">
                    Try Again
                </a>
            <?php else: ?>
                <a href="/Semicon/contact.php" class="btn-secondary">
                    Contact Support
                </a>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php include '../includes/footer.php'; ?>