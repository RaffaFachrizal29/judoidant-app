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
                <li><a href="#edukasi">Edukasi</a></li>
                <li><a href="#ai">Assisten AI</a></li>
                <li><a href="#lapor">Lapor</a></li>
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
                <a href="#edukasi">Edukasi</a>
                <a href="#ai">Assisten AI</a>
                <a href="#lapor">Lapor</a>
                <a href="{{route('about')}}">Tentang Kami</a>
        </div>
    </header>
    <section class="about">
        <h2 class="section-title">Tentang Kami</h2>
        <div class="contact-container">
            <div class="contact-info glass">
                <p>JudoIdant adalah sebuah inisiatif yang bertujuan untuk meningkatkan kesadaran tentang bahaya judi online dan memberikan edukasi kepada masyarakat, terutama generasi muda, agar terhindar dari dampak negatifnya. Kami percaya bahwa pencegahan adalah langkah terbaik untuk melindungi individu dan komunitas dari risiko yang ditimbulkan oleh praktik judi online.</p>
            </div>
            <div class="contact-info glass">
                <p>Melalui platform ini, kami menyediakan berbagai sumber daya edukatif, termasuk artikel, panduan, dan alat interaktif yang dirancang untuk membantu pengguna memahami konsekuensi dari keterlibatan dalam judi online. Selain itu, kami juga menawarkan layanan asisten AI yang dapat memberikan informasi dan dukungan secara real-time.</p>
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