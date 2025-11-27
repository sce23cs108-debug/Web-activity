<?php
// success.php - process the registration form and display formatted output

function clean($v){
    return htmlspecialchars(trim((string)$v), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$required = ['first_name','last_name','email','program'];
$missing = [];
foreach($required as $r){
    if(empty($_POST[$r])) $missing[] = $r;
}

if(!empty($missing)){
    http_response_code(400);
    ?>
    <!doctype html>
    <html><head><meta charset="utf-8"><title>Missing fields</title>
    <link rel="stylesheet" href="assets/css/style.css">
    </head><body>
      <main class="container">
        <h1>Submission Error</h1>
        <p class="error">Required fields are missing: <?php echo implode(', ', $missing); ?></p>
        <p><a href="index.php" class="btn">Go back to form</a></p>
      </main>
    </body></html>
    <?php
    exit;
}

$data = [];
$data['first_name'] = clean($_POST['first_name'] ?? '');
$data['last_name']  = clean($_POST['last_name'] ?? '');
$data['email']      = clean($_POST['email'] ?? '');
$data['phone']      = clean($_POST['phone'] ?? '');
$data['dob']        = clean($_POST['dob'] ?? '');
$data['gender']     = clean($_POST['gender'] ?? '');
$data['program']    = clean($_POST['program'] ?? '');
$data['address']    = clean($_POST['address'] ?? '');

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Application Received</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script>
    function doPrint(){ window.print(); }
  </script>
</head>
<body>
  <main class="container result">
    <h1>Application Received</h1>
    <p class="lead">Thank you, <?php echo $data['first_name'] . ' ' . $data['last_name']; ?>. Your application has been received.</p>

    <section class="card">
      <h2 class="card-title">Applicant Details</h2>
      <dl>
        <dt>Full name</dt><dd><?php echo $data['first_name'] . ' ' . $data['last_name']; ?></dd>
        <dt>Email</dt><dd><?php echo $data['email']; ?></dd>
        <dt>Phone</dt><dd><?php echo $data['phone'] ?: '—'; ?></dd>
        <dt>Date of birth</dt><dd><?php echo $data['dob'] ?: '—'; ?></dd>
        <dt>Gender</dt><dd><?php echo $data['gender'] ?: '—'; ?></dd>
        <dt>Program</dt><dd><?php echo $data['program']; ?></dd>
        <dt>Address</dt><dd><?php echo nl2br($data['address']) ?: '—'; ?></dd>
      </dl>
    </section>

    <div class="row buttons">
      <button onclick="doPrint()" class="btn">Print</button>
      <a href="index.php" class="btn">Submit another</a>
    </div>
  </main>
</body>
</html>
