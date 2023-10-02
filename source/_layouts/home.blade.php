<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="canonical" href="https://marijnboezen.nl/" />
    <meta name="description" content="Gespecialiseerd in minimalistische authentieke content creatie & branding voor holistische ondernemers.">
    <title>{{ $page->title }} - Social Media Marketeer uit Amsterdam</title>
    <link rel="stylesheet" href="{{ mix('css/main.css', 'assets/build') }}">
    <script defer src="{{ mix('js/main.js', 'assets/build') }}"></script>
    
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon-16x16.png">
    <link rel="manifest" href="/assets/site.webmanifest">
    <link rel="mask-icon" href="/assets/safari-pinned-tab.svg">
    <meta name="msapplication-TileColor" content="#404040">
    <meta name="theme-color" content="#ffffff">
    
    @if ($page->production == true)
    <script src="https://cdn.usefathom.com/script.js" data-site="JRDARFHX" defer></script>
    @endif
    
    <script type="application/ld+json">
        {
            "@context": "https://schema.org/",
            "@type": "WebSite",
            "name": "Marijn Boezen",
            "url": "https://marijnboezen.nl/",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "{search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
    </script>
</head>
<body class="bg-creme text-textGray relative">
    <div class="relative overflow-hidden bg-auto bg-no-repeat bg-cover bg-center" style="background-image: url('https://res.cloudinary.com/drentmedia/image/upload/f_auto,q_auto/xenypzz4zm8wssh3hibe')" data-aos="zoom-out" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
        <nav class="flex flex-col max-w-7xl mx-auto items-center justify-between px-6 py-4 relative text-white">
            
            <div class="flex space-x-8 md:space-x-24 text-md font-roxborough uppercase py-6">
                <a href="/services" class="hover:underline">
                    Services
                </a>
                <a href="/about" class="hover:underline">
                    About
                </a>
                <a href="/contact" class="hover:underline">
                    Contact
                </a>
            </div>
        </nav>
        
        <div class="w-full h-screen overflow-hidden content-center mx-auto">
            <h1 class="text-6xl md:text-[130px] text-[#e4e3e1] font-afrah font-thin tracking-widest text-center uppercase pt-64" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">Marijn Boezen</h1>
            <h2 class="text-center text-[#e4e3e1] uppercase text-2xl mt-12 max-w-4xl font-thin mx-auto" data-aos="fade-up" data-aos-delay="250" data-aos-duration="1000">Specialized in minimalistic authentic content creation & branding for holistic entrepreneurs</h2>
        </div>
    </div>
    
    @yield('body')
    
    <footer class="mx-auto py-12 bg-lightCreme">
        <div class="flex justify-center text-center">
            <div>
                <p class="font-cormorant uppercase text-xl">Let's Connect</p>
                <p class="font-roxborough mt-2 text-xs">marijnboezen@gmail.com</p>
                <a class="font-roxborough text-xs" href="https://instagram.com/marijnboezen" target="_blank">Instagram</a>
                <p class="font-roxborough mt-6 text-xs">© Marijn Boezen, 2023</p>
            </div>
        </div>
    </footer>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ mix('js/main.js', 'assets/build') }}"></script>
</body>
</html>
