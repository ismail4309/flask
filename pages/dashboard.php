<?php
$page_title = "Dashboard";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

$pdo = get_pdo();

// 1. Metrikler
$metrics = [
    'customers' => $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn(),
    'active_tickets' => $pdo->query("SELECT COUNT(*) FROM tickets WHERE status NOT IN ('Çözüldü', 'Kapatıldı')")->fetchColumn(),
    'products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'technicians' => $pdo->query("SELECT COUNT(*) FROM technicians WHERE is_active = 1")->fetchColumn(),
];

// 2. Son Talepler (son 5)
$sql_recent_tickets = "
    SELECT t.id, t.title, c.name as customer_name, t.status
    FROM tickets t
    JOIN customers c ON t.customer_id = c.id
    ORDER BY t.created_at DESC
    LIMIT 5
";
$recent_tickets = $pdo->query($sql_recent_tickets)->fetchAll();

// 3. Yaklaşan Randevular (gelecekteki 5)
$sql_appointments = "
    SELECT t.id, t.title, c.name as customer_name, t.appointment_date
    FROM tickets t
    JOIN customers c ON t.customer_id = c.id
    WHERE t.appointment_date >= NOW() AND t.status NOT IN ('Çözüldü', 'Kapatıldı')
    ORDER BY t.appointment_date ASC
    LIMIT 5
";
$appointments = $pdo->query($sql_appointments)->fetchAll();

// 4. Talep Trend Grafiği Verisi (Son 30 gün)
$sql_trend = "
    SELECT DATE(created_at) as date, COUNT(*) as count
    FROM tickets
    WHERE created_at >= CURDATE() - INTERVAL 30 DAY
    GROUP BY DATE(created_at)
    ORDER BY date ASC
";
$trend_data = $pdo->query($sql_trend)->fetchAll(PDO::FETCH_KEY_PAIR);

// Grafiği doldurmak için son 30 günün tamamını hazırla
$chart_labels = [];
$chart_values = [];
for ($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('d M', strtotime($date));
    $chart_values[] = $trend_data[$date] ?? 0;
}

?>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Metrik Kartları -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-blue-500 text-white p-3 rounded-full mr-4">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div>
            <h3 class="text-gray-600 text-sm font-semibold">Toplam Müşteri</h3>
            <p class="text-2xl font-bold"><?= $metrics['customers'] ?></p>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-red-500 text-white p-3 rounded-full mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h3m0-5H5a2 2 0 00-2 2v3a2 2 0 002 2h3m0-5l2 2m-2-2l-2 2m5 5l2 2m-2-2l-2 2m-3-3l-2-2m2 2l2-2m0 0l2 2m-2-2l-2-2"></path></svg>
        </div>
        <div>
            <h3 class="text-gray-600 text-sm font-semibold">Aktif Destek Talebi</h3>
            <p class="text-2xl font-bold"><?= $metrics['active_tickets'] ?></p>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-green-500 text-white p-3 rounded-full mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
        </div>
        <div>
            <h3 class="text-gray-600 text-sm font-semibold">Toplam Ürün</h3>
            <p class="text-2xl font-bold"><?= $metrics['products'] ?></p>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
        <div class="bg-yellow-500 text-white p-3 rounded-full mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2"></path></svg>
        </div>
        <div>
            <h3 class="text-gray-600 text-sm font-semibold">Aktif Teknisyen</h3>
            <p class="text-2xl font-bold"><?= $metrics['technicians'] ?></p>
        </div>
    </div>
</div>

<!-- Grafik ve Listeler -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Talep Trend Grafiği -->
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
        <h3 class="font-semibold mb-4">Son 30 Günlük Talep Trendi</h3>
        <canvas id="ticketTrendChart"></canvas>
    </div>

    <!-- Listeler -->
    <div class="space-y-6">
        <!-- Son Talepler -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="font-semibold mb-4">Son Talepler</h3>
            <ul class="divide-y divide-gray-200">
                <?php foreach($recent_tickets as $ticket): ?>
                <li class="py-2">
                    <a href="talep_duzenle.php?id=<?= $ticket['id'] ?>" class="hover:text-blue-600">
                        <p class="font-semibold"><?= htmlspecialchars($ticket['title']) ?></p>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($ticket['customer_name']) ?></p>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <!-- Yaklaşan Randevular -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="font-semibold mb-4">Yaklaşan Randevular</h3>
             <ul class="divide-y divide-gray-200">
                <?php foreach($appointments as $app): ?>
                <li class="py-2">
                     <a href="talep_duzenle.php?id=<?= $app['id'] ?>" class="hover:text-blue-600">
                        <p class="font-semibold"><?= htmlspecialchars($app['title']) ?></p>
                        <p class="text-sm text-gray-500"><?= date('d.m.Y H:i', strtotime($app['appointment_date'])) ?></p>
                    </a>
                </li>
                <?php endforeach; ?>
                 <?php if(empty($appointments)): ?>
                    <p class="text-sm text-gray-500">Yaklaşan randevu bulunmamaktadır.</p>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('ticketTrendChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'Oluşturulan Talep Sayısı',
                data: <?= json_encode($chart_values) ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>


<?php
require_once __DIR__ . '/../includes/footer.php';
?>
