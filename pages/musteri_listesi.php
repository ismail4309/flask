<?php
$page_title = "Müşteri Listesi";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

// Veritabanı bağlantısı
$pdo = get_pdo();

// Sayfalama ayarları
$records_per_page_setting = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'records_per_page'")->fetchColumn();
$records_per_page = $records_per_page_setting ? (int)$records_per_page_setting : 25;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Arama terimi
$search_term = $_GET['search'] ?? '';

// Toplam kayıt sayısını ve müşterileri getiren sorguları hazırla
$sql_count = "SELECT COUNT(*) FROM customers WHERE name LIKE :search OR email LIKE :search OR phone LIKE :search OR tax_number LIKE :search";
$sql_data = "SELECT * FROM customers WHERE name LIKE :search OR email LIKE :search OR phone LIKE :search OR tax_number LIKE :search ORDER BY name ASC LIMIT :limit OFFSET :offset";

// Arama terimi için wildcard ekle
$search_param = "%{$search_term}%";

// Toplam kayıt sayısını al
$stmt_count = $pdo->prepare($sql_count);
$stmt_count->execute([':search' => $search_param]);
$total_records = $stmt_count->fetchColumn();
$total_pages = ceil($total_records / $records_per_page);

// Müşteri verilerini al
$stmt_data = $pdo->prepare($sql_data);
$stmt_data->bindValue(':search', $search_param, PDO::PARAM_STR);
$stmt_data->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
$stmt_data->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt_data->execute();
$customers = $stmt_data->fetchAll();

?>

<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex flex-col md:flex-row justify-between items-center mb-4">
        <!-- Arama Formu -->
        <form method="GET" action="musteri_listesi.php" class="w-full md:w-1/3 mb-4 md:mb-0">
            <div class="relative">
                <input type="text" name="search" value="<?= htmlspecialchars($search_term) ?>" placeholder="Müşteri Ara..."
                       class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </form>

        <!-- Aksiyon Butonları -->
        <div class="flex items-center space-x-2">
            <a href="musteri_ekle.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Yeni Müşteri Ekle
            </a>
            <a href="../handlers/customer_export_csv.php?search=<?= urlencode($search_term) ?>" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                CSV Olarak Aktar
            </a>
        </div>
    </div>

    <!-- Müşteri Tablosu -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200 text-gray-600">
                <tr>
                    <th class="py-3 px-6 text-left">İsim</th>
                    <th class="py-3 px-6 text-left">E-posta</th>
                    <th class="py-3 px-6 text-left">Telefon</th>
                    <th class="py-3 px-6 text-left">Vergi No</th>
                    <th class="py-3 px-6 text-center">İşlemler</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <?php if ($search_term): ?>
                                Arama kriterlerinize uygun müşteri bulunamadı.
                            <?php else: ?>
                                Henüz hiç müşteri eklenmemiş.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($customers as $customer): ?>
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left whitespace-nowrap"><?= htmlspecialchars($customer['name']) ?></td>
                        <td class="py-3 px-6 text-left"><?= htmlspecialchars($customer['email']) ?></td>
                        <td class="py-3 px-6 text-left"><?= htmlspecialchars($customer['phone']) ?></td>
                        <td class="py-3 px-6 text-left"><?= htmlspecialchars($customer['tax_number']) ?></td>
                        <td class="py-3 px-6 text-center">
                            <a href="musteri_detay.php?id=<?= $customer['id'] ?>" class="text-blue-500 hover:text-blue-700 mr-3" title="Detaylar">Detay</a>
                            <a href="musteri_duzenle.php?id=<?= $customer['id'] ?>" class="text-yellow-500 hover:text-yellow-700 mr-3" title="Düzenle">Düzenle</a>
                            <a href="#"
                               class="text-red-500 hover:text-red-700"
                               title="Sil"
                               data-confirm-message="Bu müşteriyi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz."
                               data-confirm-url="../handlers/customer_delete.php?id=<?= $customer['id'] ?>&csrf_token=<?= csrf_token() ?>">
                               Sil
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Sayfalama -->
    <?php if ($total_pages > 1): ?>
        <div class="mt-4 flex justify-center items-center">
            <nav class="flex items-center space-x-2">
                <!-- Önceki Sayfa -->
                <a href="?page=<?= max(1, $current_page - 1) ?>&search=<?= urlencode($search_term) ?>"
                   class="px-3 py-1 rounded-lg <?= $current_page <= 1 ? 'bg-gray-200 text-gray-500 cursor-not-allowed' : 'bg-white text-gray-700 hover:bg-gray-100' ?>">
                   &laquo;
                </a>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search_term) ?>"
                       class="px-3 py-1 rounded-lg <?= $i == $current_page ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <!-- Sonraki Sayfa -->
                <a href="?page=<?= min($total_pages, $current_page + 1) ?>&search=<?= urlencode($search_term) ?>"
                   class="px-3 py-1 rounded-lg <?= $current_page >= $total_pages ? 'bg-gray-200 text-gray-500 cursor-not-allowed' : 'bg-white text-gray-700 hover:bg-gray-100' ?>">
                   &raquo;
                </a>
            </nav>
        </div>
    <?php endif; ?>

</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
