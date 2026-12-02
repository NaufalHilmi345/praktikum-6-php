<?php
// ============================================
// HALAMAN KERANJANG (wajib login)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";

$keranjang    = $_SESSION["keranjang"] ?? [];
$totalBelanja = 0;

foreach ($keranjang as $kode => $jumlah) {
    $totalBelanja += hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]) * $jumlah;
}

$potongan   = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-2">Keranjang Belanja</h1>

<?php if (count($keranjang) === 0): ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl mt-4">
        <p class="mb-3">Keranjang masih kosong.</p>
        <a href="index.php" class="text-blue-600 underline">Lihat katalog</a>
    </div>

<?php else: ?>

    <!-- jumlah jenis produk -->
    <p class="text-slate-600 mb-6">
        <?= jumlahJenisDiKeranjang() ?> jenis produk (total <?= jumlahDiKeranjang() ?> barang)
    </p>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <table class="w-full text-left">
            <tr class="border-b text-sm text-slate-500">
                <th class="py-2">Produk</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($keranjang as $kode => $jumlah): ?>
                <?php $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]); ?>
                <tr class="border-b">
                    <td class="py-2"><?= $produk[$kode]["ikon"] ?> <?= e($produk[$kode]["nama"]) ?></td>
                    <td class="text-center">
                        <!-- input angka + tombol Perbarui -->
                        <form action="keranjang-aksi.php" method="post" class="inline-flex items-center gap-2" novalidate>
                            <input type="hidden" name="kode" value="<?= e($kode) ?>">
                            <input type="number" name="jumlah" value="<?= $jumlah ?>"
                                   min="0" max="<?= $produk[$kode]["stok"] ?>"
                                   class="w-20 border border-slate-300 rounded-lg px-2 py-1">
                            <button name="aksi" value="ubah" class="px-3 py-1 bg-blue-600 text-white text-sm rounded-lg">Perbarui</button>
                        </form>
                    </td>
                    <td class="text-right"><?= formatRupiah($hargaAkhir * $jumlah) ?></td>
                    <td class="text-right">
                        <form action="keranjang-aksi.php" method="post">
                            <input type="hidden" name="kode" value="<?= e($kode) ?>">
                            <button name="aksi" value="hapus" class="text-red-600 text-sm pl-3">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="mt-4 space-y-1">
            <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($totalBelanja) ?></span></p>
            <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($potongan) ?></span></p>
            <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($totalBayar) ?></span></p>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <form action="keranjang-aksi.php" method="post">
                <button name="aksi" value="kosongkan" class="text-sm text-slate-500 underline">Kosongkan keranjang</button>
            </form>

            <!-- tombol Checkout -->
            <form action="checkout.php" method="post">
                <button type="submit" class="bg-green-600 text-white font-semibold px-5 py-2 rounded-lg">Checkout</button>
            </form>
        </div>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>