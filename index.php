<?php
session_start(); // Start session
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('backend/db.php');

// Dil seçimi kontrolü
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'tr';
}

// IP adresini al
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

$user_ip = getUserIP();
$change_date = date('Y-m-d H:i:s');

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

$lang = [
    'tr' => [
        'title' => 'Dijital Menü',
        'view_menu' => 'Menüyü Görüntüle',
        'welcome' => 'Hoş Geldiniz',
        'change_lang' => 'Dil Değiştir',
        'categories' => 'Ürün Kategorileri',
        'add_to_cart' => 'Sepete Ekle',
        'cart' => 'Sepet',
        'close' => 'Kapat',
        'table' => 'Masa',
        'address' => 'Adres',
        'table_number' => 'Masa Numarası',
        'enter_table' => 'Masa numaranızı girin',
        'enter_address' => 'Adresinizi girin',
        'payment_method' => 'Ödeme Seçeneği',
        'select_payment' => 'Ödeme seçeneğini seçin',
        'cash' => 'Nakit Ödeme',
        'credit_card' => 'Kredi Kartı ile Ödeme',
        'setcard' => 'Setcard ile Ödeme',
        'sodexo' => 'Sodexo ile Ödeme',
        'multinet' => 'Multinet ile Ödeme',
        'customer_note' => 'Müşteri Notu',
        'add_note' => 'Siparişinizle ilgili bir not ekleyin...',
        'total' => 'Toplam',
        'complete_order' => 'Siparişi Tamamla',
        'last_price_change' => 'Son fiyat değişikliği',
		'view_catalog' => 'Kataloğu Görüntüle',
        'Takeaway' => 'Paket Servis',
    ],
    'en' => [
        'title' => 'Digital Menu',
        'view_menu' => 'View Menu',
		'view_catalog' => 'View Catalog',
        'welcome' => 'Welcome',
        'change_lang' => 'Change Language',
        'categories' => 'Product Categories',
        'add_to_cart' => 'Add to Cart',
        'cart' => 'Cart',
        'close' => 'Close',
        'table' => 'Table',
        'address' => 'Address',
        'table_number' => 'Table Number',
        'enter_table' => 'Enter your table number',
        'enter_address' => 'Enter your address',
        'payment_method' => 'Payment Method',
        'select_payment' => 'Select payment method',
        'cash' => 'Cash Payment',
        'credit_card' => 'Credit Card Payment',
        'setcard' => 'Setcard Payment',
        'sodexo' => 'Sodexo Payment',
        'multinet' => 'Multinet Payment',
        'customer_note' => 'Customer Note',
        'add_note' => 'Add a note about your order...',
        'total' => 'Total',
        'complete_order' => 'Complete Order',
        'last_price_change' => 'Last price change',
        'Takeaway' => 'Takeaway',
    ],
    'ar' => [
        'title' => 'القائمة الرقمية',
        'view_menu' => 'عرض القائمة',
		'view_catalog' => 'عرض الكتالوج',
        'welcome' => 'مرحباً',
        'change_lang' => 'تغيير اللغة',
        'categories' => 'فئات المنتجات',
        'add_to_cart' => 'إضافة إلى السلة',
        'cart' => 'السلة',
        'close' => 'إغلاق',
        'table' => 'الطاولة',
        'address' => 'العنوان',
        'table_number' => 'رقم الطاولة',
        'enter_table' => 'أدخل رقم طاولتك',
        'enter_address' => 'أدخل عنوانك',
        'payment_method' => 'طريقة الدفع',
        'select_payment' => 'اختر طريقة الدفع',
        'cash' => 'الدفع نقداً',
        'credit_card' => 'الدفع بالبطاقة الائتمانية',
        'setcard' => 'الدفع بواسطة Setcard',
        'sodexo' => 'الدفع بواسطة Sodexo',
        'multinet' => 'الدفع بواسطة Multinet',
        'customer_note' => 'ملاحظة العميل',
        'add_note' => 'أضف ملاحظة حول طلبك...',
        'total' => 'المجموع',
        'complete_order' => 'إكمال الطلب',
        'last_price_change' => 'آخر تغيير في السعر',
        'Takeaway' => 'خدمة التوصيل',
    ],
    'de' => [
        'title' => 'Digitale Speisekarte',
        'view_menu' => 'Menü anzeigen',
		'view_catalog' => 'Katalog anzeigen',
        'welcome' => 'Willkommen',
        'change_lang' => 'Sprache ändern',
        'categories' => 'Produktkategorien',
        'add_to_cart' => 'In den Warenkorb',
        'cart' => 'Warenkorb',
        'close' => 'Schließen',
        'table' => 'Tisch',
        'address' => 'Adresse',
        'table_number' => 'Tischnummer',
        'enter_table' => 'Geben Sie Ihre Tischnummer ein',
        'enter_address' => 'Geben Sie Ihre Adresse ein',
        'payment_method' => 'Zahlungsmethode',
        'select_payment' => 'Zahlungsmethode wählen',
        'cash' => 'Barzahlung',
        'credit_card' => 'Zahlung mit Kreditkarte',
        'setcard' => 'Zahlung mit Setcard',
        'sodexo' => 'Zahlung mit Sodexo',
        'multinet' => 'Zahlung mit Multinet',
        'customer_note' => 'Kundennotiz',
        'add_note' => 'Fügen Sie eine Notiz zu Ihrer Bestellung hinzu...',
        'total' => 'Gesamt',
        'complete_order' => 'Bestellung abschließen',
        'last_price_change' => 'Letzte Preisänderung',
        'Takeaway' => 'Takeaway',
    ],
];

