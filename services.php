<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Services | Mercy Mind Therapy</title>
  <?php require_once "includes/links.php"; ?>
</head>
<body class="bg-rose-100">

<div class="bg-green-800">
  <?php require_once "includes/header.php"; ?>
</div>

<section class="relative bg-rose-100">
  <div class="text-center">
    <h1 class="text-rose-400 font-semibold text-xl pt-20">OUR SERVICES</h1>
    <h1 class="text-5xl font-serif leading-tight pb-6">
      Support That Fits <br> Your Needs
    </h1>
  </div>

  <!-- 4 Service Cards -->
  <div class="card-body">

    <div class="relative w-75">
      <div class="card-content">
        <span class="card-icon">
          <i class="fa-solid fa-user-group"></i>
        </span>
        <h4 class="text-lg font-serif font-semibold">Individual Counselling</h4>
        <hr class="mt-6 text-white">
        <p class="card-text">
          One-to-one private sessions to help with stress, confidence, emotions, and daily mental challenges.
        </p>
        <span class="card-count">01</span>
      </div>
    </div>

    <div class="relative w-75 mt-40">
      <div class="card-content">
        <span class="card-icon">
          <i class="fa-solid fa-heart-circle-plus"></i>
        </span>
        <h4 class="text-lg font-serif font-semibold">Anxiety & Stress Support</h4>
        <hr class="mt-6 text-white">
        <p class="card-text">
          Practical support plans to manage anxiety, panic symptoms, overthinking, and work-life stress.
        </p>
        <span class="card-count">02</span>
      </div>
    </div>

    <div class="relative w-75">
      <div class="card-content">
        <span class="card-icon">
          <i class="fa-solid fa-people-arrows"></i>
        </span>
        <h4 class="text-lg font-serif font-semibold">Relationship Counselling</h4>
        <hr class="mt-6 text-white">
        <p class="card-text">
          Improve communication, build trust, and reduce conflicts through guided counselling sessions.
        </p>
        <span class="card-count">03</span>
      </div>
    </div>

    <div class="relative w-75 mt-40">
      <div class="card-content">
        <span class="card-icon">
          <i class="fa-solid fa-brain"></i>
        </span>
        <h4 class="text-lg font-serif font-semibold">Emotional Wellbeing</h4>
        <hr class="mt-6 text-white">
        <p class="card-text">
          Support for mood swings, low motivation, emotional burnout, and building healthy routines.
        </p>
        <span class="card-count">04</span>
      </div>
    </div>

  </div>
</section>

<!-- Our Team (same feel as index) -->
<section class="bg-rose-100">
  <div class="text-center">
    <h1 class="text-rose-400 font-semibold text-xl pt-20">OUR EXPERTS</h1>
    <h1 class="text-5xl font-serif leading-tight mb-6">
      Meet Our Team Members
    </h1>
  </div>

  <div class="card-body pb-25">

    <div class="img-card">
      <div class="relative">
        <img src="assets/img/doctor1.png" alt="Doctor" class="w-full h-[320px] object-cover hover:scale-105" />
        <h4 class="img-card-h">Hckims D. Rswana</h4>
        <p class="img-card-p">Therapy Expert</p>
      </div>
    </div>

    <div class="img-card">
      <div class="relative">
        <img src="assets/img/doctor2.png" alt="Doctor" class="w-full h-[320px] object-cover hover:scale-105" />
        <h4 class="img-card-h">Hckims D. Rswana</h4>
        <p class="img-card-p">Therapy Expert</p>
      </div>
    </div>

    <div class="img-card">
      <div class="relative">
        <img src="assets/img/doctor3.png" alt="Doctor" class="w-full h-[320px] object-cover hover:scale-105" />
        <h4 class="img-card-h">Damien D. Cristian</h4>
        <p class="img-card-p">Client, California</p>
      </div>
    </div>

    <div class="img-card">
      <div class="relative">
        <img src="assets/img/doctor4.png" alt="Doctor" class="w-full h-[320px] object-cover hover:scale-105" />
        <h4 class="img-card-h">Ravids D. Emmert</h4>
        <p class="img-card-p">Psycho Founder</p>
      </div>
    </div>

  </div>
</section>

<?php require_once "includes/footer.php"; ?>

</body>
</html>
