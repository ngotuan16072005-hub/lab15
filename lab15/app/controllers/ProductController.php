<?php
class ProductController {
  private ProductModel $model;

  public function __construct(private PDO $pdo) {
    $this->model = new ProductModel($pdo);
  }

  private function uploadImage(string $field): ?string {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) throw new Exception("Lỗi upload!");

    $tmp = $_FILES[$field]['tmp_name'];
    $mime = mime_content_type($tmp);

    $allow = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allow[$mime])) throw new Exception("Chỉ cho phép JPG/PNG/WEBP");

    $name = uniqid('img_', true) . '.' . $allow[$mime];
    $dest = UPLOAD_DIR . DIRECTORY_SEPARATOR . $name;

    if (!move_uploaded_file($tmp, $dest)) throw new Exception("Không lưu được ảnh");
    return $name;
  }

  public function index(): void {
    $limit = 5;
    $page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    $totalRows  = $this->model->countAll();
    $totalPages = (int)ceil($totalRows / $limit);
    if ($totalPages < 1) $totalPages = 1;

    if ($page < 1) $page = 1;
    if ($page > $totalPages) $page = $totalPages;

    $offset   = ($page - 1) * $limit;
    $products = $this->model->getPage($limit, $offset);

    require __DIR__ . '/../views/products/index.php';
  }

  public function create(): void {
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      try {
        $name  = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        if ($name === '') throw new Exception("Tên không được rỗng");

        $image = $this->uploadImage('image');
        $this->model->insert($name, $price, $image);

        appLog("CREATE: name=$name price=$price image=" . ($image ?? 'null'));

        setFlash('success', 'Thêm thành công!');
        header("Location: index.php?controller=product&action=index&page=$page");
        exit;
      } catch (Exception $e) {
        appLog("CREATE ERROR: " . $e->getMessage());
        setFlash('error', $e->getMessage());
        header("Location: index.php?controller=product&action=create&page=$page");
        exit;
      }
    }

    require __DIR__ . '/../views/products/create.php';
  }

  public function edit(): void {
    $id   = (int)($_GET['id'] ?? 0);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    $product = $this->model->find($id);
    if (!$product) die("Not found");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      try {
        $name  = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        if ($name === '') throw new Exception("Tên không được rỗng");

        $newImage = $this->uploadImage('image');
        $imageToSave = $newImage ?? $product['image'];

        if ($newImage && $product['image']) {
          $old = UPLOAD_DIR . DIRECTORY_SEPARATOR . $product['image'];
          if (is_file($old)) @unlink($old);
        }

        $this->model->update($id, $name, $price, $imageToSave);
        appLog("EDIT: id=$id name=$name price=$price");

        setFlash('success', 'Cập nhật thành công!');
        header("Location: index.php?controller=product&action=index&page=$page");
        exit;
      } catch (Exception $e) {
        appLog("EDIT ERROR: " . $e->getMessage());
        setFlash('error', $e->getMessage());
        header("Location: index.php?controller=product&action=edit&id=$id&page=$page");
        exit;
      }
    }

    require __DIR__ . '/../views/products/edit.php';
  }

  public function delete(): void {
    $id   = (int)($_GET['id'] ?? 0);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    $p = $this->model->find($id);
    if ($p && $p['image']) {
      $path = UPLOAD_DIR . DIRECTORY_SEPARATOR . $p['image'];
      if (is_file($path)) @unlink($path);
    }

    $this->model->delete($id);
    appLog("DELETE: id=$id");

    setFlash('success', 'Đã xóa!');
    header("Location: index.php?controller=product&action=index&page=$page");
    exit;
  }
}
