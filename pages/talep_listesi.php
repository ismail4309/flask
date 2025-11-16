<?php
$page_title = "Destek Talepleri Listesi";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$pdo = get_pdo();

// Filtreleme ve arama parametreleri
$filters = [
    'status' => $_GET['status'] ?? '',
    'technician_id' => isset($_GET['technician_id']) ? (int)$_GET['technician_id'] : '',
    'customer_id' => isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : '',
    'search' => $_GET['search'] ?? '',
];

// Sayfalama
$records_per_page = 25;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Temel SQL sorgusu
$sql_base = "
    FROM tickets t
    JOIN customers c ON t.customer_id = c.id
    LEFT JOIN technicians tech ON t.technician_id = tech.id
";
$where_clauses = [];
$params = [];

// Filtreleri uygula
if (!empty($filters['status'])) {
    $where_clauses[] = "t.status = :status";
    $params[':status'] = $filters['status'];
}
if (!empty($filters['technician_id'])) {
    $where_clauses[] = "t.technician_id = :technician_id";
    $params[':technician_id'] = $filters['technician_id'];
}
if (!empty($filters['customer_id'])) {
    $where_clauses[] = "t.customer_id = :customer_id";
    $params[':customer_id'] = $filters['customer_id'];
}
if (!empty($filters['search'])) {
    $where_clauses[] = "(t.title LIKE :search OR t.description LIKE :search OR c.name LIKE :search)";
    $params[':search'] = "%{$filters['search']}%";
}

$sql_where = "";
if (!empty($where_clauses)) {
    $sql_where = " WHERE " . implode(" AND ", $where_clauses);
}

// Toplam kayıt sayısı
$sql_count = "SELECT COUNT(t.id)" . $sql_base . $sql_where;
$stmt_count = $pdo->prepare($sql_count);
$stmt_count->execute($params);
$total_records = $stmt_count->fetchColumn();
$total_pages = ceil($total_records / $records_per_page);

// Talep verileri
$sql_data = "
    SELECT t.id, t.title, t.status, t.priority, t.created_at, c.name as customer_name, tech.name as technician_name
    " . $sql_base . $sql_where . "
    ORDER BY t.created_at DESC
    LIMIT :limit OFFSET :offset
";
$stmt_data = $pdo->prepare($sql_data);
$stmt_data->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
$stmt_data->bindValue(':offset', $offset, PDO::PARAM_INT);
// Diğer parametreleri de bağla
foreach ($params as $key => &$val) {
    $stmt_data->bindParam($key, $val);
}
$stmt_data->execute();
$tickets = $stmt_data->fetchAll();

// Filtre dropdownları için verileri çek
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$technicians = $pdo->query("SELECT id, name FROM technicians WHERE is_active=1 ORDER BY name ASC")->fetchAll();
$statuses = ['Açık', 'Atandı', 'Beklemede', 'Çözüldü', 'Kapatıldı'];

?>

<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Filtreleme ve Arama Alanı -->
    <form method="GET" action="talep_listesi.php" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <input type="text" name="search" value="<?= htmlspecialchars($filters['search']) ?>" placeholder="Ara (Başlık, Müşteri...)" class="border rounded-lg px-3 py-2">
            <select name="customer_id" class="border rounded-lg px-3 py-2">
                <option value="">Tüm Müşteriler</option>
                <?php foreach($customers as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $filters['customer_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="technician_id" class="border rounded-lg px-3 py-2">
                <option value="">Tüm Teknisyenler</option>
                 <?php foreach($technicians as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= $filters['technician_id'] == $t['id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" class="border rounded-lg px-3 py-2">
                <option value="">Tüm Durumlar</option>
                <?php foreach($statuses as $s): ?>
                    <option value="<?= $s ?>" <?= $filters['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-blue-600 text-white rounded-lg px-4 py-2">Filtrele</button>
        </div>
    </form>

    <!-- Talep Tablosu -->
     <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200 text-gray-600">
                <tr>
                    <th class="py-3 px-6 text-left">Başlık</th>
                    <th class="py-3 px-6 text-left">Müşteri</th>
                    <th class="py-3 px-6 text-left">Atanan Teknisyen</th>
                    <th class="py-3 px-6 text-center">Durum</th>
                    <th class="py-3 px-6 text-center">Öncelik</th>
                    <th class="py-3 px-6 text-left">Oluşturulma</th>
                    <th class="py-3 px-6 text-center">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tickets as $ticket): ?>
                <tr class="border-b hover:bg-gray-100">
                    <td class="py-3 px-6"><?= htmlspecialchars($ticket['title']) ?></td>
                    <td class="py-3 px-6"><?= htmlspecialchars($ticket['customer_name']) ?></td>
                    <td class="py-3 px-6"><?= htmlspecialchars($ticket['technician_name'] ?? 'Atanmadı') ?></td>
                    <td class="py-3 px-6 text-center"><span class="py-1 px-2 rounded-full text-xs bg-gray-200"><?= htmlspecialchars($ticket['status']) ?></span></td>
                    <td class="py-3 px-6 text-center"><span class="py-1 px-2 rounded-full text-xs bg-yellow-200 text-yellow-800"><?= htmlspecialchars($ticket['priority']) ?></span></td>
                    <td class="py-3 px-6"><?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?></td>
                    <td class="py-3 px-6 text-center">
                        <a href="talep_duzenle.php?id=<?= $ticket['id'] ?>" class="text-blue-500 hover:underline">Görüntüle/Düzenle</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                 <?php if(empty($tickets)): ?>
                    <tr><td colspan="7" class="text-center py-4">Filtrelerinize uygun talep bulunamadı.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Sayfalama -->
    <!-- (Müşteri listesindeki sayfalama kodunun aynısı buraya eklenebilir) -->

</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
