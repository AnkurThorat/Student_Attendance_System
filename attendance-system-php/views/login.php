<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<form method="POST" action="controllers/AuthController.php">
  <h2>Teacher Login</h2>
  <input name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button name="login">Login</button>
</form>