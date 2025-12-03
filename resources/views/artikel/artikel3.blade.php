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
                        <h3>Pola Pikir "Cepat Kaya"</h3>
                        <!-- <p>Otakmu diciptakan untuk jadi pemenang, bukan pecundang slot. Judi online didesain agar kamu selalu kalah! Mereka untung, kamu buntung. Jangan mau dijadikan ATM berjalan. Uang jajan habis buat top-up? No way!</p> -->
                        <div class="feature-visual">
                            <img src="{{ asset('/images/judi.png') }}" alt="Bahaya Judi Online">
                    </div>
                    
                </div>

                </div>
                <div class="glass feature-content">
                    <p>Judi online sering menanamkan pola pikir “cepat kaya” karena menawarkan ilusi bahwa uang dapat diperoleh dalam hitungan detik tanpa kerja keras. Tampilan kemenangan besar, bonus, dan testimoni palsu membuat pemain percaya bahwa peluang sukses tinggi dan mudah diraih. Padahal, permainan judi dirancang untuk menguntungkan operator, bukan pemain. Sensasi menang sekali atau dua kali justru memperkuat keyakinan keliru bahwa keberuntungan bisa terus datang, sehingga pemain semakin terjebak dalam harapan semu untuk mendapatkan kekayaan instan.</p>
                    <p>Pola pikir “cepat kaya” ini membuat seseorang mengabaikan logika dan perencanaan finansial yang sehat. Alih-alih mengelola uang secara bijak, pemain justru mempertaruhkan lebih banyak modal demi mengejar kemenangan berikutnya. Ketika kalah, mereka cenderung menambah deposit karena yakin “sebentar lagi pasti menang”. Keyakinan ini memicu perilaku impulsif, mengaburkan risiko, dan membuat seseorang mengambil keputusan keuangan yang merugikan. Akibatnya, kerugian kecil berubah menjadi kerugian besar yang sulit dikendalikan.</p> 
                    <p>Dalam jangka panjang, pola pikir ini dapat merusak mental dan masa depan finansial individu. Mereka yang terus mengejar kekayaan instan sering kali terjebak dalam lingkaran kecanduan, utang, dan stres berkepanjangan. Harapan cepat kaya yang terus dipupuk oleh judi online membuat seseorang menjauh dari cara memperoleh penghasilan yang stabil dan realistis, seperti bekerja, berusaha, atau mengembangkan keterampilan. Alih-alih menjadi jalan pintas menuju kemakmuran, pola pikir “cepat kaya” justru menyeret banyak orang menuju kesulitan yang lebih dalam.</p>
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