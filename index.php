<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Griv - Pabrik Tas Berkualitas</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header>
        <nav>
            <a href="#" class="logo" onclick="navigateTo(event, 'home')">👜 GRIV Store</a>
            <ul>
                <li><button onclick="navigateTo(event, 'home')">Home</button></li>
                <li><button onclick="navigateTo(event, 'produk')">Produk</button></li>
                <li><button onclick="navigateTo(event, 'tentang')">Tentang</button></li>
                <li><button onclick="navigateTo(event, 'contact')">Contact Us</button></li>
            </ul>
        </nav>
    </header>
    
    <!-- HOME PAGE -->
    <div id="home" class="page active">
        <section class="hero">
            <h1>Tas Kekinian, Berkualitas untuk Gaya Hidup Anda</h1>
            <p>Produk tas premium dari bahan pilihan dengan desain modern</p>
            <button class="btn" onclick="navigateTo(event, 'produk')">Lihat Koleksi</button>
        </section>

        <section class="section">
            <h2>Mengapa Pilih GRIV Store?</h2>
            <div class="features">
                <div class="feature-box">
                    <div class="icon">🏭</div>
                    <h3>Manufaktur Profesional</h3>
                    <p>Produksi dengan standar internasional</p>
                </div>
                <div class="feature-box">
                    <div class="icon">✨</div>
                    <h3>Desain Modern</h3>
                    <p>Stylish dan fungsional</p>
                </div>
                <div class="feature-box">
                    <div class="icon">🛡️</div>
                    <h3>Bahan Premium</h3>
                    <p>Kualitas terbaik dan tahan lama</p>
                </div>
            </div>
        </section>
    </div>

    <!-- PRODUK PAGE -->
    <div id="produk" class="page">
        <section class="section">
            <h2>Koleksi Produk Kami</h2>
            <div class="filters">
                <button class="filter-btn active" onclick="filterProducts(event, 'semua')">Semua</button>
                <button class="filter-btn" onclick="filterProducts(event, 'clutch')">Clutch</button>
                <button class="filter-btn" onclick="filterProducts(event, 'selempang')">Shoulder Bag</button>
                <button class="filter-btn" onclick="filterProducts(event, 'totebag')">Totebag</button>
            </div>
            <div class="products-grid" id="productsGrid"></div>
            <p style="text-align:center; margin-top:20px;">
                <a href="produk.php" class="btn">Lihat Data dari PostgreSQL</a>
            </p>
        </section>
    </div>

    <!-- TENTANG PAGE -->
    <div id="tentang" class="page">
        <section class="section">
            <h2>Tentang GRIV Store</h2>
            <div class="about-content">
                <div class="about-text">
                    <h3>Vision</h3>
                    <p>To become a bag company that can provide quality, unique and affordable fashion bag products</p>
                    <h3>Mision</h3>
                    <p>Become an embroideres bag manufacturer by highlighting the uniqueness and characteristics of Indonesia.</p>
                </div>
                <div class="about-image"></div>
            </div>

            <div class="stats">
                <div class="stat-box">
                    <div class="stat-number">2+</div>
                    <div class="stat-label">Tahun Pengalaman</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Produk Terjual</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Kepuasan Pelanggan</div>
                </div>
            </div>
        </section>
    </div>

    <!-- KONTAK PAGE -->
    <div id="contact" class="page">
        <section class="section">
            <h2>Hubungi Kami</h2>
            <div class="contact-container">
                <div class="contact-info">
                    <h3>Informasi Kontak</h3>
                    <div class="contact-item">
                        <strong>📧 Instagram</strong>
                        <p>
                            <a href="https://www.instagram.com/griv_id?igsh=MXFwajJseHZmZzRhZQ==" target="_blank" class="social-link">
                                <img src="img/instagram.png" alt="Instagram" class="icon-contact">
                                @griv.id
                            </a>
                        </p>
                    </div>
                    <div class="contact-item">
                        <strong>📞 WhatsApp</strong>
                        <p>
                            <a href="https://wa.me/62895320513111" target="_blank" class="social-link">
                                <img src="img/whatsapp.png" alt="WhatsApp" class="icon-contact">
                                Chat via WhatsApp
                            </a>
                        </p>
                    </div>
                    <div class="contact-item">
                        <strong>📍 Alamat</strong>
                        <p>RT 002 RW 001. Dsn Bendo, Desa Sidowarek, 
                            Kecamatan Ngoro, Kabupaten Jombang, 61473</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2024 GRIV Store. Semua hak dilindungi.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
