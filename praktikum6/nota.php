<?php
// ============================================
// HALAMAN NOTA (wajib login)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$nota = $_SESSION["nota"] ?? null;
if ($nota === null) {
    pindahKe("index.php");
}

$judulHalaman = "Nota";
$halamanAktif = "";

require __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <h1 class="text-2xl font-bold mb-1">Nota Pembelian</h1>
    <p class="text-slate-500 mb-4"><?= e($nota["waktu"]) ?> · <?= e($nota["pembeli"]) ?></p>

    <table class="w-full text-left mb-4">
        <tr class="border-b text-sm text-slate-500">
            <th class="py-2">Produk</th>
            <th>Harga</th>
            <th class="text-center">Jml</th>
            <th class="text-right">Total</th>
        </tr>
        <?php foreach ($nota["baris"] as $b): ?>
            <tr class="border-b">
                <td class="py-2"><?= $b["ikon"] ?> <?= e($b["nama"]) ?></td>
                <td><?= formatRupiah($b["harga"]) ?></td>
                <td class="text-center"><?= $b["jumlah"] ?></td>
                <td class="text-right"><?= formatRupiah($b["total"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="space-y-1">
        <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($nota["subtotal"]) ?></span></p>
        <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($nota["potongan"]) ?></span></p>
        <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($nota["bayar"]) ?></span></p>
    </div>

    <a href="index.php" class="inline-block mt-6 text-blue-600 font-semibold">← Kembali ke katalog</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>