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
            <!-- <h2 class="section-title">Bukan Cuan, Tapi Cuma Khayalan</h2> -->
            <div class="diagonal-grid">
                <div class="feature-row:nth-child(1)">
                    <div class="glass feature-content">
                        <h3>Kehilangan Kontrol Diri</h3>
                        <div class="feature-visual">
                            <img src="{{ asset('/images/judi.png') }}" alt="Bahaya Judi Online">
                    </div>
                    
                </div>

                </div>
                <div class="glass feature-content">
                    <p>Kehilangan kontrol diri adalah inti dari masalah kecanduan judi online, menggambarkan kondisi di mana seorang individu tidak lagi mampu menghentikan atau membatasi dorongan untuk berjudi, meskipun menyadari dampak negatif yang ditimbulkannya. Kondisi ini bermanifestasi dalam berbagai aspek kehidupan, dimulai dari kehilangan kendali finansial yang ditandai dengan peningkatan taruhan secara kompulsif (chasing losses), pengabaian kebutuhan hidup sehari-hari, hingga terjerat utang besar.</p>
                    <p>Pemain yang kecanduan merasa perlu untuk terus menaikkan jumlah taruhan (atau durasi bermain) untuk mendapatkan sensasi kepuasan yang sama. Ini berujung pada kerugian finansial yang semakin besar.</p>
                    <p>Mereka mulai menggunakan uang yang dialokasikan untuk kebutuhan penting (seperti tagihan, pendidikan, atau kebutuhan sehari-hari) untuk berjudi.</p> 
                    <p>Kehilangan kontrol ini seringkali memicu utang yang menumpuk, bahkan sampai menjual harta benda atau melakukan tindakan kriminal (mencuri, menipu) untuk membiayai kebiasaan judinya</p>
                    <p>Otak menjadi terbiasa dengan lonjakan dopamin (hormon senang) yang didapatkan saat berjudi. Aktivitas lain terasa membosankan, dan berjudi menjadi pelarian utama dari stres atau masalah.</p>
                    <p>Kerugian finansial, konflik sosial, dan rasa bersalah yang berkelanjutan akibat kehilangan kontrol diri memicu gangguan mental seperti kecemasan berlebihan, depresi, dan stres kronis.</p>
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