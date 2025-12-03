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
                        <h3>Menjauh dari Lingkungan Sosial</h3>
                        <div class="feature-visual">
                            <img src="{{ asset('/images/judi.png') }}" alt="Bahaya Judi Online">
                        </div>
                    
                </div>

                </div>
                <div class="glass feature-content">
                    <p>Dampak signifikan dari kecanduan judi online adalah isolasi sosial dan putusnya hubungan seseorang dengan lingkungan sosialnya. Ketika perjudian mengambil alih kehidupan, waktu dan energi individu secara masif terserap oleh aktivitas bermain, menyebabkan mereka mengabaikan interaksi tatap muka dan kewajiban sosial yang sebelumnya penting, seperti pertemuan keluarga, acara pertemanan, atau partisipasi komunitas.</p>
                    <p>Individu yang kecanduan sering kali mulai berbohong mengenai aktivitas mereka dan menarik diri dari lingkaran sosial untuk menyembunyikan masalah judinya dan menghindari kritik. Selain itu, tekanan finansial yang ditimbulkan oleh kerugian judi dapat menciptakan konflik serius dengan pasangan, keluarga, dan teman-teman, terutama saat mereka harus menanggung utang atau dampak buruk lainnya, yang pada akhirnya merusak kepercayaan dan mendorong pengucilan oleh orang-orang terdekat.</p>
                    <p>Lingkaran setan isolasi ini semakin parah karena individu yang kecanduan mungkin hanya mencari hubungan dengan sesama penjudi, semakin jauh dari lingkungan sosial yang sehat, sehingga memperburuk kesehatan mental mereka, dan sulit untuk mendapatkan dukungan yang dibutuhkan untuk berhenti.</p>
                    <p>Kecanduan judi online secara langsung dan mendalam merusak kesehatan mental individu, menciptakan siklus penderitaan psikologis yang sulit diputus. Tekanan konstan dari kerugian finansial yang menumpuk dan upaya terus-menerus untuk menyembunyikan kebiasaan ini memicu tingkat stres dan kecemasan yang tinggi. Ketika janji untuk berhenti terus dilanggar, muncul perasaan bersalah, malu, dan putus asa yang mendalam, seringkali berujung pada depresi klinis. Individu yang kecanduan mungkin mengalami gangguan tidur, perubahan mood yang drastis, dan hilangnya minat pada kegiatan yang sebelumnya dinikmati (anhedonia).</p>
                    <p>Dalam kasus terburuk, keputusasaan ekstrem akibat kehancuran finansial dan sosial dapat meningkatkan risiko ideasi dan percobaan bunuh diri, menjadikan adiksi judi online sebagai masalah kesehatan masyarakat yang memerlukan intervensi psikologis dan psikiatris segera.</p>
                    <p>Kurangnya tidur akibat begadang untuk berjudi dan tingkat stres yang tinggi secara langsung menurunkan konsentrasi, daya ingat, dan kemampuan pengambilan keputusan yang efektif. Akibatnya, mereka sering terlambat, mangkir dari tanggung jawab, melakukan kesalahan, atau gagal mencapai target akademik maupun profesional, yang pada akhirnya dapat berujung pada peringatan, pemutusan hubungan kerja (PHK), atau kegagalan studi, semakin memperburuk krisis finansial dan mental yang mereka hadapi.</p>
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