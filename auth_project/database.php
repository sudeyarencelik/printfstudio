/* veritabanı bağlantısı */
<?php
$servername = "localhost"; // veritabanı sunucusu   
$username = "root"; //
$password = ""; // veritabanı şifresi
$dbname = "dogrulama_sis"; // veritabanı adı

// Veritabanı bağlantısı oluşturma
$conn = new mysqli($servername, $username, $password, $dbname);// Bağlantıyı kontrol etme
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}
?>