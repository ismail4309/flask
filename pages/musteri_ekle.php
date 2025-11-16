<?php
$page_title = "Yeni Müşteri Ekle";
require_once __DIR__ . '/../includes/drawer.php';
require_login();
?>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Yeni Müşteri Bilgileri</h2>

    <form action="../handlers/customer_create.php" method="POST">
        <?php csrf_input(); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Müşteri Adı -->
            <div class="md:col-span-2">
                <label for="name" class="block text-gray-700 font-semibold mb-2">Müşteri Adı / Firma Ünvanı <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Örn: ABC Teknoloji A.Ş.">
            </div>

            <!-- E-posta -->
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">E-posta Adresi</label>
                <input type="email" id="email" name="email"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Örn: info@abcteknoloji.com">
            </div>

            <!-- Telefon -->
            <div>
                <label for="phone" class="block text-gray-700 font-semibold mb-2">Telefon Numarası</label>
                <input type="tel" id="phone" name="phone"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Örn: 0212 123 4567">
            </div>

            <!-- Vergi Numarası -->
            <div>
                <label for="tax_number" class="block text-gray-700 font-semibold mb-2">Vergi Numarası / T.C. Kimlik No</label>
                <input type="text" id="tax_number" name="tax_number"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Örn: 1112223334">
            </div>

            <!-- Adres -->
            <div class="md:col-span-2">
                <label for="address" class="block text-gray-700 font-semibold mb-2">Adres</label>
                <textarea id="address" name="address" rows="4"
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Müşterinin tam adresi"></textarea>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="musteri_listesi.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">
                İptal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                Müşteriyi Kaydet
            </button>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
