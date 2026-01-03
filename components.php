<?php
include("dbconnect.php");
$result = $conn->query("SELECT * FROM Components");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Components</title>
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      color: #333;
    }
    .header {
      background: #0052cc;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #0052cc;
      margin-bottom: 30px;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: transform 0.3s, box-shadow 0.3s;
      text-align: center;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .card a {
      text-decoration: none;
      color: inherit;
      display: block;
    }
    .card img {
      max-width: 100%;
      height: 180px;
      object-fit: contain;
      margin-bottom: 15px;
      border-radius: 6px;
    }
    .card h3 {
      margin: 0 0 10px;
      color: #0052cc;
    }
    .card p {
      margin: 5px 0;
    }
    .price {
      font-weight: bold;
      color: #2e7d32;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Available Components</h1>
  </div>

  <div class="container">
    <h2>Browse Our PC Parts Collection</h2>
    <div class="grid">
      <?php while($row = $result->fetch_assoc()): ?>
        <?php
          $searchQuery = urlencode($row['Brand'] . ' ' . $row['Model']);
          $googleURL = "https://www.google.com/search?q=$searchQuery";
        ?>
        <div class="card">
          <a href="<?php echo $googleURL; ?>" target="_blank">
            <img src="<?php echo !empty($row['ImageURL']) ? $row['ImageURL'] : 'images/default.png'; ?>" alt="<?php echo $row['Brand'].' '.$row['Model']; ?>">
            <h3><?php echo $row['Brand'] . ' ' . $row['Model']; ?></h3>
            <p><strong>Type:</strong> <?php echo $row['Type']; ?></p>
            <p><strong>Brand:</strong> <?php echo $row['Brand']; ?></p>
            <p><strong>Model:</strong> <?php echo $row['Model']; ?></p>
            <p class="price">৳ <?php echo number_format($row['Price']); ?></p>
          </a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>
