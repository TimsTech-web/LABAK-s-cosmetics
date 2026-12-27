<?php
$currentYear = date('Y');
require_once __DIR__ . '/lib.php';
$store = store_read();

function youtube_embed_url(string $url): ?string {
    $parts = parse_url($url);
    $host = strtolower($parts['host'] ?? '');
    $id = null;
    if (str_contains($host, 'youtu.be')) {
        $id = trim($parts['path'] ?? '', '/');
    } elseif (str_contains($host, 'youtube.com')) {
        parse_str($parts['query'] ?? '', $query);
        $id = $query['v'] ?? null;
        if (!$id && preg_match('~/embed/([A-Za-z0-9_-]+)~', $parts['path'] ?? '', $matches)) {
            $id = $matches[1];
        }
    }
    return $id ? 'https://www.youtube-nocookie.com/embed/' . preg_replace('/[^A-Za-z0-9_-]/', '', $id) : null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labak's Fabrics & Cosmetics | Luxury & Beauty</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- Custom Configuration for Colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        labak: {
                            gold: '#D4AF37',
                            dark: '#1A1A1A',
                            cream: '#F9F5F0',
                            emerald: '#064E3B',
                            rose: '#BE185D'
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['"Lato"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Styles for Animations */
        body {
            font-family: 'Lato', sans-serif;
            background-color: #F9F5F0;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, .brand-font {
            font-family: 'Playfair Display', serif;
        }

        /* Loader Animation */
        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #1A1A1A;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.8s ease-out, visibility 0.8s;
        }
        
        .loader-content {
            text-align: center;
            color: #D4AF37;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(212, 175, 55, 0.3);
            border-radius: 50%;
            border-top-color: #D4AF37;
            animation: spin 1s ease-in-out infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Slideshow Transitions */
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            background-size: cover;
            background-position: center;
        }

        .slide.active {
            opacity: 1;
        }

        /* Cart Drawer */
        #cart-drawer {
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        
        #cart-drawer.open {
            transform: translateX(0);
        }

        /* Scroll Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #D4AF37; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #b5952f; 
        }
    </style>
</head>
<body class="text-gray-800">

    <!-- Loading Screen -->
    <div id="loader">
        <div class="loader-content">
            <div class="spinner"></div>
            <h1 class="text-3xl md:text-4xl font-serif tracking-wider mb-2">LABAK'S</h1>
            <p class="text-sm tracking-[0.3em] uppercase">Fabrics & Cosmetics</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-transparent text-white py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <!-- Logo -->
            <a href="#" class="text-2xl md:text-3xl font-serif font-bold tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-gem text-labak-gold"></i>
                <span>LABAK'S</span>
                <span style="color: #b5952f; font-size: 0.8rem;">Fabrics & Cosmetics Store</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8 font-medium tracking-wide text-sm uppercase">
                <a href="#home" class="hover:text-labak-gold transition-colors">Home</a>
                <a href="#about" class="hover:text-labak-gold transition-colors">About</a>
                <a href="#services" class="hover:text-labak-gold transition-colors">Services</a>
                <a href="#products" class="hover:text-labak-gold transition-colors">Products</a>
                <a href="auth.php" class="hover:text-labak-gold transition-colors"><i class="fa-solid fa-user mr-1"></i><?= is_logged_in() ? esc($_SESSION['user']['name']) : 'Account' ?></a>
                <button onclick="toggleCart()" class="relative hover:text-labak-gold transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-bag-shopping text-lg"></i>
                    <span id="cart-count" class="absolute -top-2 -right-2 bg-labak-gold text-black text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">0</span>
                </button>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-2xl focus:outline-none" onclick="toggleMobileMenu()">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-black/95 absolute w-full left-0 top-full border-t border-gray-800">
            <div class="flex flex-col p-6 space-y-4 text-center">
                <a href="#home" onclick="toggleMobileMenu()" class="hover:text-labak-gold py-2">Home</a>
                <a href="#about" onclick="toggleMobileMenu()" class="hover:text-labak-gold py-2">About</a>
                <a href="#services" onclick="toggleMobileMenu()" class="hover:text-labak-gold py-2">Services</a>
                <a href="#products" onclick="toggleMobileMenu()" class="hover:text-labak-gold py-2">Products</a>
                <a href="auth.php" onclick="toggleMobileMenu()" class="hover:text-labak-gold py-2">Account</a>
                <button onclick="toggleCart(); toggleMobileMenu()" class="hover:text-labak-gold py-2 flex justify-center items-center gap-2">
                    Cart (<span id="mobile-cart-count">0</span>)
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section (Slideshow) -->
    <section id="home" class="relative h-screen w-full overflow-hidden">
        <!-- Slides -->
        <div class="slide active" style="background-image: url('image/introducion.jpg');">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="absolute inset-0 flex flex-col justify-center items-center text-center text-white px-4">
                <h2 class="text-xl md:text-2xl tracking-[0.4em] uppercase mb-4 text-labak-gold animate-fade-in-up">Premium Collection</h2>
                <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6 leading-tight">Elegance Woven <br> Into Every Thread</h1>
                <a href="#products" class="bg-labak-gold text-black px-8 py-3 rounded-full font-bold hover:bg-white transition-all duration-300 transform hover:scale-105">Shop Fabrics</a>
            </div>
        </div>
        
        <div class="slide" style="background-image: url('image/cosmetics.jpg');">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="absolute inset-0 flex flex-col justify-center items-center text-center text-white px-4">
                <h2 class="text-xl md:text-2xl tracking-[0.4em] uppercase mb-4 text-labak-rose animate-fade-in-up">Beauty Essentials</h2>
                <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6 leading-tight">Radiate Confidence <br> With Labak's</h1>
                <a href="#products" class="bg-labak-rose text-white px-8 py-3 rounded-full font-bold hover:bg-white hover:text-labak-rose transition-all duration-300 transform hover:scale-105">Shop Cosmetics</a>
            </div>
        </div>

        <div class="slide" style="background-image: url('image/SKINCARE.jpg');">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="absolute inset-0 flex flex-col justify-center items-center text-center text-white px-4">
                <h2 class="text-xl md:text-2xl tracking-[0.4em] uppercase mb-4 text-labak-gold animate-fade-in-up">New Arrivals</h2>
                <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6 leading-tight">Discover The <br> Latest Trends</h1>
                <a href="#products" class="bg-white text-black px-8 py-3 rounded-full font-bold hover:bg-labak-gold transition-all duration-300 transform hover:scale-105">View Collection</a>
            </div>
        </div>

        <!-- Slide Indicators -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex space-x-3 z-10">
            <button class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all slide-dot active" onclick="goToSlide(0)"></button>
            <button class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all slide-dot" onclick="goToSlide(1)"></button>
            <button class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all slide-dot" onclick="goToSlide(2)"></button>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 md:py-32 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="w-full md:w-1/2 reveal">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=2071&auto=format&fit=crop" alt="About Labak's" class="rounded-lg shadow-2xl w-full object-cover h-[500px]">
                        <div class="absolute -bottom-6 -right-6 bg-labak-gold p-6 rounded-lg shadow-xl hidden md:block">
                            <p class="text-4xl font-serif font-bold text-black">10+</p>
                            <p class="text-sm uppercase tracking-wider text-black font-bold">Years of Excellence</p>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-1/2 reveal">
                    <h3 class="text-labak-gold font-bold tracking-widest uppercase mb-2">Our Story</h3>
                    <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 mb-6">Redefining Luxury & Beauty</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        At Labak's Fabrics & Cosmetics, we believe that true beauty comes from confidence and quality. Founded with a passion for exquisite textiles and premium skincare, we curate the finest materials from around the globe.
                    </p>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Whether you are looking for the perfect Ankara print for a special occasion or a skincare routine that truly works, Labak's is your destination for sophistication and style.
                    </p>
                    <div class="flex gap-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-labak-emerald"></i>
                            <span class="font-medium">Premium Quality</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-labak-emerald"></i>
                            <span class="font-medium">Authentic Products</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-labak-cream">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <h3 class="text-labak-gold font-bold tracking-widest uppercase mb-2">What We Offer</h3>
                <h2 class="text-4xl font-serif font-bold text-gray-900">Our Premium Services</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group reveal">
                    <div class="w-16 h-16 bg-labak-cream rounded-full flex items-center justify-center mb-6 group-hover:bg-labak-gold transition-colors">
                        <i class="fa-solid fa-scissors text-2xl text-labak-emerald group-hover:text-white"></i>
                    </div>
                    <h3 class="text-2xl font-serif font-bold mb-4">Custom Tailoring</h3>
                    <p class="text-gray-600">Expert tailoring services to turn our premium fabrics into perfectly fitted outfits for any occasion.</p>
                </div>

                <!-- Service 2 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group reveal">
                    <div class="w-16 h-16 bg-labak-cream rounded-full flex items-center justify-center mb-6 group-hover:bg-labak-gold transition-colors">
                        <i class="fa-solid fa-spa text-2xl text-labak-emerald group-hover:text-white"></i>
                    </div>
                    <h3 class="text-2xl font-serif font-bold mb-4">Beauty Consultation</h3>
                    <p class="text-gray-600">Personalized skincare and makeup consultations to help you find the perfect products for your skin type.</p>
                </div>

                <!-- Service 3 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group reveal">
                    <div class="w-16 h-16 bg-labak-cream rounded-full flex items-center justify-center mb-6 group-hover:bg-labak-gold transition-colors">
                        <i class="fa-solid fa-truck-fast text-2xl text-labak-emerald group-hover:text-white"></i>
                    </div>
                    <h3 class="text-2xl font-serif font-bold mb-4">Worldwide Delivery</h3>
                    <p class="text-gray-600">Fast, secure, and reliable shipping to your doorstep, no matter where you are in the world.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 reveal">
                <div>
                    <h3 class="text-labak-gold font-bold tracking-widest uppercase mb-2">Shop Now</h3>
                    <h2 class="text-4xl font-serif font-bold text-gray-900">Featured Collections</h2>
                </div>
                
                <!-- Filter Buttons -->
                <div class="flex space-x-4 mt-6 md:mt-0">
                    <button onclick="filterProducts('all')" class="filter-btn active px-6 py-2 rounded-full border border-labak-gold bg-labak-gold text-black font-bold transition-all">All</button>
                    <button onclick="filterProducts('fabric')" class="filter-btn px-6 py-2 rounded-full border border-gray-300 text-gray-600 hover:border-labak-gold hover:text-labak-gold transition-all">Fabrics</button>
                    <button onclick="filterProducts('cosmetic')" class="filter-btn px-6 py-2 rounded-full border border-gray-300 text-gray-600 hover:border-labak-gold hover:text-labak-gold transition-all">Cosmetics</button>
                </div>
            </div>

            <!-- Product Grid -->
            <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Products injected via JS -->
            </div>
        </div>
    </section>

    <!-- Product Usage Education -->
    <section id="education" class="py-20 bg-labak-cream">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                <h3 class="text-labak-gold font-bold tracking-widest uppercase mb-2">Learn & Glow</h3>
                <h2 class="text-4xl font-serif font-bold text-gray-900">Product Usage Guides</h2>
                <p class="text-gray-600 mt-4">Aesthetic, easy-to-follow videos for a confident beauty routine.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php if (!empty($store['videos'])): ?>
                    <?php foreach ($store['videos'] as $video): ?>
                        <article class="bg-white rounded-xl overflow-hidden shadow-lg reveal">
                            <?php $embed = youtube_embed_url((string) $video['url']); ?>
                            <?php if ($embed): ?>
                                <iframe class="w-full aspect-video" src="<?= esc($embed) ?>" title="<?= esc($video['title']) ?>" allowfullscreen></iframe>
                            <?php elseif (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', (string) $video['url'])): ?>
                                <video class="w-full aspect-video bg-black" controls poster="<?= esc((string) ($video['poster'] ?? '')) ?>"><source src="<?= esc($video['url']) ?>"></video>
                            <?php else: ?>
                                <a href="<?= esc($video['url']) ?>" target="_blank" rel="noopener" class="block">
                                    <img src="<?= esc((string) ($video['poster'] ?: 'image/cosmetics.jpg')) ?>" class="w-full aspect-video object-cover">
                                </a>
                            <?php endif; ?>
                            <div class="p-5"><h3 class="font-serif text-xl font-bold"><?= esc($video['title']) ?></h3></div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ([['Skin care preparation','image/skinCare-Cetaphil.jpg'],['Building a beauty routine','image/skincare-GoldenGlow.jpg'],['Fabric care essentials','image/fabric01.jpg']] as $guide): ?>
                        <article class="bg-white rounded-xl overflow-hidden shadow-lg reveal">
                            <img src="<?= esc($guide[1]) ?>" alt="<?= esc($guide[0]) ?>" class="w-full h-64 object-cover">
                            <div class="p-5"><h3 class="font-serif text-xl font-bold"><?= esc($guide[0]) ?></h3><p class="text-gray-500 mt-2">Admin can add a usage video for this guide.</p></div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-labak-dark text-white pt-20 pb-10">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <!-- Brand -->
                <div>
                    <a href="#" class="text-3xl font-serif font-bold tracking-wider flex items-center gap-2 mb-6">
                        <i class="fa-solid fa-gem text-labak-gold"></i>
                        <span>LABAK'S</span>
                    </a>
                    <p class="text-gray-400 mb-6">Your premier destination for luxury fabrics and high-end cosmetics. Elevate your style with us.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-labak-gold hover:text-black transition-all"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-labak-gold hover:text-black transition-all"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-labak-gold hover:text-black transition-all"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="text-lg font-bold mb-6 text-labak-gold">Quick Links</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#home" class="hover:text-white transition-colors">Home</a></li>
                        <li><a href="#about" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#services" class="hover:text-white transition-colors">Services</a></li>
                        <li><a href="#products" class="hover:text-white transition-colors">Products</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-bold mb-6 text-labak-gold">Contact Us</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-start gap-3"><i class="fa-solid fa-location-dot mt-1"></i> 123 Fashion Avenue, Lagos, Nigeria</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-phone"></i> +234 808 682 6007</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-envelope"></i> hello@labaks.com</li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h4 class="text-lg font-bold mb-6 text-labak-gold">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Subscribe to get updates on our latest offers.</p>
                    <form onsubmit="event.preventDefault(); alert('Thank you for subscribing!');" class="flex flex-col gap-3">
                        <input type="email" placeholder="Your Email Address" class="bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded focus:outline-none focus:border-labak-gold">
                        <button type="submit" class="bg-labak-gold text-black font-bold px-4 py-3 rounded hover:bg-white transition-colors">Subscribe</button>
                    </form>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; <?php echo htmlspecialchars($currentYear); ?> Labak's Fabrics & Cosmetics. All rights reserved.</p>Designed by TimsTech
            </div>
        </div>
    </footer>

    <!-- Cart Drawer -->
    <div id="cart-overlay" onclick="toggleCart()" class="fixed inset-0 bg-black/50 z-[60] hidden transition-opacity duration-300 opacity-0"></div>
    <div id="cart-drawer" class="fixed top-0 right-0 h-full w-full md:w-[450px] bg-white z-[70] shadow-2xl flex flex-col">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-labak-cream">
            <h2 class="text-2xl font-serif font-bold text-gray-900">Your Cart</h2>
            <button onclick="toggleCart()" class="text-gray-500 hover:text-red-500 transition-colors text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-6">
            <!-- Cart items injected here -->
            <div class="flex flex-col items-center justify-center h-full text-gray-400">
                <i class="fa-solid fa-basket-shopping text-4xl mb-3"></i>
                <p>Your cart is empty</p>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50">
            <div class="flex justify-between items-center mb-4 text-lg font-bold">
                <span>Total</span>
                <span id="cart-total">₦0.00</span>
            </div>
            <button onclick="checkoutWhatsApp()" class="w-full bg-green-600 text-white py-4 rounded-lg font-bold text-lg hover:bg-green-700 transition-all flex items-center justify-center gap-2 shadow-lg">
                <i class="fa-brands fa-whatsapp"></i> Checkout via WhatsApp
            </button>
            <p class="text-xs text-center text-gray-500 mt-3">Clicking will open WhatsApp with your order details.</p>
        </div>
    </div>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/+234808626007" target="_blank" class="fixed bottom-8 right-8 bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-2xl hover:scale-110 transition-transform z-40 animate-bounce-slow group">
        <i class="fa-brands fa-whatsapp text-3xl"></i>
        <span class="absolute right-16 bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Virtual Assistant</span>
    </a>

    <!-- JavaScript Logic -->
    <script>
        // --- Data ---
        let products = [
            { id: 1, name: "Retinol Intensde", category: "cosmetics", price: 15000, image: "image/TubeCream-Retinol-intensde.jpg" },
            { id: 2, name: "Natures Bounty", category: "cosmetics", price: 8500, image: "image/Tablet-naturesBounty.jpg" },
            { id: 3, name: "Dr. Teals Mosturizing", category: "cosmetics", price: 12000, image: "image/skincrae-DrTealsMoisturizing.jpg" },
            { id: 4, name: "Vita B3 Source", category: "cosmetic", price: 6500, image: "image/skinCare-VitaB3source.jpg" },
            { id: 5, name: "Vaseline", category: "cosmetic", price: 18000, image: "image/skinCare-Vaseline.jpg" },
            { id: 6, name: "The Original", category: "cosmetics", price: 22000, image: "image/SkinCare-theOrdinary.jpg" },
            { id: 7, name: "Simple", category: "cosmetic", price: 9500, image: "image/skinCare-Simple3inOne.jpg" },
            { id: 8, name: "Revita Lift", category: "cosmetics", price: 35000, image: "image/skincare-Revitalift.jpg" },
            { id: 9, name: "Makari", category: "cosmetics", price: 15000, image: "image/skinCare-Makari.jpg" },
            { id: 10, name: "Golden Glow", category: "cosmetics", price: 8500, image: "image/skincare-GoldenGlow.jpg" },
            { id: 11, name: "CetaPhil", category: "cosmetics", price: 12000, image: "image/skinCare-Cetaphil.jpg" },
            { id: 12, name: "Acwell", category: "cosmetic", price: 6500, image: "image/skinCare-acwell.jpg" },
            { id: 13, name: "Diamond Glow", category: "cosmetic", price: 18000, image: "image/Lotion&Tube-DiamondGlow.jpg" },
            { id: 14, name: "Samira Toning Milk", category: "cosmetics", price: 22000, image: "image/Lotion-SamiraToningMilk.jpg" },
            { id: 15, name: "Niu Skin", category: "cosmetic", price: 9500, image: "image/Lotion-NiuSkin.jpg" },
            { id: 16, name: "Method", category: "cosmetics", price: 35000, image: "image/lotion-method.jpg" },
        
        ];
        products = products.concat(<?= json_encode(array_map(function ($product) {
            return [
                'id' => $product['id'],
                'name' => $product['name'],
                'category' => $product['category'] === 'fabric' ? 'fabric' : 'cosmetic',
                'price' => (int) $product['price'],
                'image' => $product['image']
            ];
        }, $store['products'] ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);

        let cart = [];

        // --- Initialization ---
        document.addEventListener('DOMContentLoaded', () => {
            // Loader
            setTimeout(() => {
                const loader = document.getElementById('loader');
                loader.style.opacity = '0';
                loader.style.visibility = 'hidden';
            }, 2000);

            // Render Products
            renderProducts('all');

            // Scroll Observer
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

            // Navbar Scroll Effect
            window.addEventListener('scroll', () => {
                const nav = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    nav.classList.add('bg-black/90', 'backdrop-blur-md', 'shadow-md', 'py-2');
                    nav.classList.remove('bg-transparent', 'py-4');
                } else {
                    nav.classList.remove('bg-black/90', 'backdrop-blur-md', 'shadow-md', 'py-2');
                    nav.classList.add('bg-transparent', 'py-4');
                }
            });

            // Start Slideshow
            setInterval(nextSlide, 5000);
        });

        // --- Slideshow Logic ---
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.slide-dot');

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active', 'bg-white'));
            dots.forEach(dot => dot.classList.add('bg-white/50'));

            slides[index].classList.add('active');
            dots[index].classList.add('active', 'bg-white');
            dots[index].classList.remove('bg-white/50');
            currentSlide = index;
        }

        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        function goToSlide(index) {
            showSlide(index);
        }

        // --- Product Logic ---
        function renderProducts(filter) {
            const grid = document.getElementById('product-grid');
            grid.innerHTML = '';

            const filtered = filter === 'all'
                ? products
                : products.filter(p => p.category === filter || (filter === 'cosmetic' && p.category.startsWith('cosmetic')));

            filtered.forEach(product => {
                const card = document.createElement('div');
                card.className = 'bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 group reveal';
                card.innerHTML = `
                    <div class="relative overflow-hidden h-64">
                        <img src="${product.image}" alt="${product.name}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <button onclick="addToCart(${product.id})" class="absolute bottom-4 right-4 bg-labak-gold text-black w-10 h-10 rounded-full flex items-center justify-center shadow-lg hover:bg-black hover:text-labak-gold transition-colors transform translate-y-12 group-hover:translate-y-0 duration-300">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider text-gray-800">${product.category}</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-serif font-bold text-gray-900 mb-2">${product.name}</h3>
                        <div class="flex justify-between items-center">
                            <span class="text-labak-emerald font-bold text-lg">₦${product.price.toLocaleString()}</span>
                            <div class="flex text-labak-gold text-sm">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half-stroke"></i>
                            </div>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });

            // Re-trigger animations for new elements
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }, { threshold: 0.1 });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        }

        function filterProducts(category) {
            // Update buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-labak-gold', 'text-black', 'border-labak-gold');
                btn.classList.add('border-gray-300', 'text-gray-600');
            });
            
            // Highlight active button (simple logic for demo)
            const activeBtn = Array.from(document.querySelectorAll('.filter-btn')).find(b => b.textContent.toLowerCase().includes(category === 'all' ? 'all' : category));
            if(activeBtn) {
                activeBtn.classList.remove('border-gray-300', 'text-gray-600');
                activeBtn.classList.add('bg-labak-gold', 'text-black', 'border-labak-gold');
            }

            renderProducts(category);
        }

        // --- Cart Logic ---
        function toggleCart() {
            const drawer = document.getElementById('cart-drawer');
            const overlay = document.getElementById('cart-overlay');
            
            if (drawer.classList.contains('open')) {
                drawer.classList.remove('open');
                overlay.classList.add('hidden');
                overlay.classList.remove('opacity-100');
                document.body.style.overflow = 'auto';
            } else {
                drawer.classList.add('open');
                overlay.classList.remove('hidden');
                // slight delay to allow display:block to apply before opacity transition
                setTimeout(() => overlay.classList.add('opacity-100'), 10);
                document.body.style.overflow = 'hidden';
            }
        }

        function addToCart(id) {
            const product = products.find(p => p.id === id);
            const existing = cart.find(item => item.id === id);

            if (existing) {
                existing.qty++;
            } else {
                cart.push({ ...product, qty: 1 });
            }

            updateCartUI();
            
            // Open cart automatically to show feedback
            const drawer = document.getElementById('cart-drawer');
            if (!drawer.classList.contains('open')) {
                toggleCart();
            }
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCartUI();
        }

        function changeQty(id, change) {
            const item = cart.find(i => i.id === id);
            if (item) {
                item.qty += change;
                if (item.qty <= 0) removeFromCart(id);
                else updateCartUI();
            }
        }

        function updateCartUI() {
            const container = document.getElementById('cart-items');
            const countBadge = document.getElementById('cart-count');
            const mobileCount = document.getElementById('mobile-cart-count');
            const totalEl = document.getElementById('cart-total');

            // Update counts
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            countBadge.innerText = totalQty;
            mobileCount.innerText = totalQty;

            // Calculate Total
            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            totalEl.innerText = '₦' + total.toLocaleString();

            // Render Items
            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="flex flex-col items-center justify-center h-full text-gray-400">
                        <i class="fa-solid fa-basket-shopping text-4xl mb-3"></i>
                        <p>Your cart is empty</p>
                    </div>`;
                return;
            }

            container.innerHTML = cart.map(item => `
                <div class="flex gap-4 items-center bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                    <img src="${item.image}" class="w-16 h-16 object-cover rounded-md">
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-800 text-sm">${item.name}</h4>
                        <p class="text-labak-emerald font-bold text-sm">₦${item.price.toLocaleString()}</p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <button onclick="removeFromCart(${item.id})" class="text-gray-400 hover:text-red-500 text-xs"><i class="fa-solid fa-trash"></i></button>
                        <div class="flex items-center bg-gray-100 rounded-lg">
                            <button onclick="changeQty(${item.id}, -1)" class="px-2 py-1 text-gray-600 hover:bg-gray-200 rounded-l-lg">-</button>
                            <span class="px-2 text-xs font-bold">${item.qty}</span>
                            <button onclick="changeQty(${item.id}, 1)" class="px-2 py-1 text-gray-600 hover:bg-gray-200 rounded-r-lg">+</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // --- WhatsApp Checkout ---
        function checkoutWhatsApp() {
            if (cart.length === 0) {
                alert("Your cart is empty!");
                return;
            }

            const phoneNumber = "2348123456789"; // Replace with actual business number
            
            let message = "Hello Labak's! I would like to order:\n\n";
            
            cart.forEach(item => {
                message += `- ${item.name} (Qty: ${item.qty}) - ₦${(item.price * item.qty).toLocaleString()}\n`;
            });

            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            message += `\n*Total: ₦${total.toLocaleString()}*\n\nPlease confirm my order.`;

            const encodedMessage = encodeURIComponent(message);
            const whatsappURL = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
            
            window.open(whatsappURL, '_blank');
        }

        // --- Mobile Menu ---
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>