<?php
// Minimal template for printing or for Dompdf rendering
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Iuran Warga</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h3>Laporan Iuran Warga</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Rumah</th>
                <th>Nama Kepala Keluarga</th>
                <th>Status</th>
                <th>Total Iuran</th>
                <th>Total Bayar</th>
                <th>Hutang</th>
            </tr>
        </thead>
        <tbody>
            <?php $i=1; foreach($laporan as $row): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['no_rumah']) ?></td>
                <td><?= htmlspecialchars($row['nama_kepala_keluarga']) ?></td>
                <td><?= htmlspecialchars($row['status_aktif']) ?></td>
                <td><?= number_format($row['total_iuran'] ?? 0,0,',','.') ?></td>
                <td><?= number_format($row['total_bayar'] ?? 0,0,',','.') ?></td>
                <td><?= number_format($row['hutang'] ?? 0,0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        // If opened in browser fallback, trigger print dialog
        if (typeof window !== 'undefined') {
            window.onload = function() { setTimeout(function(){ window.print(); }, 300); };
        }
    </script>
</body>
</html>
