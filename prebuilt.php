<?php
include("dbconnect.php");
$sql = "SELECT * FROM PrebuiltPCs";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Prebuilt PC Builds</title>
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
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .card h3 {
      color: #0052cc;
      margin-bottom: 15px;
    }
    .spec {
      margin: 6px 0;
    }
    .price {
      margin-top: 15px;
      font-size: 18px;
      font-weight: bold;
      color: #2e7d32;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Prebuilt PC Builds</h1>
  </div>

  <div class="container">
    <h2>Choose a Build That Fits Your Budget</h2>
    <div class="grid">
      <?php while($pc = $result->fetch_assoc()): ?>
        <div class="card">
          <h3><?php echo $pc['Name']; ?></h3>
          <div class="spec"><strong>CPU:</strong> <?php echo $pc['CPU']; ?></div>
          <div class="spec"><strong>GPU:</strong> <?php echo $pc['GPU']; ?></div>
          <div class="spec"><strong>RAM:</strong> <?php echo $pc['RAM']; ?></div>
          <div class="spec"><strong>Storage:</strong> <?php echo $pc['Storage']; ?></div>
          <div class="spec"><strong>Motherboard:</strong> <?php echo $pc['Motherboard']; ?></div>
          <div class="spec"><strong>Case:</strong> <?php echo $pc['Casing']; ?></div>
          <div class="price">Total: ৳<?php echo number_format($pc['Price']); ?></div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>
