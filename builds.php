<?php
session_start();

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

include("DBconnect.php");

$userID = (int) $_SESSION['UserID'];
$componentsByType = [];
$result = $conn->query("SELECT * FROM Components ORDER BY Type, Brand, Model");
while ($row = $result->fetch_assoc()) {
    $componentsByType[$row['Type']][] = $row;
}

$summary = [];
$total = 0;
$buildSaved = false;

// Handle build preview and save
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['components'])) {
    $selected = $_POST['components'];
    foreach ($selected as $type => $id) {
        $stmt = $conn->prepare("SELECT * FROM Components WHERE ComponentID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $comp = $res->fetch_assoc();
            $summary[] = $comp;
            $total += $comp['Price'];
        }
        $stmt->close();
    }

// Save build if requested
    if (isset($_POST['save_build']) && !empty($_POST['build_name'])) {
        $buildName = $_POST['build_name'];
        $componentData = json_encode($selected);
        $stmt = $conn->prepare("INSERT INTO Builds (UserID, BuildName, Components, TotalPrice) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("issd", $userID, $buildName, $componentData, $total);
        if ($stmt->execute()) {
            $buildSaved = true;
        } else {
            die("Execute failed: " . $stmt->error);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Build Your PC</title>
  <style>
    body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; color: #333; }
    .header { background: #0052cc; color: #fff; padding: 20px; text-align: center; }
    .container { max-width: 1000px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h2 { color: #0052cc; text-align: center; }
    form { margin-top: 30px; }
    .section { margin-bottom: 30px; }
    .section h3 { color: #333; margin-bottom: 10px; }
    .option { padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 10px; display: flex; align-items: center; gap: 15px; }
    .option input { margin-right: 10px; }
    .option img { width: 80px; height: 60px; object-fit: contain; border-radius: 4px; }
    .summary { background: #f0f0f0; padding: 20px; border-radius: 8px; margin-top: 30px; }
    .summary h3 { margin-top: 0; }
    .price { font-weight: bold; color: #2e7d32; }
    input[type=submit], button { background: #0052cc; color: #fff; font-weight: bold; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; }
    input[type=submit]:hover, button:hover { background: #003d99; }
    .message { text-align: center; color: green; margin-top: 20px; }
    .build-name { width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 6px; }
    .nav { text-align: center; margin-top: 20px; }
    .nav a { color: #0052cc; text-decoration: none; font-weight: bold; }
    .nav a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="header">
    <h1>Customize Your PC Build</h1>
  </div>

  <div class="container">
    <h2>Select Components</h2>
    <form method="post">
      <?php foreach ($componentsByType as $type => $components): ?>
        <div class="section">
          <h3><?php echo htmlspecialchars($type); ?></h3>
          <?php foreach ($components as $comp): ?>
            <label class="option">
              <input type="radio" name="components[<?php echo $type; ?>]" value="<?php echo $comp['ComponentID']; ?>" required>
              <?php if (!empty($comp['ImageURL'])): ?>
                <img src="<?php echo $comp['ImageURL']; ?>" alt="Image">
              <?php endif; ?>
              <div>
                <strong><?php echo $comp['Brand'] . ' ' . $comp['Model']; ?></strong><br>
                ৳ <?php echo number_format($comp['Price']); ?>
              </div>
            </label>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
      <input type="submit" value="Preview Build">
    </form>

    <?php if (!empty($summary)): ?>
      <div class="summary">
        <h3>Your Build Summary</h3>
        <ul>
          <?php foreach ($summary as $item): ?>
            <li><?php echo $item['Type'] . ': ' . $item['Brand'] . ' ' . $item['Model']; ?> — <span class="price">৳<?php echo number_format($item['Price']); ?></span></li>
          <?php endforeach; ?>
        </ul>
        <p class="price">Total Price: ৳<?php echo number_format($total); ?></p>

        <form method="post">
          <?php foreach ($_POST['components'] as $type => $id): ?>
            <input type="hidden" name="components[<?php echo $type; ?>]" value="<?php echo $id; ?>">
          <?php endforeach; ?>
          <input type="text" name="build_name" class="build-name" placeholder="Name your build" required>
          <input type="hidden" name="save_build" value="1">
          <input type="submit" value="Save Build">
        </form>
      </div>
    <?php endif; ?>

    <?php if ($buildSaved): ?>
      <div class="message">✅ Your build has been saved successfully! <a href="mybuilds.php">View My Builds</a></div>
    <?php endif; ?>

    <div class="nav">
      <a href="home.php">← Back to Home</a>
    </div>
  </div>
</body>
</html>
