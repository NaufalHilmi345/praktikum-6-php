<?php
// ============================================
// PROSES CHECKOUT: tidak menampilkan apa pun.
// Pola PRG: POST -> proses -> redirect ke nota.php (GET)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$keranjang = $_SESSION["keranjang"] ?? [];

if (count($keranjang) === 0) {
    aturFlash("Keranjang masih kosong.", "gagal");
    pindahKe("keranjang.php");
}

// Susun baris nota dari isi keranjang
$baris    = [];
$subtotal = 0;

foreach ($keranjang as $kode => $jumlah) {
    if (!isset($produk[$kode])) {
        continue;
    }

    // Pastikan stok masih cukup
    if ($jumlah > $produk[$kode]["stok"]) {
        aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
        pindahKe("keranjang.php");
    }

    $harga = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
    $total = $harga * $jumlah;

    $baris[] = [
        "ikon"   => $produk[$kode]["ikon"],
        "nama"   => $produk[$kode]["nama"],
        "harga"  => $harga,
        "jumlah" => $jumlah,
        "total"  => $total,
    ];
    $subtotal += $total;
}

$potongan = diskonBelanja($subtotal);

// Simpan nota di session supaya bisa ditampilkan setelah redirect
$_SESSION["nota"] = [
    "waktu"    => date("d/m/Y H:i"),
    "pembeli"  => $_SESSION["pengguna"]["nama"],
    "baris"    => $baris,
    "subtotal" => $subtotal,
    "potongan" => $potongan,
    "bayar"    => $subtotal - $potongan,
];

// Kosongkan keranjang
unset($_SESSION["keranjang"]);

// PRG: alihkan ke halaman nota
pindahKe("nota.php");