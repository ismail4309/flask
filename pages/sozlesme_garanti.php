<?php
$page_title = "Sözleşme & Garanti Yönetimi";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$pdo = get_pdo();

// POST isteği: Yeni sözleşme ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_contract'])) {
    require_csrf_token();
    $customer_id = (int)$_POST['customer_id'];
    $product_id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
    $title = trim($_POST['title']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];
    $notes = trim($_POST['notes']);

    if ($customer_id && !empty($title) && !empty($start_date) && !empty($end_date)) {
        try {
            $sql = "INSERT INTO contracts (customer_id, product_id, title, start_date, end_date, status, notes)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$customer_id, $product_id, $title, $start_date, $end_date, $status, $notes]);
            $_SESSION['success_message'] = "Sözleşme başarıyla eklendi.";
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Hata: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Müşteri, Başlık ve Tarihler zorunludur.";
    }
    header("Location: sozlesme_garanti.php");
    exit();
}


// Form için müşterileri ve ürünleri çek
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$products = $pdo->query("SELECT p.id, p.model, p.serial_number, c.name as customer_name FROM products p JOIN customers c ON p.customer_id = c.id ORDER BY c.name, p.model")->fetchAll();

// Sözleşmeleri listele
$sql_contracts = "
    SELECT co.*, c.name as customer_name, p.model as product_model, p.serial_number as product_sn
    FROM contracts co
    JOIN customers c ON co.customer_id = c.id
    LEFT JOIN products p ON co.product_id = p.id
    ORDER BY co.end_date ASC
";
$contracts = $pdo->query($sql_contracts)->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Yeni Sözleşme Ekle -->
    <div class="md:col-span-1">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Yeni Sözleşme Ekle</h2>
            <form method="POST">
                <?php csrf_input(); ?>
                <div class="space-y-4">
                    <div>
                        <label for="customer_id" class="block font-semibold">Müşteri <span class="text-red-500">*</span></label>
                        <select name="customer_id" required class="w-full mt-1 border rounded-lg px-3 py-2">
                            <option value="">Seçin...</option>
                            <?php foreach($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                     <div>
                        <label for="product_id" class="block font-semibold">İlgili Ürün (Opsiyonel)</label>
                        <select name="product_id" class="w-full mt-1 border rounded-lg px-3 py-2">
                            <option value="">Seçin...</option>
                             <?php foreach($products as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['customer_name'] . ' - ' . $p['model']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="title" class="block font-semibold">Başlık <span class="text-red-500">*</span></label>
                        <input type="text" name="title" required class="w-full mt-1 border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label for="start_date" class="block font-semibold">Başlangıç Tarihi <span class="text-red-500">*</span></label>
                        <input type="date" name="start_date" required class="w-full mt-1 border rounded-lg px-3 py-2">
                    </div>
                     <div>
                        <label for="end_date" class="block font-semibold">Bitiş Tarihi <span class="text-red-500">*</span></label>
                        <input type="date" name="end_date" required class="w-full mt-1 border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label for="status" class="block font-semibold">Durum</label>
                        <select name="status" class="w-full mt-1 border rounded-lg px-3 py-2">
                            <option value="Aktif">Aktif</option>
                            <option value="Süresi Doldu">Süresi Doldu</option>
                            <option value="İptal Edildi">İptal Edildi</option>
                        </select>
                    </div>
                    <div>
                        <label for="notes" class="block font-semibold">Notlar</label>
                        <textarea name="notes" rows="3" class="w-full mt-1 border rounded-lg px-3 py-2"></textarea>
                    </div>
                    <button type="submit" name="add_contract" class="bg-blue-600 text-white w-full py-2 rounded-lg">Sözleşme Ekle</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sözleşme Listesi -->
    <div class="md:col-span-2">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Sözleşme Listesi</h2>
            <div class="overflow-x-auto">
                 <table class="min-w-full bg-white">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 text-left">Müşteri / Başlık</th>
                            <th class="py-2 px-4 text-left">Bitiş Tarihi</th>
                            <th class="py-2 px-4 text-left">Durum</th>
                            <th class="py-2 px-4 text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($contracts as $contract): ?>
                        <tr class="border-t">
                            <td class="py-2 px-4">
                                <p class="font-bold"><?= htmlspecialchars($contract['customer_name']) ?></p>
                                <p class="text-sm text-gray-600"><?= htmlspecialchars($contract['title']) ?></p>
                            </td>
                            <td class="py-2 px-4"><?= date('d.m.Y', strtotime($contract['end_date'])) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($contract['status']) ?></td>
                            <td class="py-2 px-4 text-center">
                                <a href="sozlesme_garanti_duzenle.php?id=<?= $contract['id'] ?>" class="text-yellow-600 hover:underline">Düzenle</a>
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
