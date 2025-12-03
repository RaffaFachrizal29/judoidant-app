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
                <li><a href="{{ route('home') }}#edukasi">Edukasi</a></li>
                <li><a href="{{ route('home') }}#ai">Asisten AI</a></li>
                <li><a href="{{ route('home') }}#lapor">Lapor</a></li>
                <li><a href="{{route('about')}}">Tentang Kami</a></li>
        </div>
    </header>
    <section class="edukasi" id="edukasi">
        <div class="edukasi-container">
            <!-- <h2 class="section-title">Bukan Cuan, Tapi Cuma Khayalan</h2> -->
            <div class="diagonal-grid">
                <div class="feature-row:nth-child(1)">
                    <div class="glass feature-content">
                        <h3>Kecemasan, Depresi, dan Stress</h3>
                        <div class="feature-visual">
                                <img src="{{ asset('/images/judi.png') }}" alt="Bahaya Judi Online">

                    </div>
                    
                </div>

                </div>
                <div class="glass feature-content">
                    <p>Judi online dapat memberikan dampak negatif yang signifikan pada remaja, termasuk masalah kesehatan mental, penurunan prestasi akademik, dan gangguan hubungan sosial. Remaja yang terlibat dalam judi online seringkali mengalami stres, kecemasan, dan depresi akibat kerugian finansial yang mereka alami. Selain itu, waktu yang dihabiskan untuk berjudi dapat mengganggu fokus mereka pada pendidikan, yang berdampak pada penurunan prestasi akademik. Hubungan dengan keluarga dan teman-teman juga dapat terganggu karena kecanduan judi, yang menyebabkan isolasi sosial dan kesulitan dalam berinteraksi dengan orang lain.</p>
                    <p>Judi online sering memicu kecemasan karena sifat permainannya yang cepat, tidak terduga, dan membuat pemain terus berada dalam kondisi tegang. Setiap putaran permainan menciptakan ketidakpastian yang memancing adrenalin, sementara kekalahan mendorong keinginan untuk mengejar kembali uang yang hilang. Siklus menang–kalah yang berlangsung terus-menerus ini membuat otak berada dalam kondisi siaga tinggi, sehingga muncul rasa gelisah, khawatir, dan takut kehilangan lebih banyak uang. Bahkan ketika tidak bermain, pikiran tentang hasil permainan, saldo yang menipis, atau keinginan untuk mencoba “satu putaran lagi” dapat memicu kecemasan yang menetap.</p>
                    <p>Dalam jangka panjang, kecemasan akibat judi online bisa berkembang menjadi gangguan yang lebih serius. Banyak pemain mengalami sulit tidur, fokus menurun, dan rasa tidak tenang yang mengganggu pekerjaan maupun hubungan sosial. Kondisi finansial yang memburuk karena kerugian atau utang juga memperkuat tekanan mental, membuat penderita merasa terjebak dan tidak mampu keluar dari kebiasaan tersebut. Akumulasi stres ini dapat memicu depresi, ledakan emosi, hingga isolasi diri, menjadikan kecemasan bukan sekadar efek samping, tetapi bagian dari lingkaran adiktif yang merusak kualitas hidup secara keseluruhan.</p>
                    <p>Kecanduan judi online menciptakan kondisi mental yang sangat rentan, memicu munculnya trinitas gangguan mental yang terdiri dari kecemasan, depresi, dan stres. Stres kronis muncul akibat tekanan terus-menerus dari kerugian finansial, upaya berbohong, dan upaya gagal untuk berhenti berjudi. Stres ini kemudian berkembang menjadi kecemasan berlebihan (anxiety) yang ditandai dengan rasa khawatir yang intens, ketegangan fisik, dan ketakutan yang tidak rasional mengenai masa depan dan konsekuensi utang.</p>
                    <p>Ketika situasi ini berlanjut tanpa penyelesaian, rasa bersalah yang mendalam, penyesalan, dan perasaan putus asa atas kehilangan yang terjadi secara kumulatif, berujung pada kondisi depresi klinis. Depresi ini ditandai dengan hilangnya minat pada kehidupan, energi yang rendah, dan dalam kasus terburuk, munculnya pemikiran untuk bunuh diri, menjadikan judi online sebagai faktor pemicu utama bagi kerusakan psikologis yang parah dan kompleks.</p>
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