$host = $_SERVER['HTTP_HOST'];
$subdomainParts = explode('.', $host);
$subdomain = isset($subdomainParts[0]) ? $subdomainParts[0] : '';

if (empty($subdomain)) {
    die("Subdomain tespit edilemedi.");
}

$button_key = ($subdomain === 'cakirkagit') ? 'view_catalog' : 'view_menu';
$service_text = ($subdomain === 'cakirkagit') ? 'Ürün Siparişi' : 'Paket Servisi';

// Kullanıcıyı subdomain'e göre al
$sql = "SELECT id, phone FROM users WHERE subdomain = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $subdomain);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $_SESSION['user_id'] = $user_id;
} else {
    die("Subdomain'e uygun kullanıcı bulunamadı.");
}

// Kategorileri al
$sql = "SELECT * FROM categories WHERE user_id = ? AND is_active = 1 ORDER BY sort_order ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$categories = [];
while ($row = $result->fetch_assoc()) { $categories[] = $row; }
$stmt->close();

// Varsayılanlar
$current_currency_code = 'TRY';
$current_currency_symbol = '₺';

$stmt = $conn->prepare("SELECT currency_code, currency_symbol FROM currencies WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($currency_result, $symbol_result);
if ($stmt->fetch()) {
    $current_currency_code = $currency_result;
    $current_currency_symbol = $symbol_result;
}
$stmt->close();

$section_id = isset($_GET['section']) ? intval($_GET['section']) : null;
$table_id = isset($_GET['table']) ? intval($_GET['table']) : null;
$section_name = null;
$table_number = null;

if ($table_id) {
    $sql_table = "SELECT t.table_number, t.section_id, s.section_name FROM tables t LEFT JOIN sections s ON t.section_id = s.id WHERE t.id = ? AND t.user_id = ?";
    $stmt_table = $conn->prepare($sql_table);
    $stmt_table->bind_param("ii", $table_id, $user_id);
    $stmt_table->execute();
    $result_table = $stmt_table->get_result();
    if ($result_table->num_rows > 0) {
        $table_data = $result_table->fetch_assoc();
        $table_number = $table_data['table_number'];
        $section_id = $table_data['section_id'];
        $section_name = $table_data['section_name'];
    }
    $stmt_table->close();
}

$all_tables = [];
$sql_all_tables = "SELECT t.id, t.table_number, t.section_id, s.section_name FROM tables t LEFT JOIN sections s ON t.section_id = s.id WHERE t.user_id = ? ORDER BY s.section_name ASC, t.table_number ASC";
$stmt_all_tables = $conn->prepare($sql_all_tables);
if ($stmt_all_tables) {
    $stmt_all_tables->bind_param("i", $user_id);
    $stmt_all_tables->execute();
    $result_all_tables = $stmt_all_tables->get_result();
    while ($row = $result_all_tables->fetch_assoc()) { $all_tables[] = $row; }
    $stmt_all_tables->close();
}

$sql = "SELECT * FROM products WHERE category_id IN (SELECT id FROM categories WHERE user_id = ? AND is_active = 1) AND is_active = 1 ORDER BY sort_order ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$products = [];
while ($row = $result->fetch_assoc()) { $products[] = $row; }
$stmt->close();

$sql = "SELECT pi.* FROM product_ingredients pi JOIN products p ON pi.product_id = p.id WHERE p.category_id IN (SELECT id FROM categories WHERE user_id = ? AND is_active = 1)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$product_ingredients = [];
while ($row = $result->fetch_assoc()) { $product_ingredients[] = $row; }
$stmt->close();

$sql = "SELECT logo_url FROM logos WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$logo_url = ($result->num_rows > 0) ? $result->fetch_assoc()['logo_url'] : '';
$stmt->close();

$sql = "SELECT * FROM users WHERE subdomain = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $subdomain);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$has_whatsapp = $user['has_whatsapp'] ?? 0;
$waiter_call_status = $user['waiter_call_status'] ?? 0;

// Banners
$sql_navbar = "SELECT banner_url FROM banners WHERE user_id = ? AND (banner_location = 'navbar' OR banner_location IS NULL OR banner_location = '') ORDER BY uploaded_at DESC LIMIT 1";
$stmt_navbar = $conn->prepare($sql_navbar);
$stmt_navbar->bind_param("i", $user_id);
$stmt_navbar->execute();
$navbar_banner_url = ($row = $stmt_navbar->get_result()->fetch_assoc()) ? $row['banner_url'] : 'https://benimqr.com/image/White%20Restaurant%20Coming%20Soon%20Instagram%20Post.png';
$stmt_navbar->close();

// Settings
$navbarColor = "#FFFFFF"; $buttonColor = "#FF4500"; $footerColor = "#D3D3D3";
$sql = "SELECT navbar_color, button_color, footer_color FROM site_settings WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
if ($row = $stmt->get_result()->fetch_assoc()) {
    $navbarColor = $row['navbar_color'] ?: $navbarColor;
    $buttonColor = $row['button_color'] ?: $buttonColor;
    $footerColor = $row['footer_color'] ?: $footerColor;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>" data-theme="royal">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title><?= $lang[$_SESSION['lang']]['title'] ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@300;400;600&family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/premium_themes.css?v=2.0">
  <style>
    :root { --button-color: <?= $buttonColor ?>; }
  </style>
</head>
<body>
  <!-- Theme Switcher -->
  <div class="theme-switcher">
    <button onclick="setTheme('royal')">Royal</button>
    <button onclick="setTheme('zen')">Zen</button>
    <button onclick="setTheme('midnight')">Midnight</button>
  </div>

  <!-- Cart Badge -->
  <button class="cart-trigger" onclick="$('#cartModal').modal('show')">
    <i class="fas fa-shopping-basket"></i>
    <span id="cartCount">0</span>
  </button>

  <!-- Header -->
  <header style="background-image: url('<?= $navbar_banner_url ?>')">
    <div class="logo-container">
      <img src="<?= $logo_url ?>" alt="Logo">
    </div>
  </header>

  <!-- Category Navigation -->
  <nav class="category-nav" id="categoryNav">
    <?php foreach ($categories as $index => $cat): ?>
      <a href="#cat-<?= $cat['id'] ?>" class="category-item <?= $index === 0 ? 'active' : '' ?>" onclick="scrollToCategory(event, 'cat-<?= $cat['id'] ?>')">
        <?= htmlspecialchars($cat['category_name']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- Menu Content -->
  <main class="menu-section">
    <?php foreach ($categories as $cat): ?>
      <section id="cat-<?= $cat['id'] ?>" class="category-block">
        <h2 class="section-title" style="color: var(--primary); margin: 40px 0 20px; font-family: var(--font-main);">
          <?= htmlspecialchars($cat['category_name']) ?>
        </h2>
        <div class="grid">
          <?php foreach ($products as $product): ?>
            <?php if ($product['category_id'] == $cat['id']): ?>
              <article class="card" data-product-id="<?= $product['id'] ?>" data-product-name="<?= htmlspecialchars($product['product_name']) ?>" data-price="<?= $product['product_price'] ?>">
                <div class="card-img-wrapper" onclick="showProductDetails(<?= $product['id'] ?>)">
                  <img src="<?= $product['product_image_url'] ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" loading="lazy">
                  <span class="price-tag"><?= $current_currency_symbol ?><?= number_format($product['product_price'], 2) ?></span>
                </div>
                <div class="card-content">
                  <h3 class="card-title"><?= htmlspecialchars($product['product_name']) ?></h3>
                  <p class="card-desc"><?= htmlspecialchars($product['product_description']) ?></p>
                  <button class="add-btn" onclick="handleAddToCart(<?= $product['id'] ?>)">
                    <?= $lang[$_SESSION['lang']]['add_to_cart'] ?>
                  </button>
                </div>
              </article>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </main>

  <!-- FABs -->
  <div class="fab-container">
    <?php if ($waiter_call_status): ?>
      <button class="fab" onclick="callWaiter()" title="Garson Çağır">
        <i class="fas fa-bell"></i>
      </button>
    <?php endif; ?>
    <button class="fab" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
      <i class="fas fa-chevron-up"></i>
    </button>
  </div>

  <!-- Modals (Simplified for brevity, linking to existing backend scripts) -->
  <?php include 'includes/modals.php'; ?>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="assets/js/theme_controller.js"></script>
  <script>
    const currencySymbol = '<?= $current_currency_symbol ?>';
    const userId = <?= $user_id ?>;
    const productsData = <?= json_encode($products) ?>;
    const ingredientsData = <?= json_encode($product_ingredients) ?>;
  </script>
</body>
</html>
