<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table td, .table th { border: 1px solid #000; padding: 8px; }
    </style>
</head>
<body>
    <h3>Slip Gaji Karyawan</h3>
    <p><b>Nama:</b> {{ ucfirst($gaji->karyawan->nama) }}</p>
    <p><b>Jabatan:</b> {{ ucfirst($gaji->karyawan->jabatan->posisi) }}</p>
    <p><b>Periode:</b> {{ $gaji->periode }}</p>

    <table class="table">
        <tr><th>Lama Lembur</th><td>{{ $gaji->lama_lembur }} jam</td></tr>
        <tr><th>Total Lembur</th><td>Rp {{ number_format($gaji->total_lembur, 0, ',', '.') }}</td></tr>
        <tr><th>Total Bonus</th><td>Rp {{ number_format($gaji->total_bonus, 0, ',', '.') }}</td></tr>
        <tr><th>Total Tunjangan</th><td>Rp {{ number_format($gaji->total_tunjangan, 0, ',', '.') }}</td></tr>
        <tr><th>Total Pendapatan</th><td><b>Rp {{ number_format($gaji->total_pendapatan, 0, ',', '.') }}</b></td></tr>
    </table>

    <p style="margin-top:30px;">Tanda Tangan,</p>
    <p style="margin-top:60px;">__________________________</p>
</body>
</html>
