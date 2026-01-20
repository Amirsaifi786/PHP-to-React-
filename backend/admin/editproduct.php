<?php
require 'header.php';

// 🟢 Fetch existing product
if (isset($_GET['ided'])) {
  $id = base64_decode($_GET['ided']);
  $product = mysqli_query($conn, "SELECT * FROM product WHERE id = '$id'");
  $fetchproduct = mysqli_fetch_assoc($product);
}

// 🟢 Form submission
if (isset($_POST['submit'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $specification = mysqli_real_escape_string($conn, $_POST['specification']);

  // Upload directory
  $uploadDir = "image/";
  $uploadedImages = [];

  // 🟢 Handle multiple image uploads
  if (!empty($_FILES['gallery']['name'][0])) {
    foreach ($_FILES['gallery']['name'] as $key => $fileName) {
      $tmpName = $_FILES['gallery']['tmp_name'][$key];

      if (!empty($tmpName)) {
        $safeName = time() . '_' . basename($fileName);
        $targetPath = $uploadDir . $safeName;

        if (move_uploaded_file($tmpName, $targetPath)) {
          $uploadedImages[] = $safeName;
        }
      }
    }
  }

  // 🕒 Current timestamp
  date_default_timezone_set("Asia/Kolkata");
  $date = date('Y-m-d H:i:s');

  // 🟢 If new images are uploaded, replace old ones
  if (!empty($uploadedImages)) {
    $images = implode(',', $uploadedImages);
    $updateQuery = "UPDATE product SET 
                      category = '$category',
                      name = '$name',
                      image = '$images',
                      title = '$title',
                      description = '$description',
                      specification = '$specification',
                      date = '$date'
                    WHERE id = '$id'";
  } else {
    // 🟢 Keep old images if no new ones are uploaded
    $updateQuery = "UPDATE product SET 
                      category = '$category',
                      name = '$name',
                      title = '$title',
                      description = '$description',
                      specification = '$specification',
                      date = '$date'
                    WHERE id = '$id'";
  }

  // 🟢 Execute query
  if (mysqli_query($conn, $updateQuery)) {
    $msg = '<div class="alert alert-primary alert-dismissible fade show" role="alert">
              Product updated successfully...
            </div>';
    echo "<script>setTimeout(() => window.location = 'products.php', 1000);</script>";
  } else {
    $msg = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
              Error!! Please try again...
            </div>';
  }
}
?>

<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="page-title">Edit Product</h2>
        <div class="row">
          <div class="col-md-12">
            <div class="card shadow mb-4">
              <div class="card-header">
                <strong class="card-title">Edit Product</strong>
                <a href="products.php" class="btn btn-primary float-right ml-3">
                  <i class="fe fe-arrow-left"></i> Product List
                </a>
              </div>

              <div class="card-body">
                <form class="needs-validation" method="POST" enctype="multipart/form-data" novalidate>
                  <?php if (isset($msg)) echo $msg; ?>

                  <div class="form-row">
                    <div class="col-md-4 mb-4">
                      <label for="category">Category</label>
                      <select class="custom-select" name="category" id="category" required>
                        <option disabled>Select Category from this menu</option>
                        <?php
                        $selectcat = mysqli_query($conn, "SELECT * FROM category WHERE status = '1'");
                        while ($fetchcat = mysqli_fetch_assoc($selectcat)) {
                          $selected = ($fetchproduct['category'] == $fetchcat['id']) ? 'selected' : '';
                          echo "<option value='{$fetchcat['id']}' $selected>{$fetchcat['name']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="col-md-4 mb-3">
                      <label for="validationCustom34">Product Name</label>
                      <input type="text" class="form-control" id="validationCustom34" name="name" 
                             value="<?php echo htmlspecialchars($fetchproduct['name']); ?>" required>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="col-md-12 mb-3">
                      <label for="customFile">Product Images</label>
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="customFile" name="gallery[]" multiple>
                        <label class="custom-file-label" for="customFile">Choose files</label>
                      </div>
                      <?php if (!empty($fetchproduct['image'])): ?>
                        <div class="mt-3 d-flex flex-wrap gap-2">
                          <?php 
                          $imgs = explode(',', $fetchproduct['image']);
                          foreach ($imgs as $img): ?>
                            <img src="image/<?php echo $img; ?>" alt="" width="100" height="100" style="object-fit: cover; border-radius: 6px; margin-right: 5px;">
                          <?php endforeach; ?>
                        </div>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="col-md-12 mb-3">
                      <label for="editor1">Title Description</label>
                      <textarea class="form-control" name="title" id="editor1"><?php echo htmlspecialchars($fetchproduct['title']); ?></textarea>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="col-md-12 mb-3">
                      <label for="description">Description</label>
                      <textarea class="form-control" name="description" id="description" rows="4"><?php echo htmlspecialchars($fetchproduct['description']); ?></textarea>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="col-md-12 mb-3">
                      <label for="specification">Specification</label>
                      <textarea class="form-control" name="specification" id="specification" rows="4"><?php echo htmlspecialchars($fetchproduct['specification']); ?></textarea>
                    </div>
                  </div>

                  <button class="btn btn-primary" name="submit" type="submit">Update Product</button>
                </form>
              </div> <!-- /.card-body -->
            </div> <!-- /.card -->
          </div> <!-- /.col -->
        </div>
      </div>
    </div>
  </div>
</main>

<!-- CKEditor Integration -->
<script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
<script>
  CKEDITOR.replace('editor1');
  CKEDITOR.replace('description');
  CKEDITOR.replace('specification');
</script>
<?php require 'footer.php'; ?>
