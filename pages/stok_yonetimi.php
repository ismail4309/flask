<?php
$page_title = "Stok Yönetimi";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$pdo = get_pdo();

// POST isteği: Yeni stok kalemi ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    require_csrf_token();
    $name = trim($_POST['name']);
    $part_number = trim($_POST['part_number']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $initial_stock = (int)$_POST['initial_stock'];

    if (!empty($name) && !empty($part_number)) {
        $pdo->beginTransaction();
        try {
            // 1. Katalog kalemini ekle
            $sql_item = "INSERT INTO catalog_items (name, description, part_number, price) VALUES (?, ?, ?, ?)";
            $stmt_item = $pdo->prepare($sql_item);
            $stmt_item->execute([$name, $description, $part_number, $price]);
            $item_id = $pdo->lastInsertId();

            // 2. Stok seviyesini oluştur
            $sql_stock = "INSERT INTO stock_levels (catalog_item_id, quantity) VALUES (?, ?)";
            $stmt_stock = $pdo->prepare($sql_stock);
            $stmt_stock->execute([$item_id, $initial_stock]);

            // 3. İlk stok hareketini kaydet (eğer miktar > 0 ise)
            if ($initial_stock > 0) {
                $sql_move = "INSERT INTO stock_movements (catalog_item_id, type, quantity, notes) VALUES (?, 'Giriş', ?, 'İlk stok kaydı')";
                $stmt_move = $pdo->prepare($sql_move);
                $stmt_move->execute([$item_id, $initial_stock]);
            }

            $pdo->commit();
            $_SESSION['success_message'] = "Stok kalemi başarıyla oluşturuldu.";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['error_message'] = "Hata: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "İsim ve Parça Numarası zorunludur.";
    }
    header("Location: stok_yonetimi.php");
    exit();
}


// Stok kalemlerini ve seviyelerini listele
$sql = "
    SELECT ci.id, ci.name, ci.part_number, ci.price, sl.quantity
    FROM catalog_items ci
    LEFT JOIN stock_levels sl ON ci.id = sl.catalog_item_id
    ORDER BY ci.name ASC
";
$items = $pdo->query($sql)->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Yeni Stok Kalemi Ekle -->
    <div class="md:col-span-1">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Yeni Stok Kalemi</h2>
            <form method="POST">
                <?php csrf_input(); ?>
                <div class="mb-4">
                    <label for="name" class="block font-semibold">İsim <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required class="w-full mt-1 border rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label for="part_number" class="block font-semibold">Parça Numarası <span class="text-red-500">*</span></label>
                    <input type="text" name="part_number" id="part_number" required class="w-full mt-1 border rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label for="description" class="block font-semibold">Açıklama</label>
                    <textarea name="description" id="description" rows="3" class="w-full mt-1 border rounded-lg px-3 py-2"></textarea>
                </div>
                 <div class="mb-4">
                    <label for="price" class="block font-semibold">Fiyat (₺)</label>
                    <input type="number" step="0.01" name="price" id="price" class="w-full mt-1 border rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label for="initial_stock" class="block font-semibold">Başlangıç Stoğu</label>
                    <input type="number" name="initial_stock" id="initial_stock" value="0" class="w-full mt-1 border rounded-lg px-3 py-2">
                </div>
                <button type="submit" name="add_item" class="bg-blue-600 text-white w-full py-2 rounded-lg">Kalemi Oluştur</button>
            </form>
        </div>
    </div>

    <!-- Stok Listesi -->
    <div class="md:col-span-2">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Stok Durumu</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 text-left">İsim</th>
                            <th class="py-2 px-4 text-left">Parça No</th>
                            <th class="py-2 px-4 text-right">Miktar</th>
                            <th class="py-2 px-4 text-right">Fiyat</th>
                            <th class="py-2 px-4 text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr class="border-t">
                            <td class="py-2 px-4"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($item['part_number']) ?></td>
                            <td class="py-2 px-4 text-right font-bold"><?= $item['quantity'] ?? 0 ?></td>
                            <td class="py-2 px-4 text-right"><?= number_format($item['price'], 2) ?> ₺</td>
                            <td class="py-2 px-4 text-center">
                                <a href="stok_hareket_ekle.php?item_id=<?= $item['id'] ?>" class="text-green-600 hover:underline text-sm">Hareket Ekle</a>
                                <!-- <a href="stok_hareketleri.php?item_id=<?= $item['id'] ?>" class="text-blue-600 hover:underline text-sm ml-2">Geçmiş</a> -->
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
