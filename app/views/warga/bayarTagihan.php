<!-- Offcanvas sidebar for bayar tagihan (reusable view) -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="paymentSidebar" aria-labelledby="paymentSidebarLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="paymentSidebarLabel">Ringkasan Pembayaran</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <p class="text-muted">Periksa tagihan yang dipilih, lalu konfirmasi pembayaran.</p>
    <ul class="list-group mb-3" id="sidebarList">
      <!-- Items injected by JS -->
    </ul>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <strong>Total:</strong>
      <h4 id="sidebarTotal">Rp0 </h4>
    </div>

    <div class="mb-3">
      <label class="form-label">Email notifikasi</label>
      <input type="email" id="sidebarEmail" class="form-control" placeholder="nama@example.com">
      <small class="text-muted">Email akan disalin ke form utama saat konfirmasi.</small>
    </div>

    <div class="d-grid">
      <button type="button" class="btn btn-primary btn-lg" id="confirmPayBtn" disabled>Konfirmasi & Bayar</button>
    </div>
  </div>
</div>

<script>
(function(){
  // Helper to format currency
  function fmt(n){ return 'Rp' + new Intl.NumberFormat('id-ID').format(n); }

  // Populate sidebar from checked checkboxes
  function populateSidebar(){
    const checked = document.querySelectorAll('.payment-checkbox:checked');
    const sidebarList = document.getElementById('sidebarList');
    const sidebarTotal = document.getElementById('sidebarTotal');
    const confirmBtn = document.getElementById('confirmPayBtn');
    let total = 0;
    if (!sidebarList) return;
    sidebarList.innerHTML = '';
    checked.forEach(cb => {
      const label = cb.getAttribute('data-label') || ('Tagihan ' + cb.value);
      const amount = parseFloat(cb.getAttribute('data-amount')) || 0;
      total += amount;
      const li = document.createElement('li');
      li.className = 'list-group-item d-flex justify-content-between align-items-center';
      li.innerHTML = `<span>${label}</span><span>${fmt(amount)}</span>`;
      sidebarList.appendChild(li);
    });
    if (sidebarTotal) sidebarTotal.textContent = fmt(total);
    if (confirmBtn) confirmBtn.disabled = (checked.length === 0);
  }

  // Attach listeners to checkboxes (delegated if they appear later)
  document.addEventListener('change', function(e){
    if (e.target && e.target.classList && e.target.classList.contains('payment-checkbox')){
      populateSidebar();
    }
  });

  // Also update when offcanvas is shown
  var offcanvasEl = document.getElementById('paymentSidebar');
  if (offcanvasEl){
    offcanvasEl.addEventListener('shown.bs.offcanvas', function(){
      populateSidebar();
    });
  }

  // Confirm button submits main form after copying email
  var confirmBtn = document.getElementById('confirmPayBtn');
  if (confirmBtn){
    confirmBtn.addEventListener('click', function(){
      const checkedCount = document.querySelectorAll('.payment-checkbox:checked').length;
      if (checkedCount === 0){ alert('Pilih minimal satu tagihan untuk dibayar!'); return; }
      const sidebarEmail = document.getElementById('sidebarEmail')?.value || '';
      const mainEmailInput = document.querySelector('input[name="email"]');
      const finalEmail = sidebarEmail.trim() || (mainEmailInput ? mainEmailInput.value.trim() : '');
      if (!finalEmail){ alert('Masukkan email untuk notifikasi pembayaran!'); return; }
      if (mainEmailInput) mainEmailInput.value = finalEmail;
      const form = document.getElementById('paymentForm');
      if (form) form.submit();
    });
  }
})();
</script>
