<h2 class="fw-bold">Dashboard Admin</h2>
<p class="text-muted">Selamat datang, Admin. Berikut rangkuman data iuran warga.</p>

<!-- SUMMARY -->
<div class="row g-4 mb-4">

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3">
            <h6>Total Warga</h6>
            <h3 id="total_warga" class="fw-bold"><?= $data['total_warga'] ?? 0 ?></h3>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3">
            <h6>Pembayaran Masuk</h6>
            <h3 id="total_masuk" class="fw-bold text-success">Rp <?= number_format($data['total_masuk'] ?? 0, 0, ',', '.') ?></h3>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3">
            <h6>Tunggakan</h6>
            <h3 id="tunggakan" class="fw-bold text-danger">Rp <?= number_format($data['tunggakan'] ?? 0, 0, ',', '.') ?></h3>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3">
            <h6>Total Transaksi</h6>
            <h3 id="transaksi" class="fw-bold"><?= $data['transaksi'] ?? 0 ?></h3>
        </div>
    </div>

</div>

<!-- TABLE -->
<div class="card shadow p-4">
    <h5 class="fw-bold mb-3">Riwayat Pembayaran Terbaru</h5>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nama Warga</th>
                <th>Jenis Iuran</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody id="latest-table-body">
            <?php if (!empty($data['latest'])): ?>
                <?php foreach ($data['latest'] as $row): ?>
                    <tr>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['jenis'] ?></td>
                        <td><?= $row['tanggal'] ?></td>
                        <td>
                            <span class="badge <?= $row['status'] === 'Lunas' ? 'bg-success' : 'bg-danger' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
    .dashboard-card {
        border-radius: 12px;
    }
</style>

<script>
// Polling realtime setiap 10 detik untuk update kartu dan tabel latest
async function fetchAdminData(){
    try{
        const resp = await fetch('<?= BASEURL ?>' + '/dashboard/adminData', {credentials: 'same-origin'});
        if(!resp.ok) return;
        const data = await resp.json();

        // Update cards
        document.getElementById('total_masuk').textContent = 'Rp ' + numberWithSep(data.total_masuk || 0);
        document.getElementById('tunggakan').textContent = 'Rp ' + numberWithSep(data.tunggakan || 0);
        document.getElementById('transaksi').textContent = (data.transaksi || 0);

        // Update latest table
        const tbody = document.getElementById('latest-table-body');
        tbody.innerHTML = '';
        if(data.latest && data.latest.length){
            data.latest.forEach(function(r){
                const tr = document.createElement('tr');
                tr.innerHTML = `<td>${escapeHtml(r.nama||'-')}</td><td>${escapeHtml(r.jenis||'-')}</td><td>${escapeHtml(r.tanggal||'-')}</td><td><span class="badge ${r.status==='Lunas' ? 'bg-success' : 'bg-danger'}">${escapeHtml(r.status||'-')}</span></td><td>Rp ${numberWithSep(r.jumlah||0)}</td>`;
                tbody.appendChild(tr);
            });
        } else {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="5" class="text-center">Belum ada data</td>';
            tbody.appendChild(tr);
        }
    }catch(e){
        console.error('Error fetching admin data', e);
    }
}

function numberWithSep(x){
    return new Intl.NumberFormat('id-ID').format(x);
}

function escapeHtml(unsafe){
    return String(unsafe).replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#039;"}[m]; });
}

// start polling
setInterval(fetchAdminData, 10000);
// initial
fetchAdminData();
</script>
