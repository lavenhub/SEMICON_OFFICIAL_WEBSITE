<?php include 'includes/head.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="contact-page">

  <div class="contact-wrapper">

    <!-- LEFT SIDE -->
    <div class="contact-left">
      <h1>Contact Us</h1>
      <p class="contact-intro">Get in touch with Semicon Society</p>

      <div class="contact-details">
        <p><strong>Email:</strong> semicondtu@gmail.com</p>
        <p><strong>Location:</strong> AB4 803, DTU</p>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="contact-right">
      <h2>Send us a message</h2>

      <?php if (isset($_GET['success'])): ?>
        <p class="contact-success">Message sent successfully!</p>
      <?php endif; ?>

      <form method="post" action="contact_submit.php" class="contact-form">
        <input type="text" placeholder="Your Name" name="Username" required>
        <input type="email" placeholder="Your Email" name="Email_ID" required>
        <textarea placeholder="Your Message" name="mes" rows="5"></textarea>
        <button class="btn">Send</button>
      </form>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
