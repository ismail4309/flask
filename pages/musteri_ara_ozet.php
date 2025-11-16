<?php
$page_title = "Müşteri Ara ve Özet";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

// Veritabanı bağlantısı
$pdo = get_pdo();

// Arama terimini ve sonuçları tutacak değişkenler
$search_term = $_GET['search'] ?? '';
$results = [];

if (!empty($search_term)) {
    $sql = "SELECT id, name, email, phone, tax_number
            FROM customers
            WHERE name LIKE :search
               OR email LIKE :search
               OR phone LIKE :search
               OR tax_number LIKE :search
            ORDER BY name ASC
            LIMIT 20"; // Çok fazla sonuç dönmesini engellemek için limit

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':search' => "%{$search_term}%"]);
    $results = $stmt->fetchAll();
}
?>

<div class="max-w-4xl mx-auto">
    <!-- Arama Kutusu -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Müşteri Bul</h2>
        <form method="GET" action="musteri_ara_ozet.php">
            <div class="flex">
                <input type="text" name="search" value="<?= htmlspecialchars($search_term) ?>"
                       placeholder="Müşteri adı, e-posta, telefon veya vergi no girin..."
                       class="w-full px-4 py-2 border rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-r-lg">
                    Ara
                </button>
            </div>
        </form>
    </div>

    <!-- Arama Sonuçları -->
    <?php if (!empty($search_term)): ?>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Arama Sonuçları</h3>

            <?php if (empty($results)): ?>
                <p class="text-gray-600">"<?= htmlspecialchars($search_term) ?>" için sonuç bulunamadı.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($results as $customer): ?>
                        <div class="border p-4 rounded-lg hover:bg-gray-50 transition">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h4 class="font-bold text-lg text-blue-700"><?= htmlspecialchars($customer['name']) ?></h4>
                                    <div class="text-sm text-gray-600 mt-1">
                                        <span><strong>Email:</strong> <?= htmlspecialchars($customer['email'] ?: 'N/A') ?></span> |
                                        <span><strong>Telefon:</strong> <?= htmlspecialchars($customer['phone'] ?: 'N/A') ?></span> |
                                        <span><strong>Vergi No:</strong> <?= htmlspecialchars($customer['tax_number'] ?: 'N/A') ?></span>
                                    </div>
                                </div>
                                <a href="musteri_detay.php?id=<?= $customer['id'] ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg">
                                    Detayları Gör
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>


<?php
require_once __DIR__ . '/../includes/footer.php';
?>
