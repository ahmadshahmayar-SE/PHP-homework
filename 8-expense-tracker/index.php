<?php
// اتصال به دیتابیس با PDO
$pdo = new PDO('mysql:host=localhost;dbname=beginner_crud;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// افزودن یا ویرایش اطلاعات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $value1 = trim($_POST['title'] ?? '');
    $value2 = trim($_POST['amount'] ?? '');
    if ($value1 !== '' && $value2 !== '') {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE expenses SET title = ?, amount = ? WHERE id = ?');
            $stmt->execute([$value1, $value2, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO expenses (title, amount) VALUES (?, ?)');
            $stmt->execute([$value1, $value2]);
        }
    }
    header('Location: index.php'); exit;
}
// حذف اطلاعات
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM expenses WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: index.php'); exit;
}
// نمایش ویرایش اطلاعات
$items = $pdo->query('SELECT * FROM expenses ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM expenses WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]); $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>مدیریت هزینه‌ها</title>
<style>body{font:16px Arial;max-width:800px;margin:35px auto;background:#f4f6fa}main{background:white;padding:24px;border-radius:12px}input{padding:9px;margin:5px}button{padding:9px 16px;background:#2463eb;color:white;border:0;border-radius:5px}table{width:100%;border-collapse:collapse;margin-top:20px}td,th{padding:10px;border-bottom:1px solid #ddd;text-align:right}a{margin:0 5px}</style>
<main><h1>مدیریت هزینه‌ها</h1><form method="post"><input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
<label>عنوان هزینه <input required name="title" value="<?= h($edit['title'] ?? '') ?>"></label>
<label>مبلغ <input required type="text"  step="0.01" name="amount" value="<?= h($edit['amount'] ?? '') ?>"></label>
<button><?= $edit ? 'ذخیره تغییرات' : 'افزودن' ?></button></form>
<table><tr><th>شناسه</th><th>عنوان هزینه</th><th>مبلغ</th><th>کارها</th></tr>
<?php foreach ($items as $item): ?><tr><td><?= h($item['id']) ?></td><td><?= h($item['title']) ?></td><td><?= h($item['amount']) ?></td><td><a href="?edit=<?= h($item['id']) ?>">ویرایش</a><a href="?delete=<?= h($item['id']) ?>" onclick="return confirm('حذف شود؟')">حذف</a></td></tr><?php endforeach; ?>
</table></main></html>
