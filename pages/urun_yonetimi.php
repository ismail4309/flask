<?php
$page_title = "Ürün Yönetimi";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$pdo = get_pdo();

// POST isteğini işle (Yeni ürün ekleme)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    require_csrf_token();

    // Form verilerini al
    $customer_id = (int)$_POST['customer_id'];
    $model = trim($_POST['model']);
    $serial_number = trim($_POST['serial_number']);
    $install_date = !empty($_POST['install_date']) ? $_POST['install_date'] : null;
    $warranty_end_date = !empty($_POST['warranty_end_date']) ? $_POST['warranty_end_date'] : null;

    // Doğrulama
    if ($customer_id > 0 && !empty($model) && !empty($serial_number)) {
        try {
            $sql = "INSERT INTO products (customer_id, model, serial_number, install_date, warranty_end_date)
                    VALUES (:customer_id, :model, :serial_number, :install_date, :warranty_end_date)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':customer_id' => $customer_id,
                ':model' => $model,
                ':serial_number' => $serial_number,
                ':install_date' => $install_date,
                ':warranty_end_date' => $warranty_end_date,
            ]);
            $_SESSION['success_message'] = "Ürün başarıyla eklendi.";
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $_SESSION['error_message'] = "Bu seri numarası zaten kayıtlı.";
            } else {
                $_SESSION['error_message'] = "Ürün eklenirken bir hata oluştu: " . $e->getMessage();
            }
        }
    } else {
        $_SESSION['error_message'] = "Lütfen tüm zorunlu alanları (Müşteri, Model, Seri No) doldurun.";
    }
    header("Location: urun_yonetimi.php");
    exit();
}

// Müşterileri ve Ürünleri listele
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();

$sql_products = "
    SELECT p.*, c.name as customer_name
    FROM products p
    JOIN customers c ON p.customer_id = c.id
    ORDER BY p.created_at DESC
    LIMIT 25"; // Sayfayı yavaşlatmamak için limit
$products = $pdo->query($sql_products)->fetchAll();

?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Sol Taraf: Yeni Ürün Ekle -->
    <div class="md:col-span-1">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Yeni Ürün Ekle</h2>
            <form action="urun_yonetimi.php" method="POST">
                <?php csrf_input(); ?>

                <div class="mb-4">
                    <label for="customer_id" class="block text-gray-700 font-semibold mb-2">Müşteri <span class="text-red-500">*</span></label>
                    <select id="customer_id" name="customer_id" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Müşteri Seçin</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="model" class="block text-gray-700 font-semibold mb-2">Model <span class="text-red-500">*</span></label>
                    <input type="text" id="model" name="model" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label for="serial_number" class="block text-gray-700 font-semibold mb-2">Seri Numarası <span class="text-red-500">*</span></label>
                    <input type="text" id="serial_number" name="serial_number" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label for="install_date" class="block text-gray-700 font-semibold mb-2">Kurulum Tarihi</label>
                    <input type="date" id="install_date" name="install_date" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label for="warranty_end_date" class="block text-gray-700 font-semibold mb-2">Garanti Bitiş Tarihi</label>
                    <input type="date" id="warranty_end_date" name="warranty_end_date" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit" name="add_product" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg w-full">
                    Ürünü Ekle
                </button>
            </form>
        </div>
    </div>

    <!-- Sağ Taraf: Son Eklenen Ürünler -->
    <div class="md:col-span-2">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Son Eklenen Ürünler</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-200 text-gray-600">
                        <tr>
                            <th class="py-3 px-6 text-left">Müşteri</th>
                            <th class="py-3 px-6 text-left">Model</th>
                            <th class="py-3 px-6 text-left">Seri No</th>
                            <th class="py-3 px-6 text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <?php foreach ($products as $product): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left"><?= htmlspecialchars($product['customer_name']) ?></td>
                                <td class="py-3 px-6 text-left"><?= htmlspecialchars($product['model']) ?></td>
                                <td class="py-3 px-6 text-left"><?= htmlspecialchars($product['serial_number']) ?></td>
                                <td class="py-3 px-6 text-center">
                                    <a href="urun_duzenle.php?id=<?= $product['id'] ?>" class="text-yellow-500 hover:text-yellow-700 mr-3">Düzenle</a>
                                    <a href="#"
                                       class="text-red-500 hover:text-red-700"
                                       data-confirm-message="Bu ürünü silmek istediğinizden emin misiniz?"
                                       data-confirm-url="../handlers/product_delete.php?id=<?= $product['id'] ?>&csrf_token=<?= csrf_token() ?>">
                                       Sil
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
             <div class="mt-4">
                 <a href="musteri_urun_listesi.php" class="text-blue-600 hover:underline">Tüm Ürünleri Gör...</a>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
