<?php
include "db_conn.php";

$msg = "";

// Upload image logic
if (isset($_POST['upload'])) {
    $image = $_FILES['image']['name'];
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($ext, $allowed)) {
        $target = "uploads/slider/" . basename($image);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            mysqli_query($conn, "INSERT INTO slider (image) VALUES ('$image')");
            $msg = "Image uploaded successfully!";
        } else {
            $msg = "Failed to upload image.";
        }
    } else {
        $msg = "Only JPG and PNG images are allowed.";
    }
}

// Delete logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = mysqli_query($conn, "SELECT image FROM slider WHERE id = $id");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        unlink("uploads/slider/" . $row['image']);
        mysqli_query($conn, "DELETE FROM slider WHERE id = $id");
    }
    header("Location: slider.php?page=manage");
    exit;
}

// Decide view
$page = isset($_GET['page']) ? $_GET['page'] : 'add';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Slider Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff8f5;
      font-family: 'Poppins', sans-serif;
    }
    .sidebar {
      height: 100vh;
      background-color: #923535;
      color: white;
      padding: 30px 20px;
    }
    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      margin-bottom: 15px;
      font-weight: 600;
    }
    .sidebar a.active, .sidebar a:hover {
      background-color: #7b2e2e;
      padding: 8px 10px;
      border-radius: 10px;
    }
    .content {
      padding: 30px;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn-custom {
      background-color: #923535;
      color: white;
      border-radius: 10px;
      font-weight: 600;
    }
    .btn-custom:hover {
      background-color: #7b2e2e;
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <h4>Slider Menu</h4>
      <a href="slider.php?page=add" class="<?= $page == 'add' ? 'active' : '' ?>">➕ Add Slider</a>
      <a href="slider.php?page=manage" class="<?= $page == 'manage' ? 'active' : '' ?>">📂 Manage Slider</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-9 content">
      <?php if ($msg): ?>
        <div class="alert alert-info"><?= $msg ?></div>
      <?php endif; ?>

      <?php if ($page == 'add'): ?>
        <h3>Add New Slider Image</h3>
        <form method="post" enctype="multipart/form-data" class="mt-4" style="max-width: 400px;">
          <div class="mb-3">
            <label class="form-label">Choose Image (JPG/PNG only)</label>
            <input type="file" name="image" class="form-control" required>
          </div>
          <button type="submit" name="upload" class="btn btn-custom">Upload</button>
        </form>

      <?php elseif ($page == 'manage'): ?>
        <h3>Manage Slider Images</h3>
        <div class="row mt-4">
          <?php
          $res = mysqli_query($conn, "SELECT * FROM slider ORDER BY id DESC");
          while ($row = mysqli_fetch_assoc($res)) { ?>
            <div class="col-md-4 mb-4">
              <div class="card">
                <img src="uploads/slider/<?= $row['image'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body text-center">
                  <a href="slider.php?page=manage&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this image?')">Delete</a>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
