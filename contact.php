<?php
require_once "config/db.php";
require_once "includes/auth.php";

$isLoggedIn = isLoggedIn();
$isPatient  = isPatient();

$success = null;
$error   = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$isPatient) {
        $error = "Only registered patients can request a session.";
    } else {

        $mental_problem = trim($_POST['mental_problem'] ?? '');

        if ($mental_problem === '') {
            $error = "Please describe your concern.";
        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO session_requests (patient_id, mental_problem)
                 VALUES (?, ?)"
            );

            $stmt->execute([
                $_SESSION['user']['id'],
                $mental_problem
            ]);

            $success = "Your session request has been sent to admin. You will be contacted soon.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact | Mercy Mind Therapy</title>
  <?php require_once "includes/links.php"; ?>
</head>
<body class="bg-rose-100">

<div class="bg-green-800">
  <?php require_once "includes/header.php"; ?>
</div>

<section class="max-w-6xl mx-auto px-6 py-16">
  <div class="grid md:grid-cols-2 gap-12">

    <!-- LEFT: Contact Info -->
    <div class="bg-white shadow p-10">
      <h1 class="text-5xl font-serif mb-4">Contact Us</h1>
      <p class="text-gray-700 leading-relaxed">
        If you are feeling stressed, anxious, or emotionally overwhelmed, you can reach out to us.
        Registered patients can request a therapy session directly from here.
      </p>

      <div class="mt-8 space-y-4 text-gray-700">
        <p><strong>Email:</strong> needhelp@company.com</p>
        <p><strong>Phone:</strong> +9831(0000)-9680</p>
        <p><strong>Location:</strong> Melbourne, Australia</p>
      </div>
    </div>

    <!-- RIGHT: Session Request -->
    <div class="bg-white shadow p-10">

      <h2 class="text-3xl font-serif mb-4">Request a Session</h2>

      <?php if ($error): ?>
        <p class="bg-red-100 text-red-700 px-4 py-3 mb-4">
          <?= htmlspecialchars($error) ?>
        </p>
      <?php endif; ?>

      <?php if ($success): ?>
        <p class="bg-green-100 text-green-700 px-4 py-3 mb-4">
          <?= htmlspecialchars($success) ?>
        </p>
      <?php endif; ?>

      <?php if (!$isLoggedIn): ?>

        <p class="text-gray-700">
          Please <a href="auth/login.php" class="text-rose-400 underline">login</a>
          to request a therapy session.
        </p>

      <?php elseif (!$isPatient): ?>

        <p class="text-gray-700">
          Only patients can request therapy sessions.
        </p>

      <?php else: ?>

        <form method="POST" class="space-y-5">
          <div>
            <label class="block font-medium mb-1">Describe your concern</label>
            <textarea
              name="mental_problem"
              rows="5"
              required
              class="w-full border px-4 py-3 focus:outline-none"
              placeholder="Briefly explain what kind of support you are looking for..."
            ></textarea>
          </div>

          <button type="submit" class="btn">
            Send Request
          </button>
        </form>

      <?php endif; ?>

    </div>

  </div>
</section>

<?php require_once "includes/footer.php"; ?>

</body>
</html>
