<?php
session_start();
include("dbconnect.php");

// Access control
if (!isset($_SESSION['UserID']) || !isset($_SESSION['IsAdmin']) || !$_SESSION['IsAdmin']) {
  $_SESSION['redirect_after_login'] = 'admin_edit_components.php';
  header("Location: index.php");
  exit();
}

$message = "";

// Handle update request (including ComponentID and Image upload)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $old_id = $_POST['old_id'];
    $new_id = $_POST['id'];
    $type   = $_POST['type'];
    $brand  = $_POST['brand'];
    $model  = $_POST['model'];
    $price  = $_POST['price'];

    // Handle image upload if provided
    $imagePath = $_POST['current_image']; // keep old image by default
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    $stmt = $conn->prepare("UPDATE Components 
                            SET ComponentID=?, Type=?, Brand=?, Model=?, Price=?, ImageURL=? 
                            WHERE ComponentID=?");
    $stmt->bind_param("isssdsi", $new_id, $type, $brand, $model, $price, $imagePath, $old_id);

    if ($stmt->execute()) {
        $message = "Component updated successfully!";
    } else {
        $message = "Error updating component: " . $conn->error;
    }
    $stmt->close();
}

// Handle insert request (with ComponentID and Image upload)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['insert'])) {
    $id    = $_POST['id'];
    $type  = $_POST['type'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $price = $_POST['price'];

    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    $stmt = $conn->prepare("INSERT INTO Components (ComponentID, Type, Brand, Model, Price, ImageURL) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssds", $id, $type, $brand, $model, $price, $imagePath);

    if ($stmt->execute()) {
        $message = "New component added successfully!";
    } else {
        $message = "Error adding component: " . $conn->error;
    }
    $stmt->close();
}

// Fetch all components
$result = $conn->query("SELECT * FROM Components ORDER BY ComponentID ASC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - Manage Components</title>
  <style>
    body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; color: #333; }
    .container { max-width: 1100px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #0052cc; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 10px; text-align: center; }
    input[type=text], input[type=number], input[type=file] { width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
    input[type=submit] { background: #0052cc; color: #fff; font-weight: bold; padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; }
    input[type=submit]:hover { background: #003d99; }
    .message { text-align: center; margin-top: 15px; color: green; }
    .logout { text-align: center; margin-top: 20px; }
    .logout a { color: #0052cc; text-decoration: none; font-weight: bold; }
    .logout a:hover { text-decoration: underline; }
    .insert-form { margin-top: 30px; padding: 20px; border: 1px solid #ccc; border-radius: 8px; background: #f9f9f9; }
    .insert-form h3 { text-align: center; color: #0052cc; }
    img { max-width: 100px; border-radius: 6px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo $_SESSION['Name']; ?>! Manage Components</h2>

    <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

    <!-- Existing components table -->
    <table>
      <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Brand</th>
        <th>Model</th>
        <th>Price (৳)</th>
        <th>Image</th>
        <th>Action</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <form method="post" enctype="multipart/form-data">
          <td>
              <input type="number" name="id" value="<?php echo $row['ComponentID']; ?>" required>
              <input type="hidden" name="old_id" value="<?php echo $row['ComponentID']; ?>">
          </td>
          <td><input type="text" name="type" value="<?php echo $row['Type']; ?>" required></td>
          <td><input type="text" name="brand" value="<?php echo $row['Brand']; ?>" required></td>
          <td><input type="text" name="model" value="<?php echo $row['Model']; ?>" required></td>
          <td><input type="number" name="price" value="<?php echo $row['Price']; ?>" required></td>
          <td>
              <?php if (!empty($row['ImageURL'])): ?>
                <img src="<?php echo $row['ImageURL']; ?>" alt="Component Image"><br>
              <?php endif; ?>
              <input type="hidden" name="current_image" value="<?php echo $row['ImageURL']; ?>">
              <input type="file" name="image">
          </td>
          <td><input type="submit" name="update" value="Update"></td>
        </form>
      </tr>
      <?php } ?>
    </table>

    <!-- Insert new component form -->
    <div class="insert-form">
      <h3>Add New Component</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="number" name="id" placeholder="Component ID" required>
        <input type="text" name="type" placeholder="Component Type" required>
        <input type="text" name="brand" placeholder="Brand" required>
        <input type="text" name="model" placeholder="Model" required>
        <input type="number" name="price" placeholder="Price (৳)" required>
        <input type="file" name="image">
        <input type="submit" name="insert" value="Add Component">
      </form>
    </div>

    <div class="logout">
      <a href="logout.php">Logout</a>
    </div>
  </div>
</body>
</html>





