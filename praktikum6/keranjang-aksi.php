<?php
// ============================================
// PROSES KERANJANG: file ini tidak menampilkan apa pun.
// Setelah memproses data, pengguna dialihkan (Post/Redirect/Get).
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

// Kode produk harus ada (kecuali aksi "kosongkan")
if ($aksi !== "kosongkan" && !isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

// Keranjang berbentuk: kode produk => jumlah
$keranjang = $_SESSION["keranjang"] ?? [];

switch ($aksi) {
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    case "kurangi":
        if (isset($keranjang[$kode])) {
            $keranjang[$kode]--;
            if ($keranjang[$kode] <= 0) {
                unset($keranjang[$kode]);
            }
        }
        break;

        // isi jumlah langsung
    case "ubah":
        // Pastikan input bilangan bulat
        $jumlahBaru = filter_var($_POST["jumlah"] ?? "", FILTER_VALIDATE_INT);

        if ($jumlahBaru === false || $jumlahBaru < 0) {
            aturFlash("Jumlah harus berupa angka bulat 0 atau lebih.", "gagal");
        } elseif ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi (tersisa " . $produk[$kode]["stok"] . ").", "gagal");
        } elseif ($jumlahBaru === 0) {
            unset($keranjang[$kode]);
            aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash("Jumlah " . $produk[$kode]["nama"] . " diperbarui.");
        }
        break;

    case "hapus":
        unset($keranjang[$kode]);
        aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;
}

$_SESSION["keranjang"] = $keranjang;

pindahKe("keranjang.php");