<?php
$page_title = "Stok Hareketi Ekle";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;
if ($item_id === 0) die("Geçersiz stok kalemi ID'si.");

$pdo = get_pdo();

// Stok kalemi bilgisini ve müşterileri çek
$stmt_item = $pdo->prepare("SELECT ci.*, sl.quantity FROM catalog_items ci JOIN stock_levels sl ON ci.id = sl.catalog_item_id WHERE ci.id = ?");
$stmt_item->execute([$item_id]);
$item = $stmt_item->fetch();

if (!$item) die("Stok kalemi bulunamadı.");

$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$movement_types = ['Giriş', 'Satış/Çıkış', 'İade', 'Düzeltme'];
?>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Stok Hareketi: <?= htmlspecialchars($item['name']) ?></h2>
    <p class="text-gray-600 mb-6">Mevcut Stok: <span class="font-bold text-blue-600"><?= $item['quantity'] ?></span></p>

    <form action="../handlers/stock_movement_create.php" method="POST">
        <?php csrf_input(); ?>
        <input type="hidden" name="item_id" value="<?= $item['id'] ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Hareket Türü -->
            <div>
                <label for="type" class="block text-gray-700 font-semibold mb-2">Hareket Türü <span class="text-red-500">*</span></label>
                <select id="type" name="type" required class="w-full px-4 py-2 border rounded-lg">
                    <?php foreach ($movement_types as $type): ?>
                        <option value="<?= $type ?>"><?= $type ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Miktar -->
            <div>
                <label for="quantity" class="block text-gray-700 font-semibold mb-2">Miktar <span class="text-red-500">*</span></label>
                <input type="number" id="quantity" name="quantity" required min="1"
                       class="w-full px-4 py-2 border rounded-lg">
            </div>

            <!-- Müşteri (Satış/İade için) -->
            <div class="md:col-span-2">
                <label for="customer_id" class="block text-gray-700 font-semibold mb-2">İlişkili Müşteri (Opsiyonel)</label>
                <select id="customer_id" name="customer_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Müşteri Seçilmedi</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Notlar -->
            <div class="md:col-span-2">
                <label for="notes" class="block text-gray-700 font-semibold mb-2">Notlar</label>
                <textarea id="notes" name="notes" rows="4" class="w-full px-4 py-2 border rounded-lg" placeholder="Örn: Mal alım faturası No: 123"></textarea>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
                Hareketi Kaydet
            </button>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
