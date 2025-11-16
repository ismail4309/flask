<?php
$page_title = "Sözleşme Düzenle";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$contract_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($contract_id === 0) die("Geçersiz ID.");

$pdo = get_pdo();

// Sözleşme, müşteri ve ürün verilerini çek
$stmt = $pdo->prepare("SELECT * FROM contracts WHERE id = ?");
$stmt->execute([$contract_id]);
$contract = $stmt->fetch();
if (!$contract) die("Sözleşme bulunamadı.");

$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$products = $pdo->query("SELECT p.id, p.model, c.name as customer_name FROM products p JOIN customers c ON p.customer_id = c.id ORDER BY c.name, p.model")->fetchAll();
?>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4">Sözleşme Düzenle</h2>
    <form action="../handlers/contract_update.php" method="POST">
        <?php csrf_input(); ?>
        <input type="hidden" name="id" value="<?= $contract['id'] ?>">
        <div class="space-y-4">
            <div>
                <label class="block font-semibold">Müşteri</label>
                <select name="customer_id" required class="w-full mt-1 border rounded-lg px-3 py-2">
                    <?php foreach($customers as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $contract['customer_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-semibold">İlgili Ürün</label>
                <select name="product_id" class="w-full mt-1 border rounded-lg px-3 py-2">
                    <option value="">Ürün Yok</option>
                     <?php foreach($products as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $p['id'] == $contract['product_id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['customer_name'] . ' - ' . $p['model']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-semibold">Başlık</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($contract['title']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold">Başlangıç Tarihi</label>
                <input type="date" name="start_date" required value="<?= $contract['start_date'] ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold">Bitiş Tarihi</label>
                <input type="date" name="end_date" required value="<?= $contract['end_date'] ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold">Durum</label>
                <select name="status" class="w-full mt-1 border rounded-lg px-3 py-2">
                    <option value="Aktif" <?= $contract['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Süresi Doldu" <?= $contract['status'] == 'Süresi Doldu' ? 'selected' : '' ?>>Süresi Doldu</option>
                    <option value="İptal Edildi" <?= $contract['status'] == 'İptal Edildi' ? 'selected' : '' ?>>İptal Edildi</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold">Notlar</label>
                <textarea name="notes" rows="3" class="w-full mt-1 border rounded-lg px-3 py-2"><?= htmlspecialchars($contract['notes']) ?></textarea>
            </div>
            <div class="flex justify-end space-x-4">
                <a href="sozlesme_garanti.php" class="bg-gray-200 py-2 px-4 rounded-lg">İptal</a>
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg">Kaydet</button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
