<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FitnessGym | Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<header class="hero d-flex align-items-center text-center text-white">
  <div class="container">
    <h1>Train Hard, Stay Fit</h1>
    <p class="lead">Join our gym and transform your life today</p>
    <a href="contact.php" class="btn btn-danger btn-lg mt-3">Join Now</a>
  </div>
</header>
<section class="py-5">
  <div class="container text-center">
    <h2 class="mb-4 fw-bold text-danger">Our Core Programs</h2>
    <div class="row g-4">
      <div class="col-md-4"><div class="card p-4 shadow-sm"><h4>Strength</h4><p>Build power and endurance.</p></div></div>
      <div class="col-md-4"><div class="card p-4 shadow-sm"><h4>Cardio</h4><p>Boost stamina and burn calories.</p></div></div>
      <div class="col-md-4"><div class="card p-4 shadow-sm"><h4>Yoga</h4><p>Balance mind and body.</p></div></div>
    </div>
  </div>
</section>
<section class="py-5 bg-dark">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold text-danger">What Our Members Say</h2>
    <div id="reviewCarousel" class="carousel slide">
      <div class="carousel-inner text-center">
        <div class="carousel-item active"><p>"Amazing trainers and great environment!"</p><strong>- Rahul</strong></div>
        <div class="carousel-item"><p>"I lost 15kg in 4 months. Best gym ever."</p><strong>- Neha</strong></div>
        <div class="carousel-item"><p>"Top-class equipment and support."</p><strong>- Aman</strong></div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>