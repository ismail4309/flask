<?php
$page_title = "Destek Talebi Düzenle";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$ticket_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($ticket_id === 0) die("Geçersiz talep ID'si.");

$pdo = get_pdo();

// Talep detaylarını çek
$sql_ticket = "
    SELECT t.*, c.name as customer_name
    FROM tickets t
    JOIN customers c ON t.customer_id = c.id
    WHERE t.id = ?";
$stmt_ticket = $pdo->prepare($sql_ticket);
$stmt_ticket->execute([$ticket_id]);
$ticket = $stmt_ticket->fetch();

if (!$ticket) die("Talep bulunamadı.");

// Form için gerekli veriler
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$products = $pdo->query("SELECT id, model, serial_number, customer_id FROM products WHERE customer_id = {$ticket['customer_id']}")->fetchAll();
$technicians = $pdo->query("SELECT id, name FROM technicians WHERE is_active = 1 ORDER BY name ASC")->fetchAll();
$statuses = ['Açık', 'Atandı', 'Beklemede', 'Çözüldü', 'Kapatıldı'];
$priorities = ['Düşük', 'Orta', 'Yüksek', 'Acil'];
?>

<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Talep #<?= $ticket['id'] ?> - <?= htmlspecialchars($ticket['title']) ?></h2>

    <form action="../handlers/ticket_update.php" method="POST">
        <?php csrf_input(); ?>
        <input type="hidden" name="id" value="<?= $ticket['id'] ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Müşteri (Değiştirilemez) -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Müşteri</label>
                <input type="text" readonly value="<?= htmlspecialchars($ticket['customer_name']) ?>" class="w-full bg-gray-100 px-4 py-2 border rounded-lg">
            </div>

            <!-- Ürün -->
            <div>
                <label for="product_id" class="block text-gray-700 font-semibold mb-2">İlgili Ürün</label>
                <select id="product_id" name="product_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Ürün Yok</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $ticket['product_id'] == $p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['model'] . ' (SN: ' . $p['serial_number'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Başlık -->
            <div class="md:col-span-2">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Başlık</label>
                <input type="text" id="title" name="title" required value="<?= htmlspecialchars($ticket['title']) ?>" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <!-- Açıklama -->
            <div class="md:col-span-2">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Açıklama</label>
                <textarea id="description" name="description" rows="6" required class="w-full px-4 py-2 border rounded-lg"><?= htmlspecialchars($ticket['description']) ?></textarea>
            </div>

            <!-- Atanan Teknisyen -->
            <div>
                <label for="technician_id" class="block text-gray-700 font-semibold mb-2">Atanan Teknisyen</label>
                <select id="technician_id" name="technician_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Atanmamış</option>
                    <?php foreach ($technicians as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $ticket['technician_id'] == $t['id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Durum -->
            <div>
                <label for="status" class="block text-gray-700 font-semibold mb-2">Durum</label>
                <select id="status" name="status" class="w-full px-4 py-2 border rounded-lg">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= $s ?>" <?= $ticket['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Öncelik -->
            <div>
                <label for="priority" class="block text-gray-700 font-semibold mb-2">Öncelik</label>
                <select id="priority" name="priority" class="w-full px-4 py-2 border rounded-lg">
                    <?php foreach ($priorities as $p): ?>
                        <option value="<?= $p ?>" <?= $ticket['priority'] == $p ? 'selected' : '' ?>><?= $p ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Randevu Tarihi -->
            <div>
                <label for="appointment_date" class="block text-gray-700 font-semibold mb-2">Randevu Tarihi</label>
                <input type="datetime-local" id="appointment_date" name="appointment_date"
                       value="<?= !empty($ticket['appointment_date']) ? date('Y-m-d\TH:i', strtotime($ticket['appointment_date'])) : '' ?>"
                       class="w-full px-4 py-2 border rounded-lg">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                Değişiklikleri Kaydet
            </button>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
