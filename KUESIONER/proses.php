<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $kamar = $_POST['kamar'];
    $visite = $_POST['visite_reguler'];
    $penjelasan = $_POST['penjelasan_dr'];
    $alasan = $_POST['alasan_dr'];

    // Pesan yang akan dikirim ke WA
    $pesan = "*NOTIFIKASI KUESIONER BARU*\n\n";
    $pesan .= "Nama: $nama\n";
    $pesan .= "Kamar: $kamar\n";
    $pesan .= "---------------------------\n";
    $pesan .= "Visite Dokter: $visite\n";
    $pesan .= "Penjelasan Dokter: $penjelasan\n";
    $pesan .= "Alasan: $alasan\n";

    // Opsi 1: Redirect ke WA Web (Gratis, manual klik kirim)
    $no_wa = "6281717321466"; // Ganti dengan nomor tujuan
    $link_wa = "https://api.whatsapp.com/send?phone=$no_wa&text=" . urlencode($pesan);
    
    header("Location: $link_wa");
}
?>