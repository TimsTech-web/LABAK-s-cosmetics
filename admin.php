<?php
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/middleware.php';
require_admin_middleware();
require_valid_csrf();

$store = store_read();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_product') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'cosmetics'));
        $price = (int) ($_POST['price'] ?? 0);
        $image = trim((string) ($_POST['image'] ?? ''));
        if ($name === '' || $price <= 0 || $image === '') {
            $message = 'Product name, image, and a valid price are required.';
        } else {
            $store['products'][] = ['id' => uniqid('p', true), 'name' => $name, 'category' => $category, 'price' => $price, 'image' => $image];
            store_write($store);
            $message = 'Product added.';
        }
    }
    if ($action === 'delete_product') {
        $id = (string) ($_POST['id'] ?? '');
        $store['products'] = array_values(array_filter($store['products'] ?? [], fn($p) => ($p['id'] ?? '') !== $id));
        store_write($store);
        $message = 'Product deleted.';
    }
    if ($action === 'add_video') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $url = trim((string) ($_POST['url'] ?? ''));
        $poster = trim((string) ($_POST['poster'] ?? ''));
        if ($title === '' || $url === '') {
            $message = 'Video title and URL are required.';
        } else {
            $store['videos'][] = ['id' => uniqid('v', true), 'title' => $title, 'url' => $url, 'poster' => $poster];
            store_write($store);
            $message = 'Educational video added.';
        }
    }
    if ($action === 'delete_video') {
        $id = (string) ($_POST['id'] ?? '');
        $store['videos'] = array_values(array_filter($store['videos'] ?? [], fn($v) => ($v['id'] ?? '') !== $id));
        store_write($store);
        $message = 'Video deleted.';
    }
}

$store = store_read();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Labak's Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F4F1EC]">
<nav class="bg-[#1A1A1A] text-white px-6 py-4 flex items-center justify-between">
    <a href="index.php" class="font-bold"><i class="fa-solid fa-gem text-[#D4AF37] mr-2"></i>LABAK'S ADMIN</a>
    <div class="flex items-center gap-5 text-sm">
        <span><?= esc($_SESSION['user']['email']) ?></span>
        <form method="post" action="auth.php"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button type="submit" class="hover:text-[#D4AF37]">Logout</button></form>
    </div>
</nav>
<main class="max-w-6xl mx-auto p-6">
    <?php if ($message): ?><div class="mb-6 p-3 rounded bg-emerald-100 text-emerald-800"><?= esc($message) ?></div><?php endif; ?>
    <h1 class="text-3xl font-bold mb-8">Store Management</h1>
    <div class="grid lg:grid-cols-2 gap-8">
        <section class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold mb-5">Add product</h2>
            <form method="post" class="space-y-3">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_product">
                <input name="name" placeholder="Product name" required class="w-full border p-3 rounded">
                <select name="category" class="w-full border p-3 rounded"><option value="cosmetics">Cosmetics</option><option value="fabric">Fabric</option></select>
                <input name="price" type="number" min="1" placeholder="Price (NGN)" required class="w-full border p-3 rounded">
                <input name="image" placeholder="Image path, e.g. image/cosmetics.jpg" required class="w-full border p-3 rounded">
                <button class="w-full bg-[#1A1AA1] text-white py-3 rounded font-bold" style="background:#1A1A1A">Add product</button>
            </form>
            <h3 class="font-bold mt-8 mb-3">Products (<?= count($store['products']) ?>)</h3>
            <div class="space-y-2 max-h-72 overflow-auto">
                <?php foreach ($store['products'] as $product): ?>
                <div class="flex items-center gap-3 border p-2 rounded">
                    <img src="<?= esc($product['image']) ?>" class="w-12 h-12 object-cover rounded">
                    <div class="flex-1"><b><?= esc($product['name']) ?></b><div class="text-sm">₦<?= number_format((float) $product['price']) ?></div></div>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete_product"><input type="hidden" name="id" value="<?= esc($product['id']) ?>"><button class="text-red-600"><i class="fa-solid fa-trash"></i></button></form>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold mb-5">Add educational video</h2>
            <form method="post" class="space-y-3">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_video">
                <input name="title" placeholder="Video title" required class="w-full border p-3 rounded">
                <input name="url" placeholder="YouTube or video URL" required class="w-full border p-3 rounded">
                <input name="poster" placeholder="Optional poster image path" class="w-full border p-3 rounded">
                <button class="w-full text-black py-3 rounded font-bold bg-[#D4AF37]">Add video</button>
            </form>
            <h3 class="font-bold mt-8 mb-3">Videos (<?= count($store['videos']) ?>)</h3>
            <div class="space-y-2 max-h-72 overflow-auto">
                <?php foreach ($store['videos'] as $video): ?>
                <div class="flex items-center gap-3 border p-3 rounded">
                    <i class="fa-solid fa-play text-[#D4AF37]"></i><div class="flex-1"><?= esc($video['title']) ?></div>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete_video"><input type="hidden" name="id" value="<?= esc($video['id']) ?>"><button class="text-red-600"><i class="fa-solid fa-trash"></i></button></form>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>
</body>
</html>
