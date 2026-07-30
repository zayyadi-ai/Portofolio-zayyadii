<?php
// ==========================================
// DATA PORTOFOLIO & PENGALAMAN 
// ==========================================
$nama = "Zayyadi";
$status = "PT. TORABIKA EKA SEMESTA (MAYORA GROUP)";

// FOTO PROFIL (Gunakan foto dengan rasio potret yang bagus)
$foto_profil_utama = "foto.jpeg"; 

$pengalaman = [
     [
        "posisi" => "Freelance Web",
        "perusahaan" => "Berbagai UMKM",
        "tahun" => "2022 - 2024",
        "deskripsi" => "Mendesain website responsif dan e-commerce UMKM."
    ],
    [
        "posisi" => "STAFF ADMINISTRASI KONTRUKSI",
        "perusahaan" => "TELKOM AKSES",
        "tahun" => "2024-2025",
        "deskripsi" => "Menyusun, memeriksa, dan mengarsipkan dokumen proyek konstruksi seperti SPK, BAK, BAP, BOQ, RAB, dan laporan progres pekerjaan."
    ],
    [
        "posisi" => "QUALITY CONTROL LAB",
        "perusahaan" => "PT. TORABIKA EKA SEMESTA (MAYORA GROUP)",
        "tahun" => "2025 - SEKARANG",
        "deskripsi" => "Sensory/Cupping Test Awal: Melakukan uji cita rasa pada sampel biji kopi mentah yang disangrai secara mandiri di lab untuk mendeteksi adanya rasa menyimpang (off-flavor)."
    ]
];

