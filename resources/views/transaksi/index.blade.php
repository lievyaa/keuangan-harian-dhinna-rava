<!DOCTYPE html>
<html>
<head>
    <title>Keuangan Harian</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);}
        .saldo { font-size: 22px; font-weight: bold; color: green; }
        .btn { background: blue; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .item { padding: 12px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; }
        .masuk { color: green; font-weight: bold; }
        .keluar { color: red; font-weight: bold; }
        .alert { padding: 10px; background: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 10px; }
    </style>
</head>
<body>

<h1>💰 Catatan Keuangan</h1>

<!-- Notifikasi -->
@if(session('success'))
<div class="alert">
    {{ session('success') }}
</div>
@endif

<div class="card saldo">
    Saldo: Rp {{ number_format($saldo, 0, ',', '.') }}
</div>

<a href="/transaksi/create" class="btn">+ Tambah Transaksi</a>

<div class="card">
    @forelse($data as $t)
    <div class="item">
        <div>
            <strong>{{ $t->keterangan }}</strong><br>
            <small>{{ $t->tanggal->format('d-m-Y') }}</small>
        </div>

       <div>
    @if($t->jenis == 'masuk')
        <span class="masuk">+ Rp{{ number_format($t->jumlah, 0, ',', '.') }}</span>
    @else
        <span class="keluar">- Rp{{ number_format($t->jumlah, 0, ',', '.') }}</span>
    @endif

    <br>
    <a href="/transaksi/{{ $t->id }}/edit" style="font-size:12px; color:blue;">✏️ Edit</a>
</div>
    </div>
    @empty
    <p>Belum ada transaksi</p>
    @endforelse
</div>

</body>
</html>