<?php
$page_title = "Raporlar";
require_once __DIR__ . '/../includes/drawer.php';
require_login();
if (!has_role('Admin')) die("Yetkisiz erişim.");

$pdo = get_pdo();

// 1. Teknisyen Performansı (son 90 gün içinde çözülen talep sayısı)
$sql_tech_perf = "
    SELECT t.name, COUNT(ti.id) as resolved_tickets
    FROM technicians t
    LEFT JOIN tickets ti ON t.id = ti.technician_id
    WHERE ti.status = 'Çözüldü' AND ti.updated_at >= CURDATE() - INTERVAL 90 DAY
    GROUP BY t.id, t.name
    ORDER BY resolved_tickets DESC
";
$tech_performance = $pdo->query($sql_tech_perf)->fetchAll();

// 2. Yakında Bitecek Sözleşmeler (sonraki 60 gün içinde)
$sql_contracts = "
    SELECT c.id, co.title, c.name as customer_name, co.end_date
    FROM contracts co
    JOIN customers c ON co.customer_id = c.id
    WHERE co.end_date BETWEEN CURDATE() AND CURDATE() + INTERVAL 60 DAY
      AND co.status = 'Aktif'
    ORDER BY co.end_date ASC
";
$expiring_contracts = $pdo->query($sql_contracts)->fetchAll();

// 3. Stok Özeti (kritik seviyedeki ürünler, örneğin < 5 adet)
$critical_stock_level = 5;
$sql_stock = "
    SELECT ci.name, ci.part_number, sl.quantity
    FROM stock_levels sl
    JOIN catalog_items ci ON sl.catalog_item_id = ci.id
    WHERE sl.quantity < ?
    ORDER BY sl.quantity ASC
";
$stmt_stock = $pdo->prepare($sql_stock);
$stmt_stock->execute([$critical_stock_level]);
$critical_stock_items = $stmt_stock->fetchAll();
?>

<div class="space-y-8">
    <!-- Teknisyen Performansı -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Teknisyen Performansı (Son 90 Gün)</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 text-left">Teknisyen</th>
                        <th class="py-2 px-4 text-center">Çözülen Talep Sayısı</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tech_performance as $tech): ?>
                    <tr class="border-t">
                        <td class="py-2 px-4"><?= htmlspecialchars($tech['name']) ?></td>
                        <td class="py-2 px-4 text-center font-semibold"><?= $tech['resolved_tickets'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Yakında Bitecek Sözleşmeler -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Yakında Bitecek Sözleşmeler (Gelecek 60 Gün)</h2>
        <div class="overflow-x-auto">
             <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 text-left">Müşteri</th>
                        <th class="py-2 px-4 text-left">Sözleşme</th>
                        <th class="py-2 px-4 text-center">Bitiş Tarihi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($expiring_contracts as $contract): ?>
                    <tr class="border-t">
                        <td class="py-2 px-4"><?= htmlspecialchars($contract['customer_name']) ?></td>
                        <td class="py-2 px-4"><?= htmlspecialchars($contract['title']) ?></td>
                        <td class="py-2 px-4 text-center text-red-600 font-semibold"><?= date('d.m.Y', strtotime($contract['end_date'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kritik Stok Seviyesi -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Kritik Stok Seviyesindeki Ürünler (&lt; <?= $critical_stock_level ?> Adet)</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 text-left">Ürün Adı</th>
                        <th class="py-2 px-4 text-left">Parça Numarası</th>
                        <th class="py-2 px-4 text-center">Kalan Miktar</th>
                    </tr>
                </thead>
                <tbody>
                     <?php foreach ($critical_stock_items as $item): ?>
                    <tr class="border-t">
                        <td class="py-2 px-4"><?= htmlspecialchars($item['name']) ?></td>
                        <td class="py-2 px-4"><?= htmlspecialchars($item['part_number']) ?></td>
                        <td class="py-2 px-4 text-center text-red-600 font-bold"><?= $item['quantity'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
