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
                        <h3>Masalah Finansial</h3>
                        <div class="feature-visual">
                            \<img src="{{ asset('/images/judi.png') }}" alt="Bahaya Judi Online">
                        </div>
                    
                </div>

                </div>
                <div class="glass feature-content">
                    <p>Salah satu dampak negatif yang paling cepat terasa dan paling merusak dari judi online adalah kehancuran finansial. Kecanduan ini memicu perilaku judi kompulsif di mana individu terus menerus memasukkan uang, didorong oleh ilusi untuk "mengejar" kerugian yang sudah terjadi (chasing losses). Secara progresif, ini menyebabkan pengurasan tabungan, penjualan aset berharga, dan yang paling parah, akumulasi utang yang masif.</p>
                    <p>Pecandu seringkali terpaksa mengambil pinjaman dari berbagai sumber, termasuk pinjaman ilegal berbunga tinggi, untuk membiayai kebiasaan atau menutupi utang sebelumnya. Kondisi ini membawa rumah tangga ke ambang kebangkrutan, menimbulkan tekanan ekonomi yang ekstrem, serta memicu konflik keluarga yang tak terhindarkan terkait pengelolaan sumber daya keuangan yang telah hancur.</p>
                    <p>Masalah finansial akibat judi online seringkali diperparah oleh siklus utang yang tak terhindarkan. Setelah kehabisan dana pribadi, dorongan kompulsif untuk berjudi atau "mengejar" kerugian mendorong individu untuk mencari modal dari berbagai sumber, termasuk pinjaman online (pinjol) berbunga tinggi atau bahkan pinjaman dari rentenir. Keputusan ini, yang didorong oleh harapan palsu untuk memenangkan kembali kerugian (chasing losses), justru mempercepat laju kehancuran finansial.</p>
                    <p>Ketika individu gagal memenuhi kewajiban pembayaran, mereka dihadapkan pada teror dan intimidasi dari penagih utang (debt collector), yang tidak hanya menimbulkan tekanan psikologis dan stres ekstrem, tetapi juga memperluas masalah finansial menjadi masalah keamanan pribadi dan ancaman sosial. Jeratan utang ini menjadi rantai yang mengikat individu dan keluarganya dalam kondisi finansial yang kian sulit untuk dipulihkan.</p>
                    <p>Perilaku ini secara efektif menghancurkan upaya perencanaan keuangan bertahun-tahun dan merampas kesempatan untuk mencapai kemandirian finansial di kemudian hari. Selain itu, catatan buruk utang yang disebabkan oleh kebiasaan judi dapat menghambat akses individu terhadap kredit legal di masa depan, semakin membatasi kemampuan mereka untuk membangun kembali modal dan mencapai keamanan finansial, menciptakan kerentanan ekonomi yang berlangsung lintas generasi.</p>
            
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