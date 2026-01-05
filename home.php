<?php
session_start();

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
  <title>PC Builder Dashboard</title>
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
      margin: 0;
      padding: 0;
    }
    .header {
      background: #0052cc;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      color: #0052cc;
      margin-bottom: 20px;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }
    .card {
      background: #f9f9f9;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      transition: box-shadow 0.3s;
    }
    .card:hover {
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .card a {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 16px;
      background: #0052cc;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.3s;
    }
    .card a:hover {
      background: #003d99;
    }
    .footer {
      text-align: center;
      margin-top: 40px;
      color: #888;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Welcome, <?php echo $_SESSION['Name']; ?>!</h1>
    <p>Build your dream PC with Syed PC Builders</p>
  </div>

  <div class="container">
    <h2>What would you like to do?</h2>
    <div class="grid">
      <div class="card">
        <h3>Start a New Build</h3>
        <p>Choose components and customize your PC from scratch.</p>
        <a href="builds.php">Start Building</a>
      </div>
      <div class="card">
        <h3>View Saved Builds</h3>
        <p>Access and edit your previously saved configurations.</p>
        <a href="mybuilds.php">My Builds</a>
      </div>
      <div class="card">
        <h3>Browse Components</h3>
        <p>Explore CPUs, GPUs, RAM, storage, and more.</p>
        <a href="components.php">Browse Parts</a>
      </div>
      <div class="card">
        <h3>Pre-built Systems</h3>
        <p>Check out ready-to-go systems curated by our admins.</p>
        <a href="prebuilt.php">View Pre-builts</a>
      </div>
      <div class="card">
        <h3>AI Recommendations</h3>
        <p>Let our AI suggest the best build for your needs.</p>
        <a href="ai.php">Ask AI</a>
      </div>
      <div class="card">
        <h3>Check Compatibility</h3>
        <p>Ensure your selected parts work perfectly together.</p>
        <a href="compatibility.php">Run Check</a>
      </div>
    </div>
  </div>

  <div class="footer">
    <p>&copy; <?php echo date("Y"); ?> Syed PC Builders. All rights reserved.</p>
  </div>
</body>
</html>

