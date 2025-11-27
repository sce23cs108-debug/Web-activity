<?php
// index.php - registration form
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Online Registration Form</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="assets/js/app.js" defer></script>
</head>
<body>
  <main class="container">
    <h1>Online Application / Registration</h1>

    <form id="regForm" action="success.php" method="post" novalidate>
      <div class="row">
        <label for="first_name">First Name *</label>
        <input id="first_name" name="first_name" required>
      </div>
      <div class="row">
        <label for="last_name">Last Name *</label>
        <input id="last_name" name="last_name" required>
      </div>

      <div class="row">
        <label for="email">Email *</label>
        <input id="email" name="email" type="email" required>
      </div>

      <div class="row">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="tel">
      </div>

      <div class="row">
        <label for="dob">Date of Birth</label>
        <input id="dob" name="dob" type="date">
      </div>

      <div class="row">
        <label for="gender">Gender</label>
        <select id="gender" name="gender">
          <option value="">-- Select --</option>
          <option>Female</option>
          <option>Male</option>
          <option>Non-binary</option>
          <option>Prefer not to say</option>
        </select>
      </div>

      <div class="row">
        <label for="program">Program Applying For *</label>
        <select id="program" name="program" required>
          <option value="">-- Select Program --</option>
          <option>Computer Science</option>
          <option>Business</option>
          <option>Design</option>
          <option>Other</option>
        </select>
      </div>

      <div class="row">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"></textarea>
      </div>

      <div class="row buttons">
        <button type="submit" id="submitBtn">Submit Application</button>
        <button type="reset" id="resetBtn">Reset</button>
      </div>
    </form>

    <footer class="note">Fields marked * are required. This is a demo app — do not submit sensitive data.</footer>
  </main>
</body>
</html>
