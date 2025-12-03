<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JudoIdant By SMK 3 Perguruan Cikini</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
</head>
<body>
    <div class="neural-background"></div>
    
    <div class="geometric-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>   
    </div>

    <div class="neural-lines">
        <div class="neural-line"></div>
        <div class="neural-line"></div>
        <div class="neural-line"></div>
    </div>

    <header class="glass">
        <nav>
            <a href="{{ route('home') }}" class="logo">
                Judoidant
            </a>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}#edukasi">Edukasi</a></li>
                <li><a href="{{ route('home') }}#ai">Asisten AI</a></li>
                <li><a href="{{ route('home') }}#lapor">Lapor</a></li>
                <li><a href="{{route('about')}}">Tentang Kami</a></li>
            </ul>
            </ul>
            <div class="mobile-menu-toggle">
                <div class="hamburger-line"></div>
                <div class="hamburger-line"></div>
                <div class="hamburger-line"></div>
            </div>
        </nav>
        <div class="mobile-nav">
                <a href="{{ route('home') }}#edukasi">Edukasi</a>
                <a href="{{ route('home') }}#ai">Asisten AI</a>
                <a href="{{ route('home') }}#lapor">Lapor</a>
                <a href="{{route('about')}}">Tentang Kami</a>
        </div>
    </header>
    <section class="edukasi" id="edukasi">
        <div class="edukasi-container">
            <div class="diagonal-grid">
                <div class="feature-row">
                    <div class="feature-content glass">
                        <h3>Prestasi Akademik Menurun Akibat Judi Online</h3>
                        <div class="feature-visual">
                            \<img src="{{ asset('/images/judi.png') }}" alt="Bahaya Judi Online">
                        </div>
                    
                </div>

                </div>
                <div class="glass feature-content">
                    <p>Judi online itu racun buat masa depanmu. Mulai dari nilai jeblok, hubungan keluarga retak, sampai utang menumpuk. Jangan biarkan dirimu terjerumus ke dalam lubang hitam yang sulit keluar. Pilih masa depan cerah, bukan gelap gulita.</p>
                    <p>Judi online dirancang agar pemain selalu kalah dalam jangka panjang. Setiap permainan memiliki “house edge”</p>
                    <p>Judi online bisa bikin kamu kecanduan parah. Sistem reward di otakmu terganggu, bikin kamu susah fokus belajar atau kerja.</p>
                    <p>Judi online bikin kamu jauh dari teman dan keluarga. Kamu lebih milih main judi daripada kumpul bareng mereka.</p>
                    <p>Judi online bisa bikin kamu bangkrut. Banyak yang akhirnya terlilit utang karena kebiasaan berjudi yang gak terkendali.</p>
                    <p>Bagi pelajar dan mahasiswa, kecanduan judi online menjadi katalis utama bagi penurunan drastis dalam prestasi akademik. Keterikatan pada aktivitas judi mengakibatkan alokasi waktu dan fokus yang salah, di mana jam-jam yang seharusnya digunakan untuk belajar, mengerjakan tugas, atau mengikuti perkuliahan justru dihabiskan di depan layar untuk berjudi. Kurang tidur akibat begadang untuk bermain dan tekanan mental yang disebabkan oleh kerugian finansial menghasilkan gangguan konsentrasi yang signifikan di kelas, membuat materi pelajaran sulit dipahami dan diingat.</p>
                    <p>Akibatnya, nilai ujian dan tugas menurun, tingkat kehadiran berkurang, dan pada akhirnya, mahasiswa berisiko gagal dalam mata kuliah atau bahkan putus sekolah (DO). Perjudian online secara efektif mengganggu disiplin diri dan komitmen terhadap pendidikan, menggantikan tujuan jangka panjang dengan sensasi instan dan harapan palsu untuk keuntungan finansial yang cepat.</p>
                    <p>Penurunan capaian akademis merupakan konsekuensi serius yang tak terhindarkan bagi pelajar atau mahasiswa yang terjerat kecanduan judi online. Aktivitas perjudian yang adiktif menuntut alokasi waktu dan energi kognitif yang intens, secara progresif menggantikan prioritas studi dan kewajiban akademis. Perhatian dan fokus yang seharusnya dicurahkan pada proses pembelajaran, penyelesaian tugas, atau persiapan ujian, kini dialihkan untuk memantau taruhan atau mencari modal tambahan.</p>
            
                </div>
            </div>
        
        </div>
    </section>


    <footer>
            <div class="footer-copyright">
                <p>&copy; 2025 Pencegahan Judol Sedari Dini</p>
            </div>
    </footer>


     
 
<script src="{{ asset('assets/script.js') }}"></script>
<script>
    window.ChatWidgetConfig = {
        webhook: {
            url: 'https://aai.digihome.co.id/webhook/595b5c4f-8762-4a3e-91c6-1ba410e31b7d/chat',
            route: 'general'
        },
        branding: {
            logo: '',
            name: 'Judoidant',
            welcomeText: 'Halo bro/sis,',
            responseTimeText: 'Nongkrong dan bahas seputar judi online pada remaja yuk!👋'
        },
        style: {
            primaryColor: '#a3b4ff',
            secondaryColor: '#4497f7ff',
            position: 'right',
            backgroundColor: '#ffffff',
            fontColor: '#0d9ecaff'
        }
    };

    const script = document.createElement('script');
    script.src = "{{ asset('assets/chat.js') }}";
    document.body.appendChild(script);
</script>
</body>
</html>