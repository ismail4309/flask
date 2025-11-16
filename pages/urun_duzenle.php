<?php
$page_title = "Ürün Düzenle";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id === 0) {
    die("Geçersiz ürün ID'si.");
}

$pdo = get_pdo();

// Ürün bilgilerini ve müşterileri çek
$stmt_product = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt_product->execute([$product_id]);
$product = $stmt_product->fetch();

if (!$product) {
    die("Ürün bulunamadı.");
}

$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
?>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Ürün Bilgilerini Düzenle</h2>

    <form action="../handlers/product_update.php" method="POST">
        <?php csrf_input(); ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">

        <div class="mb-4">
            <label for="customer_id" class="block text-gray-700 font-semibold mb-2">Müşteri <span class="text-red-500">*</span></label>
            <select id="customer_id" name="customer_id" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Müşteri Seçin</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?= $customer['id'] ?>" <?= ($customer['id'] == $product['customer_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($customer['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label for="model" class="block text-gray-700 font-semibold mb-2">Model <span class="text-red-500">*</span></label>
            <input type="text" id="model" name="model" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="<?= htmlspecialchars($product['model']) ?>">
        </div>

        <div class="mb-4">
            <label for="serial_number" class="block text-gray-700 font-semibold mb-2">Seri Numarası <span class="text-red-500">*</span></label>
            <input type="text" id="serial_number" name="serial_number" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="<?= htmlspecialchars($product['serial_number']) ?>">
        </div>

        <div class="mb-4">
            <label for="install_date" class="block text-gray-700 font-semibold mb-2">Kurulum Tarihi</label>
            <input type="date" id="install_date" name="install_date"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="<?= htmlspecialchars($product['install_date']) ?>">
        </div>

        <div class="mb-4">
            <label for="warranty_end_date" class="block text-gray-700 font-semibold mb-2">Garanti Bitiş Tarihi</label>
            <input type="date" id="warranty_end_date" name="warranty_end_date"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="<?= htmlspecialchars($product['warranty_end_date']) ?>">
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="urun_yonetimi.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">
                İptal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                Değişiklikleri Kaydet
            </button>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
