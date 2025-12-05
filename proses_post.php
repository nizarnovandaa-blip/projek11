<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>

<h2>Data yang Dikirim dengan Metode POST</h2>

<?php
// helper untuk ambil nilai POST dengan default kosong dan escape HTML
function post_val(string $key): string {
    return isset($_POST[$key]) ? htmlspecialchars((string)$_POST[$key]) : '';
}

// ambil nilai-nilai (aman)
$nim = post_val('nim');
$nama = post_val('nama');
$tempat_lahir = post_val('tempat_lahir');
$tanggal_lahir = post_val('tanggal_lahir');
$alamat = post_val('alamat');
$kota = post_val('kota');
$jk = post_val('jk');
$email = post_val('email');
$nohp = post_val('nohp');
$umur = post_val('umur');
$status = post_val('status');

// tampilkan (beri tanda jika kosong)
echo "NIM : " . ($nim !== '' ? $nim : "<i>- tidak diisi -</i>") . "<br>";
echo "Nama : " . ($nama !== '' ? $nama : "<i>- tidak diisi -</i>") . "<br>";
echo "Tempat Lahir : " . ($tempat_lahir !== '' ? $tempat_lahir : "<i>- tidak diisi -</i>") . "<br>";
echo "Tanggal Lahir : " . ($tanggal_lahir !== '' ? $tanggal_lahir : "<i>- tidak diisi -</i>") . "<br>";
echo "Alamat : " . ($alamat !== '' ? nl2br($alamat) : "<i>- tidak diisi -</i>") . "<br>";

// kota — contoh if/elseif seperti sebelumnya, tapi cek dulu kosong
if ($kota === '') {
    echo "Kota : <i>- tidak diisi -</i><br>";
} else {
    echo "Kota : " . $kota . "<br>";
}

// jenis kelamin
if ($jk === '') {
    echo "Jenis Kelamin : <i>- tidak diisi -</i><br>";
} else {
    echo "Jenis Kelamin : " . $jk . "<br>";
}

echo "Email : " . ($email !== '' ? $email : "<i>- tidak diisi -</i>") . "<br>";
echo "No HP : " . ($nohp !== '' ? $nohp : "<i>- tidak diisi -</i>") . "<br>";
echo "Umur : " . ($umur !== '' ? $umur : "<i>- tidak diisi -</i>") . "<br>";
echo "Status : " . ($status !== '' ? $status : "<i>- tidak diisi -</i>") . "<br>";

// Hobi (checkbox array name="hobi[]")
if (!empty($_POST['hobi']) && is_array($_POST['hobi'])) {
    // bersihkan setiap item
    $hobi_clean = array_map(function($h){ return htmlspecialchars((string)$h); }, $_POST['hobi']);
    echo "Hobi : " . implode(", ", $hobi_clean) . "<br>";
} else {
    echo "Hobi : Tidak ada<br>";
}
?>

</body>
</html>