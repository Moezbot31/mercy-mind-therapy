<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About | Mercy Mind Therapy</title>
  <?php require_once "includes/links.php"; ?>
</head>
<body class="bg-rose-100">

<div class="bg-green-800">
  <?php require_once "includes/header.php"; ?>
</div>

<section class="max-w-6xl mx-auto px-6 py-16">
  <div class="grid md:grid-cols-2 gap-12 items-center bg-white rounded-lg shadow-lg shadow-rose-200">
    <div class="px-8">
      <h1 class="text-4xl font-serif mb-5">About Mercy Mind Therapy</h1>
      <p class="text-gray-700 leading-relaxed">
        Mercy Mind Therapy is a mental wellness platform where patients can connect with professional doctors based on
        expertise and reviews. Our goal is to make it simple, private, and supportive for anyone who wants help with
        stress, anxiety, emotional wellbeing, and personal growth.
      </p>

      <p class="text-gray-700 leading-relaxed mt-3">
        Patients can register and request sessions. Admin manages doctors, reviews requests, and schedules session timings.
      </p>

      <div class="mt-8">
        <a href="services.php" class="btn">Explore Services</a>
      </div>
    </div>

    <div class="relative">
      <img src="assets/img/bookit.jpg" alt="About" class="w-full h-[420px] object-cover shadow rounded-r-lg" />
      <div class="absolute bottom-6 left-6 bg-green-800 text-white px-6 py-4 shadow">
        <p class="font-serif text-2xl">Support • Care • Growth</p>
      </div>
    </div>
  </div>
</section>

<section class="max-w-6xl mx-auto px-6 pb-16">
  <div class="bg-green-800 text-white p-10 rounded-lg shadow-lg shadow-rose-200">
    <h2 class="text-4xl font-serif mb-3">Our Promise</h2>
    <p class="text-white/80 leading-relaxed max-w-4xl pl-8">
      We aim to provide a respectful, confidential environment where patients can seek professional help. Our platform
      supports clean scheduling, role-based access, and doctor assignment so the right support reaches the right patient.
    </p>
  </div>
</section>

<?php require_once "includes/footer.php"; ?>

</body>
</html>
