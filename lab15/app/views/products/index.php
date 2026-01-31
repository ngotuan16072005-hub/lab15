<?php
function pageUrl(int $p): string {
  return "index.php?controller=product&action=index&page=".$p;
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h3>Danh sách sản phẩm</h3>

<?php if ($m=getFlash('success')): ?>
  <div class="alert alert-success"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>
<?php if ($m=getFlash('error')): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>

<a class="btn btn-success mb-3"
   href="index.php?controller=product&action=create&page=<?= $page ?>">+ Thêm</a>

<p>Trang <b><?= $page ?></b>/<?= $totalPages ?> — Tổng <b><?= $totalRows ?></b> bản ghi</p>

<table class="table table-bordered align-middle">
  <thead><tr><th>ID</th><th>Tên</th><th>Giá</th><th>Ảnh</th><th>Thao tác</th></tr></thead>
  <tbody>
  <?php foreach($products as $it): ?>
    <tr>
      <td><?= $it['id'] ?></td>
      <td><?= htmlspecialchars($it['name']) ?></td>
      <td><?= number_format((float)$it['price'],0,',','.') ?></td>
      <td>
        <?php if(!empty($it['image'])): ?>
          <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($it['image']) ?>" width="60">
        <?php endif; ?>
      </td>
      <td>
        <a class="btn btn-sm btn-primary"
           href="index.php?controller=product&action=edit&id=<?= $it['id'] ?>&page=<?= $page ?>">Sửa</a>
        <a class="btn btn-sm btn-danger"
           href="index.php?controller=product&action=delete&id=<?= $it['id'] ?>&page=<?= $page ?>"
           onclick="return confirm('Xóa?')">Xóa</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<nav>
  <ul class="pagination">
    <li class="page-item <?= $page<=1?'disabled':'' ?>"><a class="page-link" href="<?= pageUrl(1) ?>">First</a></li>
    <li class="page-item <?= $page<=1?'disabled':'' ?>"><a class="page-link" href="<?= pageUrl($page-1) ?>">Prev</a></li>
    <?php for($i=1;$i<=$totalPages;$i++): ?>
      <li class="page-item <?= $i==$page?'active':'' ?>"><a class="page-link" href="<?= pageUrl($i) ?>"><?= $i ?></a></li>
    <?php endfor; ?>
    <li class="page-item <?= $page>=$totalPages?'disabled':'' ?>"><a class="page-link" href="<?= pageUrl($page+1) ?>">Next</a></li>
    <li class="page-item <?= $page>=$totalPages?'disabled':'' ?>"><a class="page-link" href="<?= pageUrl($totalPages) ?>">Last</a></li>
  </ul>
</nav>

</body>
</html>
