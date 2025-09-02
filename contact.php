<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FitnessGym | Contact</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<section class="py-5 container">
  <h2 class="text-center mb-4 fw-bold text-danger">Contact Us</h2>
  <div class="row">
    <div class="col-md-6">
      <form>
        <input type="text" class="form-control mb-3" placeholder="Name">
        <input type="email" class="form-control mb-3" placeholder="Email">
        <textarea class="form-control mb-3" rows="5" placeholder="Message"></textarea>
        <button class="btn btn-danger w-100">Send Message</button>
      </form>
    </div>
    <div class="col-md-6">
      <h4>Our Location</h4>
      <p>123 Fitness Street, Delhi, India</p>
      <p><i class="bi bi-telephone"></i> +91 9876543210</p>
      <p><i class="bi bi-envelope"></i> info@fitnessgym.com</p>
      <iframe src="https://maps.google.com/maps?q=delhi&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="250" style="border:0;"></iframe>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>