$proyek = [
    [
        "judul" => "SISTEM INFORMASI MANAJEMAN DKM AN-N'MAH",
        "inisial" => "S",
        "warna_icon" => "linear-gradient(135deg, #00b09b, #10088a68)",
        "kategori" => "web",
        "gambar" => "proyek2.png",
        "deskripsi" => "Sistem ini menggantikan proses pencatatan manual menjadi sistem digital sehingga pengelolaan data menjadi lebih cepat, akurat, dan mudah diakses."
    ],
    [
        "judul" => "UNDANGAN DIGITAL",
        "inisial" => "D",
        "warna_icon" => "linear-gradient(135deg, #36d1dc, #5b86e5)",
        "kategori" => "app",
        "gambar" => "proyek1.png",
        "deskripsi" => "Penerapan Sistem Undangan Digital memberikan kemudahan dalam penyelenggaraan acara, menghemat biaya cetak, mempercepat penyebaran informasi, serta mendukung konsep ramah lingkungan melalui pengurangan penggunaan kertas."
    ],
    [
        "judul" => "Portfolio Book",
        "inisial" => "P",
        "warna_icon" => "linear-gradient(135deg, #8e2de2, #4a00e0)",
        "kategori" => "video",
        "gambar" => "proyek3.png",
        "deskripsi" => "Sistem ini mendukung aktivitas laboratorium maupun bagian Quality Control (QC) dalam memastikan bahwa setiap batch kopi memenuhi standar kualitas yang telah ditetapkan sebelum dipasarkan atau diproses lebih lanjut."
    ]
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | <?php echo $nama; ?></title>
    <!-- Menggunakan font Epilogue untuk kesan Tech/Modern yang sangat tegas -->
    <link href="https://fonts.googleapis.com/css2?family=Epilogue:ital,wght@0,400;0,500;0,600;0,700;1,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-base: #0a0c10; 
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.06);
            --text-light: #ffffff;
            --text-muted: #8b949e;
            --accent-cyan: #00e5ff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-light);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        h1, h2, h3, .signature {
            font-family: 'Epilogue', sans-serif;
        }

        /* HERO SECTION */
        .hero {
            position: relative;
            min-height: 95vh;
            padding: 40px 6%;
            display: flex;
            flex-direction: column;
        }

        header { 
            display: flex; justify-content: space-between; align-items: center; 
            z-index: 10; margin-bottom: 30px; 
        }
        
        .logo-area { display: flex; align-items: center; gap: 12px; }
        
        .social-links { display: flex; gap: 12px; }
        .social-links a { 
            color: var(--text-muted); font-size: 0.95rem; transition: 0.3s; 
            background: transparent;
            width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;
            border-radius: 50%; border: 1px solid var(--glass-border);
        }
        .social-links a:hover { color: var(--text-light); border-color: var(--text-light); }

        /* TATA LETAK UTAMA */
        .hero-content { 
            flex: 1; display: flex; align-items: center; justify-content: space-between; 
            gap: 60px; position: relative; z-index: 10; 
        }
        
        .hero-text-area { flex: 1.2; max-width: 650px; }
        
        h1 { 
            font-size: clamp(2.5rem, 5vw, 4.2rem); 
            font-weight: 700; 
            line-height: 1.1; 
            letter-spacing: -0.03em;
            margin-bottom: 24px; 
        }
        .accent-text { color: var(--accent-cyan); }
        
        .subtitle { 
            font-size: 1.05rem; 
            color: var(--text-muted); 
            margin-bottom: 40px; 
            line-height: 1.6; 
            max-width: 500px; 
        }

        .contact-area { display: flex; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 30px; }
        .btn-email { 
            background: #ffffff; color: #000000; padding: 12px 24px; 
            border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: 0.3s ease; 
        }
        .btn-email:hover { background: #e0e0e0; }
        .phone-text { color: var(--text-muted); font-size: 0.9rem; font-weight: 500; }
        
        .status { display: flex; align-items: center; gap: 10px; font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }
        .dot { width: 8px; height: 8px; background: var(--accent-cyan); border-radius: 50%; box-shadow: 0 0 10px var(--accent-cyan); }

        /* FOTO PROFIL KANAN */
        .hero-image-area { flex: 0.8; display: flex; justify-content: flex-end; position: relative; }
        
        .glow-backdrop {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 100%; height: 100%;
            background: radial-gradient(circle, rgba(0, 229, 255, 0.15) 0%, transparent 60%);
            z-index: 0; filter: blur(40px);
        }

        .main-profile-wrapper {
            position: relative; width: 100%; max-width: 340px; 
            aspect-ratio: 3/4; border-radius: 20px; 
            border: 2px solid rgba(0, 229, 255, 0.2); 
            z-index: 1; box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        .main-profile-img { width: 100%; height: 100%; object-fit: cover; border-radius: 18px; }

        .location-info { 
            position: absolute; bottom: -20px; left: -30px; 
            background: rgba(30, 35, 45, 0.85); 
            padding: 16px 20px; border-radius: 12px; 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4); text-align: left; z-index: 2;
        }
        .location-info p:first-child { color: var(--accent-cyan); font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .time-display { font-size: 1rem; font-weight: 700; margin: 0; color: var(--text-light); }
        .location-info p:last-child { color: var(--text-muted); font-size: 0.7rem; margin-top: 4px; }

        /* PENGALAMAN & PORTOFOLIO */
        .section-container { padding: 60px 6% 40px; }
        .section-title { font-size: 1.5rem; color: var(--text-light); margin-bottom: 40px; font-weight: 700; letter-spacing: -0.02em; }
        .exp-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        
        .glass-card { background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); border-radius: 16px; padding: 25px; transition: all 0.3s ease; }
        .glass-card:hover { border-color: rgba(0,229,255,0.3); background: rgba(255,255,255,0.04); }
        
        .exp-header { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 8px; }
        .exp-role { font-size: 1.1rem; font-weight: 600; color: var(--text-light); font-family: 'Epilogue', sans-serif;}
        .exp-year { font-size: 0.8rem; color: var(--text-muted); background: rgba(255,255,255,0.05); padding: 4px 10px; border-radius: 12px; }
        .exp-company { font-size: 0.9rem; font-weight: 500; color: var(--accent-cyan); margin-bottom: 12px; display: inline-block; }
        .exp-desc { font-size: 0.9rem; color: var(--text-muted); line-height: 1.6; }

        .controls { display: flex; justify-content: space-between; align-items: center; padding: 0 0 20px 0; margin-bottom: 30px; flex-wrap: wrap; gap: 20px; }
        .filters { display: flex; gap: 8px; flex-wrap: wrap; background: rgba(255,255,255,0.03); padding: 6px; border-radius: 30px; border: 1px solid var(--glass-border); }
        .filter-btn { background: transparent; border: none; color: var(--text-muted); font-size: 0.85rem; font-weight: 500; cursor: pointer; padding: 8px 16px; border-radius: 20px; transition: 0.3s; }
        .filter-btn:hover { color: var(--text-light); }
        .filter-btn.active { background: #ffffff; color: #000000; }

        .toggle-area { display: flex; align-items: center; gap: 10px; color: var(--text-muted); font-weight: 500; font-size: 0.85rem; }
        .switch { position: relative; display: inline-block; width: 40px; height: 20px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(255,255,255,0.1); transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 14px; width: 14px; left: 3px; bottom: 3px; background-color: var(--text-muted); transition: .4s; border-radius: 50%; }
        input:checked + .slider { background: var(--accent-cyan); }
        input:checked + .slider:before { transform: translateX(20px); background-color: #000; }

        .grid { display: grid; gap: 24px; grid-template-columns: 1fr; }
        .card { padding: 18px; }
        .card.hide { display: none; }
        
        .card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; }
        .card-icon { width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; color: white; }
        .card-title { font-size: 1.05rem; font-weight: 600; font-family: 'Epilogue', sans-serif;}
        
        .card-img-wrapper { overflow: hidden; border-radius: 10px; margin-bottom: 15px; }
        .card-img { width: 100%; height: auto; aspect-ratio: 16/10; object-fit: cover; display: block; transition: transform 0.6s ease; }
        .glass-card:hover .card-img { transform: scale(1.03); }
        .card-desc { font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; }

        /* FOOTER & CTA STYLES */
        .footer-section {
            padding: 100px 5% 40px;
            text-align: center;
            border-top: 1px solid var(--glass-border);
            margin-top: 50px;
            background: linear-gradient(to top, rgba(0, 229, 255, 0.05), transparent);
        }
        
        .footer-content { max-width: 600px; margin: 0 auto 80px; }
        .footer-title { font-size: 2.2rem; font-family: 'Epilogue', sans-serif; margin-bottom: 20px; color: var(--text-light); }
        .footer-subtitle { color: var(--text-muted); margin-bottom: 40px; line-height: 1.6; }
        
        /* Flexbox untuk dua tombol berdampingan */
        .footer-cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .btn-footer {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--accent-cyan);
            color: #000;
            padding: 14px 32px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0, 229, 255, 0.2);
        }
        
        .btn-footer:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(0, 229, 255, 0.4); background: #fff; }
        
        /* Variasi tombol Email agar tidak tabrakan warnanya */
        .btn-email-outline {
            background: transparent;
            color: var(--accent-cyan);
            border: 2px solid var(--accent-cyan);
            box-shadow: none;
        }
        
        .btn-email-outline:hover {
            background: rgba(0, 229, 255, 0.1);
            color: var(--accent-cyan);
            box-shadow: none;
        }

        .footer-bottom {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;
            padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); font-size: 0.85rem; color: var(--text-muted);
        }

        .footer-social { display: flex; gap: 15px; }
        .footer-social a { color: var(--text-muted); font-size: 1.2rem; transition: 0.3s; }
        .footer-social a:hover { color: var(--accent-cyan); }

        @media (min-width: 600px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 900px) { .grid { grid-template-columns: repeat(3, 1fr); } }
        @media (min-width: 1200px) { .grid { grid-template-columns: repeat(3, 1fr); } } 
        
        @media (max-width: 900px) {
            .hero-content { flex-direction: column; text-align: center; gap: 50px; margin-top: 10px; }
            .hero-text-area { max-width: 100%; }
            .subtitle { margin-left: auto; margin-right: auto; }
            .contact-area, .status { justify-content: center; }
            .hero-image-area { justify-content: center; width: 100%; padding-bottom: 30px; }
            .main-profile-wrapper { max-width: 280px; }
            .location-info { left: 50%; transform: translateX(-50%); bottom: -25px; min-width: 80%; text-align: center; }
            .social-links { display: none; }
        }

        @media (max-width: 600px) {
            .footer-bottom { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

    <section class="hero">
        <header>
            <div class="logo-area"></div>
            <div class="social-links">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fas fa-basketball-ball"></i></a>
            </div>
        </header>

        <div class="hero-content">
            <div class="hero-text-area">
                <h1>Bridging business needs and user experience through <span class="accent-text">smart design.</span></h1>
                <p class="subtitle">I design and build digital solutions that not only look great but actually work. Ready to bring your next big idea to life? Let's connect.</p>
                
                <div class="contact-area">
                    <a href="mailto:zzayyadi@gmail.com" class="btn-email">zzayyadi@gmail.com</a>
                    <span class="phone-text">0831-6821-XXXX</span>
                </div>
                
                <div class="status">
                    <div class="dot"></div>
                    <span><?php echo $status; ?></span>
                </div>
            </div>
            
            <div class="hero-image-area">
                <div class="glow-backdrop"></div>
                <div class="main-profile-wrapper">
                    <img src="<?php echo $foto_profil_utama; ?>" alt="Foto Profil" class="main-profile-img">
                    <div class="location-info">
                        <p>You are viewing from:</p>
                        <div class="time-display" id="live-time">Locating...</div>
                        <p>Local time at your location</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-container">
        <h2 class="section-title">Work Experience</h2>
        <div class="exp-list">
            <?php foreach($pengalaman as $exp): ?>
            <div class="glass-card exp-item">
                <div class="exp-header">
                    <h3 class="exp-role"><?php echo $exp['posisi']; ?></h3>
                    <span class="exp-year"><?php echo $exp['tahun']; ?></span>
                </div>
                <p class="exp-company"><?php echo $exp['perusahaan']; ?></p>
                <p class="exp-desc"><?php echo $exp['deskripsi']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-container" style="padding-top: 0; padding-bottom: 20px;">
        <div class="controls">
            <div class="filters">
                <button class="filter-btn active" onclick="filterData('all', this)">All</button>
                <button class="filter-btn" onclick="filterData('web', this)">Web Design</button>
                <button class="filter-btn" onclick="filterData('app', this)">App Design</button>
                <button class="filter-btn" onclick="filterData('video', this)">Video Projects</button>
            </div>
            
            <div class="toggle-area">
                <span>Organize Mode</span>
                <label class="switch">
                    <input type="checkbox" checked>
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <div class="grid" id="portfolio-grid">
            <?php foreach($proyek as $p): ?>
            <div class="glass-card card" data-category="<?php echo $p['kategori']; ?>">
                <div class="card-header">
                    <div class="card-icon" style="background: <?php echo $p['warna_icon']; ?>;">
                        <?php echo $p['inisial']; ?>
                    </div>
                    <div class="card-title"><?php echo $p['judul']; ?></div>
                </div>
                
                <div class="card-img-wrapper">
                    <img src="<?php echo $p['gambar']; ?>" alt="<?php echo $p['judul']; ?>" class="card-img">
                </div>
                
                <p class="card-desc"><?php echo $p['deskripsi']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CALL TO ACTION & FOOTER -->
    <footer class="footer-section">
        <div class="footer-content">
            <h2 class="footer-title">Punya ide proyek atau butuh solusi digital?</h2>
            <p class="footer-subtitle">Mari berdiskusi tentang bagaimana saya bisa membantu bisnis Anda tumbuh melalui teknologi.</p>
            
            <!-- Dua tombol disejajarkan di sini -->
            <div class="footer-cta-buttons">
                <!-- Tombol WhatsApp -->
                <a href="https://wa.me/6283168212219?text=Halo%20Zayyadi,%20saya%20tertarik%20untuk%20berdiskusi%20mengenai%20proyek%20atau%20solusi%20digital." target="_blank" class="btn-footer">
                    <i class="fab fa-whatsapp"></i> Chat WhatsApp
                </a>
                
                <!-- Tombol Email (Gaya Outline/Garis luar agar lebih estetik) -->
                <a href="mailto:zayyadi806@gmail.com" class="btn-footer btn-email-outline">
                    <i class="fas fa-envelope"></i> Kirim Email
                </a>
            </div>

        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> <?php echo $nama; ?>. All rights reserved.</p>
            <div class="footer-social">
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script>
        function filterData(category, element) {
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            element.classList.add('active');

            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                if(category === 'all' || card.getAttribute('data-category') === category) {
                    card.classList.remove('hide');
                } else {
                    card.classList.add('hide');
                }
            });
        }

        let currentLocation = "Fetching...";
        fetch('https://api.bigdatacloud.net/data/reverse-geocode-client')
            .then(response => response.json())
            .then(data => { currentLocation = data.city + ", " + data.countryCode; })
            .catch(() => { currentLocation = "Unknown Location"; });

        function updateTime() {
            const now = new Date();
            let hours = now.getHours();
            let minutes = now.getMinutes();
            let ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12; 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            
            const timeString = currentLocation + ' ' + hours + ':' + minutes + ' ' + ampm;
            document.getElementById('live-time').innerText = timeString;
        }
        
        setInterval(updateTime, 1000);
        updateTime(); 
    </script>
</body>
</html>