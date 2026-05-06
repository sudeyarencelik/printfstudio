<!DOCTYPE html>
    <html lang="tr">
<head>
       <title>PRINTF STUDIO</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="Keywords" content="3d,karakter, modeller, oyun karakteri, tasarım, render">
<link rel="shortcut icon" href="logo.png" >
<style>
    
    * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
.logo-area{
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-area img{
    width: 150px;
}

.logo-area span{
    font-size: 20px;
    font-weight: bold;
    font-family: cursive;
    color: #000000;
}
nav{

    position: sticky;
    top:0;
    z-index: 1000;
    width: 100%;
    height: 7vh;
    background-color: rgb(255, 255, 255);
    display: flex;
    justify-content: space-between; /* Sol menü — Sağ ikon grubu */
    align-items: center;
    padding: 0 20px;
}


/* Sol Menü */
.menu{
    list-style: none;
    display: flex;
    gap: 20px;
    padding: 0;
    margin: 0;
}

.menu li a{
    width: 800px;
    text-decoration: none;
    color: #000;
    font-size: 18px;
}

.menu li a:hover{
    color: rgb(255, 20, 157);
}

/* Sağ ikonlar */
.ikon-menu{
    list-style: none;
    display: flex;
    gap: 15px;
    padding: 0;
    margin: 0;
}

.ikon-menu img{
    width: 30px;
    height: 30px;
}
body{

     background-image:url("arkaplanlar/arka2.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
          
 
}
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;800&family=JetBrains+Mono:wght@500&display=swap');

.hero-container {
    background-color: transparent;
    height: 100vh; /* Tam ekran yüksekliği */
    display: flex;
    flex-direction: column;
    align-items: center;
    
   
    justify-content: flex-start; /* İçeriği en üste yaslar */
    padding-top: 20vh;          /* Üstten ekranın %20'si kadar boşluk bırakır, böylece yazı yukarıda durur */
    
    text-align: center;
    color: white;
    position: relative;
  
}

.main-title {
    font-family: 'Inter', sans-serif;
    font-size: 4.5rem;
    line-height: 1.1;
    margin-bottom: 1.5rem;
}

.sub-text {
    font-family: 'Inter', sans-serif;
    font-size: 1.2rem;
    color: #8a8a8a; /* Hafif gri tonu alt metni ana başlıktan ayırır */
    line-height: 1.6;
    max-width: 700px;
}

.code-font {
    font-family: 'JetBrains Mono', monospace;
    color: #00ffcc;
}

.highlight {
    background: linear-gradient(90deg, #00ffcc, #3399ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Ok İkonu ve Animasyonu */
.scroll-indicator {
    position: absolute;
    bottom: 150px;
    left: 50%;  
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    opacity: 0.8;
}

.scroll-indicator span {
    font-family: 'Inter', sans-serif;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.arrow {
    width: 20px;
    height: 20px;
    border-right: 3px solid #00ffcc;
    border-bottom: 3px solid #00ffcc;
    transform: rotate(45deg);
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {transform: translateY(0) rotate(45deg);}
    40% {transform: translateY(-10px) rotate(45deg);}
    60% {transform: translateY(-5px) rotate(45deg);}
}
footer {
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 40px;
            margin-top: 50px;
        }
        .photo-container {
    display: flex; /* Yan yana dizme komutu */
    justify-content: center; /* Ortalar */
    gap: 40px; /* Fotoğraflar arası boşluk */
    padding: 100px 20px; /* Navigasyon barın altında kalmaması için üstten boşluk */
    flex-wrap: wrap; /* Ekran dolunca alt satıra geçer (mobil uyum) */
}
.photo-card {
    width: calc(25% - 15px); /* 4 sütunlu düzen için genişlik */
    background-color: transparent;
    padding: 15px;
    border-radius: 10px;
    text-align: center;
    transition: transform 0.3s; /* Üzerine gelince büyüme efekti için */
    margin-bottom: 20px; /* Alt satıra geçtiğinde üsttekiyle mesafe */
}

.photo-card:hover {
    transform: scale(1.05); /* Üzerine gelince %5 büyür */
    border: 1px solid #A032E6; /* Senin mor renginle çerçeve */
}

.photo-card img {
    width: 300px; /* Fotoğrafların sabit genişliği */
    height: 300px; /* Kare yapmak için sabit yükseklik */
    object-fit: cover; /* Fotoğrafın bozulmadan kutuya sığmasını sağlar */
    border-radius: 8px;
}

.photo-card p {
    margin-top: 10px;
    color: white;
    font-weight: bold;
}


.hero h1 {
    color: white;
    font-size: 3.5rem; /* Oldukça büyük ve dikkat çekici */
    font-weight: 800; /* Çok kalın */
    text-transform: uppercase;
    letter-spacing: 5px;
    line-height: 1.2;
    /* Yazıya hafif bir derinlik ve yuvarlak bir his vermek için gölge */
    text-shadow: 2px 4px 10px rgba(0, 0, 0, 0.5);
}

.hero h1 span {
    color: #A032E6; /* Senin mor rengin */
    display: block;
    font-size: 2rem;
    letter-spacing: 8px;
}

/* Tablet ve Mobil Uyumu (Önemli!) */
@media (max-width: 1024px) {
    .photo-card {
        width: calc(50% - 15px); /* Tabletlerde 2 tane gösterir */
    }
}

@media (max-width: 600px) {
    .photo-card {
        width: 100%; /* Mobilde tek tek gösterir */
    }
}
.sepete-ekle-ikon {
    position: absolute;
    top: 10px;
    right: 10px;

    width: 35px;
    height: 35px;

    background-color: rgba(0,0,0,0.6);
    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    opacity: 1; /* hep görünür */
}
.sepete-ekle-ikon img {
    width: 18px;
    height: 18px;
    filter: invert(1); /* siyahı beyaza çevirir */
}
.sepete-ekle-ikon:hover {
    background-color: #A032E6;
    transform: scale(1.1);
} 
        
</style>
</head>

<body bgcolor="#ffffff">
    <nav>
        <!-- LOGO + Yazı -->
    <div class="logo-area">
        <img src="logo.png">
        <span>PRINTF STUDIO</span>
    </div>

 <ul class="menu">
        <li><a href="karakterler.html" target="_blank">Karakterler</a></li>
        <li><a href="silahlar.html" target="_blank">Silahlar</a></li>
        <li><a href="anahtarliklar.html" target="_blank">Anahtarlıklar</a></li>
        <li><a href="bicaklar.html" target="_blank">Bıçaklar</a></li>
        <li><a href="other.html" target="_blank">Diğer</a></li>
    </ul>

    <!-- Sağ ikonlar -->
    <ul class="ikon-menu">
        <li><a href="https://www.instagram.com/3d.printf" target="_blank">
            <img src="instagram.png">
        </a></li>

        <li><a href="auth_project/login.html">
            <img src="user.png">
        </a></li>

        <li><a href="sepet.php">
            <img src="bag.png">
        </a></li>
    </ul>

</nav>

   <div class="hero-container">
    <div class="hero-content">
        <!-- Ana Başlık -->
        <h1 class="main-title">
            <span class="code-font">printf</span>("hayallerini <br>
            <span class="highlight">gerçeğe dönüştür</span>");
        </h1>

        <!-- Alt Metin -->
        <p class="sub-text">
            Projeleriniz için yüksek poligon hassasiyetiyle hazırlanmış, <br>
            optimize edilmiş ve eşsiz 3D modeller.
        </p>

        <!-- Aşağı Kaydır Oku -->
        <div class="scroll-indicator">
            <span>Ürünleri Gör</span>
            <div class="arrow"></div>
        </div>
    </div>
</div>
<main>
    <div class="photo-container">
         <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516269_y.jpg" alt="Anahtarlık figürü">

    <!-- YAZILAR -->
    <p class="urun-adi">Kromi Anahtarlık</p>
    <p class="fiyat">₺120</p>

</div>
         <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516280_y.jpg" alt="Anahtarlık figürü">

    <!-- YAZILAR -->
    <p class="urun-adi">Capibara Anahtarlık</p>
    <p class="fiyat">₺150</p>

</div>
 <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516283_y.jpg" alt="Anahtarlık figürü">

    <!-- YAZILAR -->
    <p class="urun-adi"> Buda heykeli Anahtarlık</p>
    <p class="fiyat">₺90</p>

</div>
<div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516267_y.jpg" alt=" telefon aksesuar modeli">

    <!-- YAZILAR -->
    <p class="urun-adi">Telefon Aksesuarı</p>
    <p class="fiyat">₺100</p>

</div>    <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516272_y.jpg" alt="telefon aksesuar modeli">

    <!-- YAZILAR -->
    <p class="urun-adi">Hamster Telefon Tutucu</p>
    <p class="fiyat">₺230</p>

</div>    <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516273_y.jpg" alt="KULAKLIK MODELİ">

    <!-- YAZILAR -->
    <p class="urun-adi">Kulaklık Standı</p>
    <p class="fiyat">₺400</p>

</div>
            <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516277_y.jpg" alt="Hello Kitty model">

    <!-- YAZILAR -->
    <p class="urun-adi">Hello Kitty Figürü 2'li</p>
    <p class="fiyat">₺540</p>

</div>
    <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516285_y.jpg" alt="melek heykeli figürü">

    <!-- YAZILAR -->
    <p class="urun-adi">Melek Heykeli</p>
    <p class="fiyat">₺300</p>

</div>
 <div class="photo-card">

    <!-- SEPET İKONU -->
    <button class="sepete-ekle-ikon">
        <img src="bag.png" alt="sepete ekle">
    </button>

    <!-- ÜRÜN GÖRSELİ -->
    <img src="fotolar/photo_6023957899597516288_y.jpg" alt="bıçak figürü">

    <!-- YAZILAR -->
    <p class="urun-adi">Valorant Lotus Çiçeği Bıçağı</p>
    <p class="fiyat">₺670</p>

</div>   
    </div>
</main>
   
    <footer>
    <ul>
        <li><a href="hakkimda.html"><em>Hakkımızda</em></a></li>
        <li>
            <h3>İletişim</h3>
            <ul>
                <li>printf3d@gmail.com</li>
                <li>+05011219970</li>
            </ul>
        </li>
        <li><a href="https://www.instagram.com/3d.printf" target="_blank">Instagram</a></li>
    </ul>
</footer>
</body>
</html>
