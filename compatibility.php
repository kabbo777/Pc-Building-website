<?php
include("dbconnect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $comp1 = $_POST['comp1'];
  $comp2 = $_POST['comp2'];

  $sql = "SELECT IsComp FROM Compatibility 
          WHERE (CompID1 = '$comp1' AND CompID2 = '$comp2') 
             OR (CompID1 = '$comp2' AND CompID2 = '$comp1')";
  $result = $conn->query($sql);
  $message = "Compatibility data not found.";

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $message = $row['IsComp'] ? "✅ These components are compatible." : "❌ These components are NOT compatible.";
  }
}

$components = $conn->query("SELECT ComponentID, Brand, Model FROM Components");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Compatibility Checker</title>
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }
    .container {
      max-width: 600px;
      margin: 80px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #0052cc;
    }
    select, input[type=submit] {
      width: 100%;
      padding: 12px;
      margin: 15px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    input[type=submit] {
      background: #0052cc;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
    }
    input[type=submit]:hover {
      background: #003d99;
    }
    .result {
      text-align: center;
      font-size: 18px;
      margin-top: 20px;
      color: #2e7d32;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Check Component Compatibility</h2>
    <form method="post">
      <label>Select First Component:</label>
      <select name="comp1" required>
        <option value="">-- Select Component --</option>
        <?php while($row = $components->fetch_assoc()): ?>
          <option value="<?php echo $row['ComponentID']; ?>">
            <?php echo $row['Brand'] . ' ' . $row['Model']; ?>
          </option>
        <?php endwhile; ?>
      </select>

      <?php $components->data_seek(0); // reset result pointer ?>

      <label>Select Second Component:</label>
      <select name="comp2" required>
        <option value="">-- Select Component --</option>
        <?php while($row = $components->fetch_assoc()): ?>
          <option value="<?php echo $row['ComponentID']; ?>">
            <?php echo $row['Brand'] . ' ' . $row['Model']; ?>
          </option>
        <?php endwhile; ?>
      </select>

      <input type="submit" value="Check Compatibility">
    </form>

    <?php if (isset($message)): ?>
      <div class="result"><?php echo $message; ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
