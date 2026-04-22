<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            max-width: 420px;
            margin: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .title {
            text-align: center;
            margin-bottom: 5px;
            color: #333;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            color: #777;
            margin-bottom: 15px;
        }

        a {
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }

        a:hover {
            color: black;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #6c63ff;
            outline: none;
            box-shadow: 0 0 5px rgba(108,99,255,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #ff9800, #ff5722);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.03);
        }

        .error {
            color: red;
            font-size: 12px;
        }

        .alert {
            background: #cce5ff;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            color: #004085;
        }
    </style>
</head>
<body>

<div class="card">
    <a href="/transaksi">← Kembali</a>

    <!-- Judul yang sudah diperbaiki -->
    <h2 class="title">✏️ Edit Data Transaksi</h2>
    <p class="subtitle">Silakan perbarui data keuangan dengan benar</p>

    <!-- Notifikasi -->
    @if(session('info'))
        <div class="alert">
            {{ session('info') }}
        </div>
    @endif

    <form action="/transaksi/{{ $transaksi->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="date" name="tanggal" value="{{ $transaksi->tanggal }}">
        @error('tanggal') <div class="error">{{ $message }}</div> @enderror

        <input type="text" name="keterangan" placeholder="Keterangan" value="{{ $transaksi->keterangan }}">
        @error('keterangan') <div class="error">{{ $message }}</div> @enderror

        <input type="number" name="jumlah" placeholder="Jumlah (Rp)" value="{{ $transaksi->jumlah }}">
        @error('jumlah') <div class="error">{{ $message }}</div> @enderror

        <select name="jenis">
            <option value="masuk" {{ $transaksi->jenis == 'masuk' ? 'selected' : '' }}>💰 Pemasukan</option>
            <option value="keluar" {{ $transaksi->jenis == 'keluar' ? 'selected' : '' }}>💸 Pengeluaran</option>
        </select>

        <button>🚀 Update Data</button>
    </form>
</div>

</body>
</html>