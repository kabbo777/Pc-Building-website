<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

include("DBconnect.php");

$userID = (int) $_SESSION['UserID'];

// Fetch builds using prepared statement
$stmt = $conn->prepare("SELECT * FROM Builds WHERE UserID = ? ORDER BY CreatedAt DESC");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $userID);
if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Builds</title>
  <style>
    body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; color: #333; }
    .header { background: #0052cc; color: #fff; padding: 20px; text-align: center; }
    .container { max-width: 1000px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h2 { color: #0052cc; text-align: center; }
    .build { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 10px; background: #f9f9f9; }
    .build h3 { margin-top: 0; }
    .price { color: #2e7d32; font-weight: bold; }
    ul { padding-left: 20px; }
    .nav { text-align: center; margin-top: 30px; }
    .nav a { color: #0052cc; text-decoration: none; font-weight: bold; margin: 0 10px; }
    .nav a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="header">
    <h1>My Saved PC Builds</h1>
  </div>

  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['Name']); ?>!</h2>

    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="build">
          <h3><?php echo htmlspecialchars($row['BuildName']); ?></h3>
          <p><strong>Created:</strong> <?php echo $row['CreatedAt']; ?></p>
          <p class="price">Total Price: ৳<?php echo number_format($row['TotalPrice']); ?></p>
          <p><strong>Components:</strong></p>
          <ul>
            <?php
              $components = json_decode($row['Components'], true);
              foreach ($components as $type => $id) {
                $compStmt = $conn->prepare("SELECT Brand, Model FROM Components WHERE ComponentID = ?");
                $compStmt->bind_param("i", $id);
                $compStmt->execute();
                $compResult = $compStmt->get_result();
                if ($compResult->num_rows > 0) {
                  $comp = $compResult->fetch_assoc();
                  echo "<li><strong>$type:</strong> {$comp['Brand']} {$comp['Model']}</li>";
                } else {
                  echo "<li><strong>$type:</strong> [Component not found]</li>";
                }
                $compStmt->close();
              }
            ?>
          </ul>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center;">You haven't saved any builds yet. Go to <a href="builds.php">Build Your PC</a> to get started!</p>
    <?php endif; ?>

    <div class="nav">
      <a href="home.php">← Back to Home</a>
      <a href="builds.php">🛠 Build a New PC</a>
    </div>
  </div>
</body>
</html>
