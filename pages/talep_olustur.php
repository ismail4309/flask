<?php
$page_title = "Yeni Destek Talebi Oluştur";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$pdo = get_pdo();

// Formda kullanılacak verileri çek: Müşteriler, Ürünler, Teknisyenler
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$products = $pdo->query("SELECT id, model, serial_number, customer_id FROM products ORDER BY model ASC")->fetchAll();
$technicians = $pdo->query("SELECT id, name FROM technicians WHERE is_active = 1 ORDER BY name ASC")->fetchAll();

// Müşteriye göre ürünleri gruplamak için bir JavaScript nesnesi oluştur
$products_by_customer = [];
foreach ($products as $product) {
    $products_by_customer[$product['customer_id']][] = [
        'id' => $product['id'],
        'display' => $product['model'] . ' (SN: ' . $product['serial_number'] . ')'
    ];
}
?>

<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Destek Talebi Bilgileri</h2>

    <form action="../handlers/ticket_create.php" method="POST">
        <?php csrf_input(); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Müşteri Seçimi -->
            <div>
                <label for="customer_id" class="block text-gray-700 font-semibold mb-2">Müşteri <span class="text-red-500">*</span></label>
                <select id="customer_id" name="customer_id" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Müşteri Seçin</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Ürün Seçimi (Müşteriye göre dinamik) -->
            <div>
                <label for="product_id" class="block text-gray-700 font-semibold mb-2">İlgili Ürün (Opsiyonel)</label>
                <select id="product_id" name="product_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" disabled>
                    <option value="">Önce Müşteri Seçin</option>
                </select>
            </div>

            <!-- Talep Başlığı -->
            <div class="md:col-span-2">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Talep Başlığı <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Örn: Cihaz çalışmıyor">
            </div>

            <!-- Talep Açıklaması -->
            <div class="md:col-span-2">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Açıklama <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="6" required
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Sorunu detaylı olarak açıklayın..."></textarea>
            </div>

            <!-- Öncelik -->
            <div>
                <label for="priority" class="block text-gray-700 font-semibold mb-2">Öncelik</label>
                <select id="priority" name="priority" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Düşük">Düşük</option>
                    <option value="Orta" selected>Orta</option>
                    <option value="Yüksek">Yüksek</option>
                    <option value="Acil">Acil</option>
                </select>
            </div>

            <!-- Atanacak Teknisyen -->
            <div>
                <label for="technician_id" class="block text-gray-700 font-semibold mb-2">Teknisyen Ata (Opsiyonel)</label>
                <select id="technician_id" name="technician_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Teknisyen Seçilmedi</option>
                     <?php foreach ($technicians as $technician): ?>
                        <option value="<?= $technician['id'] ?>"><?= htmlspecialchars($technician['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Randevu Tarihi -->
            <div class="md:col-span-2">
                 <label for="appointment_date" class="block text-gray-700 font-semibold mb-2">Randevu Tarihi (Opsiyonel)</label>
                 <input type="datetime-local" id="appointment_date" name="appointment_date" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="talep_listesi.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">
                İptal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                Talep Oluştur
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const customerSelect = document.getElementById('customer_id');
    const productSelect = document.getElementById('product_id');
    const productsByCustomer = <?= json_encode($products_by_customer) ?>;

    customerSelect.addEventListener('change', function() {
        const selectedCustomerId = this.value;

        // Ürün listesini temizle
        productSelect.innerHTML = '<option value="">Ürün Seçin (Opsiyonel)</option>';

        if (selectedCustomerId && productsByCustomer[selectedCustomerId]) {
            productSelect.disabled = false;
            productsByCustomer[selectedCustomerId].forEach(function(product) {
                const option = document.createElement('option');
                option.value = product.id;
                option.textContent = product.display;
                productSelect.appendChild(option);
            });
        } else {
            productSelect.disabled = true;
            productSelect.innerHTML = '<option value="">Bu müşteriye ait ürün yok</option>';
        }
    });
});
</script>


<?php
require_once __DIR__ . '/../includes/footer.php';
?>
