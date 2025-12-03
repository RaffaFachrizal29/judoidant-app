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
                        <h3>Judi Memiliki Banyak Sisi Negatif</h3>
                        <div class="feature-visual">
                            <img src="{{ asset('/images/judi.png') }}" alt="Bahaya Judi Online">
                        </div>
                    
                </div>

                </div>
                <div class="glass feature-content">
                    <p>Judi online secara keseluruhan merupakan aktivitas yang memiliki sisi negatif multidimensional karena mampu merusak hampir setiap aspek kehidupan individu yang terlibat di dalamnya. Dampak destruktifnya dimulai dari level personal berupa kehilangan kontrol diri dan kerusakan kesehatan mental (seperti depresi dan kecemasan), yang kemudian meluas ke level sosial dan ekonomi. Secara finansial, kerugian yang ditimbulkan seringkali memicu kebangkrutan dan utang yang masif, memaksa individu mengambil tindakan tidak etis atau kriminal untuk membiayai kebiasaan tersebut.</p>
                    <p>Di ranah pendidikan dan karier, judi online menyebabkan penurunan drastis pada produktivitas dan prestasi akademik karena waktu dan energi dialihkan sepenuhnya ke aktivitas taruhan. Puncaknya, perilaku adiktif ini merusak struktur sosial, menimbulkan isolasi, konflik keluarga, dan kehancuran kepercayaan, membentuk lingkaran setan yang memerlukan intervensi serius untuk diputus.</p>
                    <p>Sisi negatif judi online juga mencakup peningkatan signifikan terhadap risiko keterlibatan dalam tindakan kriminal dan masalah hukum. Kehilangan kontrol finansial yang parah dan tekanan untuk melunasi utang yang menumpuk seringkali mendorong individu yang kecanduan untuk melampaui batas etika dan hukum.</p>
                    <p>Tindakan kriminalitas yang dilakukan dapat beragam, mulai dari penipuan digital, penggelapan dana perusahaan, hingga pencurian dari orang terdekat, semua bertujuan untuk mendapatkan modal cepat guna berjudi atau menutupi kerugian. Konsekuensi dari tindakan ini tidak hanya menghancurkan reputasi sosial dan moral, tetapi juga berpotensi besar menyeret pelaku ke ranah hukum, berujung pada penahanan, denda, hingga hukuman penjara, yang secara definitif merenggut kebebasan dan masa depan individu tersebut.</p>
                    <p>Selain merusak kondisi finansial individu, judi online juga memberikan dampak negatif yang signifikan terhadap struktur ekonomi rumah tangga dan sosial makro. Ketika seseorang menjadi pecandu, sumber daya finansial keluarga (termasuk tabungan dan aset) terkuras habis, mengakibatkan ketidakstabilan ekonomi domestik dan peningkatan angka kemiskinan keluarga. Di tingkat yang lebih luas, penyalahgunaan utang yang melibatkan pinjaman ilegal (pinjaman online ilegal) untuk membiayai judi dapat menimbulkan gejolak sosial dan ekonomi.</p>
                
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