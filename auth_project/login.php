<?php  
include('database.php'); // veritabanı bağlantısı

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // formdan gelen veriler
    $email = $_POST['email'];
    $password = $_POST['password'];

    // şifreyi SHA256 ile şifrele
    $hashedPassword = hash("sha256", $password);

    // kullanıcı + şifre kontrolü
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$hashedPassword'";
    $result = mysqli_query($conn, $sql);

    // kullanıcı bulundu mu?
    if (mysqli_num_rows($result) > 0) {

        echo "Giriş başarılı!";

    } else {

        // sadece email var mı kontrol et
        $check = "SELECT * FROM users WHERE email='$email'";
        $checkResult = mysqli_query($conn, $check);

        if (mysqli_num_rows($checkResult) > 0) {

            // email var ama şifre yanlış
            echo "Hatalı şifre!";

        } else {

            // kullanıcı hiç yok
            echo "Kullanıcı bulunamadı!";
        }
    }
}
?>