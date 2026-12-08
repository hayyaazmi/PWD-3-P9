<?php
    require_once __DIR__ . "/database.php";

    $buku = new Buku();
    $halaman = isset($_GET['halaman']) ? $_GET['halaman'] : "daftar";
    $isEdit = ($halaman == "ubah");
    $dataBuku = null;

    if ($isEdit) {
        $hasil = $buku->getBukuById(isset($_GET['id']) ? $_GET['id'] : 0);

        if (count($hasil) == 0) {
            header("Location: index.php");
            exit;
        }
        $dataBuku = $hasil[0];
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            background-color: #e9ebee;
            margin: 0;
            padding: 48px 20px;
            color: #2b2f36;
        }

        .kotak {
            max-width: 860px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 36px;
            border-radius: 14px;
            border-top: 6px solid #3a4150;
            box-shadow: 0 10px 30px rgba(30, 35, 45, 0.12);
            overflow-x: auto;
        }

        .kotak-kecil {
            max-width: 440px;
        }

        h1 {
            margin: 0 0 24px 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #232730;
        }

        table {
            width: 100%;
            min-width: 600px;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 24px;
            border: 1px solid #dfe2e7;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 13px 16px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #3a4150;
            color: #f3f4f6;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        td {
            border-bottom: 1px solid #eceef1;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:nth-child(even) td {
            background-color: #f7f8fa;
        }

        tr:hover td {
            background-color: #eceff4;
        }

        td:last-child {
            white-space: nowrap;
        }

        .tombol {
            display: inline-block;
            padding: 9px 16px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            color: #ffffff;
            transition: background-color 0.15s, transform 0.1s;
        }

        .tombol:active {
            transform: translateY(1px);
        }

        .tombol-tambah { 
            background-color: #3a4150; 
        }
        .tombol-tambah:hover { 
            background-color: #2a303c; 
        }

        .tombol-ubah {
            background-color: #6b7a90; padding: 7px 14px; 
        }
        .tombol-ubah:hover { 
            background-color: #56647a; 
        }

        .tombol-hapus {
            background-color: #c0504d; padding: 7px 14px; 
        }
        .tombol-hapus:hover { 
            background-color: #a53e3b; 
        }

        .tombol-batal {
            background-color: #b4bac4; color: #2b2f36; padding: 7px 14px; 
        }
        .tombol-batal:hover { 
            background-color: #a0a7b3; 
        }

        .kotak-kecil form .tombol {
            padding: 10px 18px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #3a4150;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #c9ced6;
            border-radius: 8px;
            background-color: #fbfbfc;
            font-family: inherit;
            font-size: 15px;
            color: #2b2f36;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input::placeholder {
            color: #9aa1ad;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #3a4150;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(58, 65, 80, 0.18);
        }

        .kotak-kecil form .tombol {
            margin-top: 26px;
            margin-right: 6px;
        }

        .tombol:focus-visible {
            outline: 3px solid #8fa0bd;
            outline-offset: 2px;
        }

        td form {
            display: inline;
        }
    </style>
</head>
<body>
<?php if ($halaman == "tambah" || $halaman == "ubah") { ?>
    <div class="kotak kotak-kecil">
        <h1><?= $isEdit ? "Ubah Data Buku" : "Tambah Buku Baru" ?></h1>

        <form method="post" action="crud.php?aksi=<?= $halaman ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="id" value="<?= $dataBuku['id'] ?>">
            <?php } ?>

            <label for="judul">Judul Buku</label>
            <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($dataBuku['judul'] ?? '') ?>" required>

            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($dataBuku['penulis'] ?? '') ?>" required>

            <label for="edisi">Edisi</label>
            <input type="text" id="edisi" name="edisi" placeholder="contoh: Edisi 3" value="<?= htmlspecialchars($dataBuku['edisi'] ?? '') ?>" required>

            <label for="stok">Jumlah Stok</label>
            <input type="number" id="stok" name="stok" min="0" value="<?= $dataBuku['stok'] ?? '' ?>" required>

            <a href="index.php" class="tombol tombol-batal">Kembali</a>
            <button type="submit" name="<?= $isEdit ? 'update' : 'submit' ?>" class="tombol <?= $isEdit ? 'tombol-ubah' : 'tombol-tambah' ?>">Simpan</button>
        </form>
    </div>
<?php } else { ?>
    <div class="kotak">
        <h1>Data Buku Perpustakaan</h1>
        <a href="index.php?halaman=tambah" class="tombol tombol-tambah">+ Tambah Buku</a>

        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Edisi</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php
                $datas = $buku->getAllBuku();
                $i = 1;
                foreach ($datas as $data) {
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($data['judul']) ?></td>
                <td><?= htmlspecialchars($data['penulis']) ?></td>
                <td><?= htmlspecialchars($data['edisi']) ?></td>
                <td><?= $data['stok'] ?></td>
                <td>
                    <a href="index.php?halaman=ubah&id=<?= $data['id'] ?>" class="tombol tombol-ubah">Ubah</a>

                    <form action="crud.php?aksi=hapus" method="post" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                        <button type="submit" class="tombol tombol-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php
                }
                if (count($datas) == 0) {
                    echo "<tr><td colspan='6'>Belum ada data buku.</td></tr>";
                }
            ?>
        </table>
    </div>
<?php } ?>
</body>
</html>