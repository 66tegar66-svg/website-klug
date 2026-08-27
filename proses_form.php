<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Menghubungkan ke database
include 'koneksi.php';

// Validasi reCAPTCHA
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recaptcha_secret = "6Ld6obgqAAAAAODVTnC_DwYqm_egKKxlRIsu3iKI"; // Ganti dengan Secret Key dari Google
    $recaptcha_response = $_POST['g-recaptcha-response'];

    // Kirim permintaan ke Google untuk verifikasi
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response");
    $response_keys = json_decode($response, true);

    // Periksa hasil verifikasi
    if (intval($response_keys["success"]) !== 1) {
        echo "Verifikasi reCAPTCHA gagal. Silakan coba lagi.";
        exit;
    }

    // Ambil data dari form
    $nama = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $perusahaan = $conn->real_escape_string($_POST['company']);
    $telepon = $conn->real_escape_string($_POST['phone']);
    $isi_pesan = $conn->real_escape_string($_POST['message']);

    // Query untuk menyimpan data ke database
    $sql = "INSERT INTO kontak (nama, email, perusahaan_organisasi, telepon, isi_pesan)
            VALUES ('$nama', '$email', '$perusahaan', '$telepon', '$isi_pesan')";

    if ($conn->query($sql) === TRUE) {
        header("Location: success.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
