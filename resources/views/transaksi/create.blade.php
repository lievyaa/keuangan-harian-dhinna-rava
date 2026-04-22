<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; max-width: 400px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1);}
        input, select { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc;}
        button { width: 100%; padding: 10px; background: green; color: white; border: none; border-radius: 5px; }
        .error { color: red; font-size: 12px; }
        a { text-decoration: none; display: inline-block; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="card">
    <a href="/transaksi">← Kembali</a>
    <h2>Tambah Transaksi</h2>

    <form action="/transaksi" method="POST">
        @csrf

        <input type="date" name="tanggal" value="{{ old('tanggal') }}">
        @error('tanggal') <div class="error">{{ $message }}</div> @enderror

        <input type="text" name="keterangan" placeholder="Keterangan" value="{{ old('keterangan') }}">
        @error('keterangan') <div class="error">{{ $message }}</div> @enderror

        <input type="number" name="jumlah" placeholder="Jumlah" value="{{ old('jumlah') }}">
        @error('jumlah') <div class="error">{{ $message }}</div> @enderror

        <select name="jenis">
            <option value="masuk">Pemasukan</option>
            <option value="keluar">Pengeluaran</option>
        </select>
        @error('jenis') <div class="error">{{ $message }}</div> @enderror

        <button>Simpan</button>
    </form>
</div>

</body>
</html>