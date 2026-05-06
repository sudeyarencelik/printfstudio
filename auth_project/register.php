<?php  
include ('database.php'); // veritabanı bağlantısı için dosyayı dahil ediyoruz
if ($_SERVER["REQUEST_METHOD"] == "POST") { // form gönderildiğinde çalışacak kod bloğu kulanici submite basinca calisir
   $isim    = $_POST['isim']; 
    $soyad   = $_POST['soyad']; 
    $telefon = $_POST['telefon']; 
    $email   = $_POST['eposta']; // HTML: name="eposta"
    $sifre   = $_POST['sifre'];
       $hashedPassword = password_hash($sifre, PASSWORD_DEFAULT);
     $sql = "INSERT INTO users (isim, soyad, tel, email, password) 
            VALUES ('$isim', '$soyad', '$telefon', '$email', '$hashedPassword')";
     if ($conn->query($sql) === TRUE) {
        echo "Kayıt başarılı!";
    } else {
        echo "Hata: " . $conn->error;
    }

    $conn->close();
}
?>