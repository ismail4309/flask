<?php
$page_title = "Müşteri Detayı";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

// Müşteri ID'sini al
$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($customer_id === 0) {
    die("Geçersiz müşteri ID'si.");
}

// Veritabanı bağlantısı
$pdo = get_pdo();

// Müşteri temel bilgilerini çek
$stmt_customer = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt_customer->execute([$customer_id]);
$customer = $stmt_customer->fetch();

if (!$customer) {
    die("Müşteri bulunamadı.");
}

// Müşteriye ait ürünleri çek (son 5)
$stmt_products = $pdo->prepare("SELECT * FROM products WHERE customer_id = ? ORDER BY install_date DESC LIMIT 5");
$stmt_products->execute([$customer_id]);
$products = $stmt_products->fetchAll();

// Müşteriye ait son destek taleplerini çek (son 5)
$stmt_tickets = $pdo->prepare("SELECT * FROM tickets WHERE customer_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt_tickets->execute([$customer_id]);
$tickets = $stmt_tickets->fetchAll();

?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Sol Taraf: Müşteri Bilgileri -->
    <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center mb-4">
            <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mr-4">
                <?= htmlspecialchars(mb_substr($customer['name'], 0, 1)) ?>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($customer['name']) ?></h2>
            </div>
        </div>

        <div class="space-y-3 text-gray-700">
            <p><strong>E-posta:</strong> <?= htmlspecialchars($customer['email'] ?: 'N/A') ?></p>
            <p><strong>Telefon:</strong> <?= htmlspecialchars($customer['phone'] ?: 'N/A') ?></p>
            <p><strong>Vergi No:</strong> <?= htmlspecialchars($customer['tax_number'] ?: 'N/A') ?></p>
            <p><strong>Adres:</strong> <?= nl2br(htmlspecialchars($customer['address'] ?: 'N/A')) ?></p>
        </div>

        <div class="mt-6 border-t pt-4 flex space-x-2">
            <a href="musteri_duzenle.php?id=<?= $customer['id'] ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg text-sm">
                Düzenle
            </a>
            <a href="#"
                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg text-sm"
                data-confirm-message="Bu müşteriyi silmek istediğinizden emin misiniz?"
                data-confirm-url="../handlers/customer_delete.php?id=<?= $customer['id'] ?>&csrf_token=<?= csrf_token() ?>">
                Sil
            </a>
        </div>
    </div>

    <!-- Sağ Taraf: Ürünler ve Talepler -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Müşteriye Ait Ürünler -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Müşteriye Ait Ürünler</h3>
            <?php if (empty($products)): ?>
                <p class="text-gray-600">Bu müşteriye ait kayıtlı ürün bulunmamaktadır.</p>
            <?php else: ?>
                <ul class="divide-y divide-gray-200">
                    <?php foreach ($products as $product): ?>
                        <li class="py-2 flex justify-between items-center">
                            <div>
                                <p class="font-semibold"><?= htmlspecialchars($product['model']) ?></p>
                                <p class="text-sm text-gray-500">Seri No: <?= htmlspecialchars($product['serial_number']) ?></p>
                            </div>
                            <a href="urun_bakim_listesi.php?product_id=<?= $product['id'] ?>" class="text-blue-500 hover:underline text-sm">Bakım Geçmişi</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="mt-4">
                 <a href="musteri_urun_listesi.php?customer_id=<?= $customer_id ?>" class="text-blue-600 hover:underline">Tüm Ürünleri Gör...</a>
            </div>
        </div>

        <!-- Son Destek Talepleri -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Son Destek Talepleri</h3>
            <?php if (empty($tickets)): ?>
                <p class="text-gray-600">Bu müşteriye ait destek talebi bulunmamaktadır.</p>
            <?php else: ?>
                <ul class="divide-y divide-gray-200">
                    <?php foreach ($tickets as $ticket): ?>
                        <li class="py-2 flex justify-between items-center">
                            <div>
                                <p class="font-semibold"><?= htmlspecialchars($ticket['title']) ?></p>
                                <p class="text-sm text-gray-500">
                                    Durum: <?= htmlspecialchars($ticket['status']) ?> |
                                    Tarih: <?= date('d.m.Y', strtotime($ticket['created_at'])) ?>
                                </p>
                            </div>
                            <a href="talep_duzenle.php?id=<?= $ticket['id'] ?>" class="text-blue-500 hover:underline text-sm">Talebi Görüntüle</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="mt-4">
                 <a href="talep_listesi.php?customer_id=<?= $customer_id ?>" class="text-blue-600 hover:underline">Tüm Talepleri Gör...</a>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
