<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Edit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h3>Sửa sản phẩm #<?= $product['id'] ?></h3>

<?php if($m=getFlash('error')): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Tên</label>
    <input class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Giá</label>
    <input class="form-control" name="price" type="number" step="0.01"
           value="<?= htmlspecialchars($product['price']) ?>" required>
  </div>

  <div class="col-12">
    <label class="form-label">Ảnh hiện tại</label><br>
    <?php if(!empty($product['image'])): ?>
      <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($product['image']) ?>" width="80">
    <?php else: ?>
      <span class="text-muted">Chưa có</span>
    <?php endif; ?>
  </div>

  <div class="col-12">
    <label class="form-label">Chọn ảnh mới</label>
    <input class="form-control" type="file" name="image" accept="image/*">
  </div>

  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary">Cập nhật</button>
    <a class="btn btn-secondary"
       href="index.php?controller=product&action=index&page=<?= (int)($_GET['page'] ?? 1) ?>">Quay lại</a>
  </div>
</form>

</body>
</html>
