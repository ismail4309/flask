<?php
// includes/footer.php
?>
            </div> <!-- .container -->
        </main> <!-- main -->
    </div> <!-- .flex -->

    <!-- Core JavaScript files -->
    <script src="../assets/drawer.js"></script>
    <script src="../assets/back.js"></script>
    <script src="../assets/modals.js"></script>

    <?php
    // Sayfa özelinde JS dosyaları eklemek için bir değişken
    if (isset($page_scripts) && is_array($page_scripts)) {
        foreach ($page_scripts as $script) {
            echo '<script src="' . htmlspecialchars($script) . '"></script>';
        }
    }
    ?>
</body>
</html>
