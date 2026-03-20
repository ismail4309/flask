<!-- Modal Template for Product Details and Extra Ingredients -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="background: var(--card-bg); color: var(--text); border: 1px solid var(--glass-border); backdrop-filter: blur(20px);">
      <div class="modal-header" style="border-bottom: 1px solid var(--glass-border);">
        <h5 class="modal-title" id="modalProductName">Ürün Detayı</h5>
        <button type="button" class="close" data-dismiss="modal" style="color: var(--text); opacity: 1;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="modalProductImageWrapper" class="mb-3 text-center">
          <img id="modalProductImage" src="" alt="" style="max-width: 100%; height: auto; border-radius: 15px;">
        </div>
        <p id="modalProductDescription" class="mb-4 opacity-75"></p>

        <div id="extraIngredientsSection">
          <h6 class="mb-3 text-uppercase small font-weight-bold" style="color: var(--primary);">Ekstra Malzemeler</h6>
          <div id="extraIngredientsList" class="d-flex flex-wrap gap-2"></div>
        </div>

        <div class="mt-4 p-3 rounded" style="background: var(--glass); border: 1px solid var(--glass-border);">
          <div class="d-flex justify-content-between align-items-center">
            <span>Toplam:</span>
            <span class="h4 mb-0 font-weight-bold" style="color: var(--primary);"><span id="modalCurrencySymbol">₺</span><span id="modalTotalPrice">0.00</span></span>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: none;">
        <button type="button" class="btn btn-block py-3 font-weight-bold" style="background: var(--primary); color: white; border-radius: 15px;" onclick="confirmAddToCart()">
          SEPETE EKLE
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="background: var(--card-bg); color: var(--text); border: 1px solid var(--glass-border); backdrop-filter: blur(20px);">
      <div class="modal-header" style="border-bottom: 1px solid var(--glass-border);">
        <h5 class="modal-title">Sipariş Sepetiniz</h5>
        <button type="button" class="close" data-dismiss="modal" style="color: var(--text);">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="cartItemsList"></div>
        <div class="mt-4 p-4 rounded text-right" style="background: var(--glass);">
          <h3 class="mb-0">Toplam: <span style="color: var(--primary);"><span class="currency">₺</span><span id="cartTotal">0.00</span></span></h3>
        </div>
      </div>
      <div class="modal-footer" style="border-top: none;">
        <button type="button" class="btn btn-secondary px-4 py-2" data-dismiss="modal" style="border-radius: 10px;">Geri Dön</button>
        <button type="button" class="btn px-5 py-2 font-weight-bold" style="background: var(--primary); color: white; border-radius: 10px;" onclick="proceedToCheckout()">Ödeme Yap</button>
      </div>
    </div>
  </div>
</div>
