<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NutriShop — Maximize Your Potential</title>

    <!-- Laravel Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#FBBF24',
                        dark: '#050505',
                        card: '#111111',
                        surface: '#1A1A1A'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,700;0,800;0,900;1,800;1,900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet" />

    <!-- GSAP for Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <style>
        body {
            background-color: #050505;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, .font-heading { font-family: 'Montserrat', sans-serif; }
        
        .clip-edge {
            clip-path: polygon(15px 0, 100% 0, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0 100%, 0 15px);
        }
        
        .bg-noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            opacity: 0.03;
            pointer-events: none;
        }
    </style>
</head>
<body class="antialiased selection:bg-primary selection:text-black">

    <div class="fixed inset-0 bg-noise z-0"></div>

    <!-- ── NAVBAR ────────────────────────────────────────────── -->
    <nav class="fixed w-full z-50 bg-dark/80 backdrop-blur-lg border-b border-white/5 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-24">
                
                <a href="/" class="flex-shrink-0 flex items-center gap-2 group relative z-10">
                    <span class="material-symbols-outlined text-primary text-4xl group-hover:rotate-12 transition-transform">fitness_center</span>
                    <span class="font-heading font-black text-3xl tracking-tighter uppercase text-white">
                        Nutri<span class="text-primary">Shop</span>
                    </span>
                </a>

                <div class="hidden lg:flex space-x-8 items-center relative z-10">
                    <a href="#hero" class="text-sm font-bold uppercase tracking-widest text-primary">Home</a>
                    <a href="#about" class="text-sm font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition">About</a>
                    <a href="#story" class="text-sm font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition">Our Story</a>
                    <a href="#store" class="text-sm font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition">Store</a>
                    <a href="#contact" class="text-sm font-bold uppercase tracking-widest text-gray-400 hover:text-primary transition">Contact</a>
                </div>

                <div class="flex items-center gap-6 relative z-10">
                    <a href="{{ route('advisor.index') ?? '#' }}" class="hidden md:flex items-center gap-2 text-sm font-bold uppercase text-primary border border-primary/30 px-4 py-2 rounded hover:bg-primary hover:text-black transition clip-edge">
                        <span class="material-symbols-outlined text-[20px]">smart_toy</span> AI Advisor
                    </a>
                    
                    <a href="#" class="text-gray-300 hover:text-primary transition"><span class="material-symbols-outlined text-[28px]">person</span></a>

                    <a href="#" class="relative text-gray-300 hover:text-primary transition flex items-center group">
                        <span class="material-symbols-outlined text-[28px]">shopping_cart</span>
                        <span class="absolute -top-2 -right-2 bg-primary text-black text-[11px] font-black h-5 w-5 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">2</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative z-10">

        <!-- ── 1. HERO SECTION ──────────────────────────────────────── -->
        <section id="hero" class="relative min-h-screen flex items-center pt-24 overflow-hidden">
            <div class="absolute top-1/4 right-1/4 w-[600px] h-[600px] bg-primary/20 rounded-full blur-[150px] pointer-events-none mix-blend-screen"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="gsap-hero-content z-10 pt-10 lg:pt-0 text-center lg:text-left">
                    <div class="inline-flex items-center gap-3 px-4 py-2 bg-surface border border-white/10 rounded-full mb-8">
                        <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                        <span class="text-xs font-bold uppercase tracking-widest text-gray-300">Premium Grade Supplements</span>
                    </div>
                    <h1 class="font-heading font-black text-6xl md:text-8xl lg:text-[7rem] leading-[0.85] uppercase italic mb-6 text-white drop-shadow-2xl">
                        Fuel <br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-amber-700">The Beast</span>
                    </h1>
                    <p class="text-gray-400 text-lg md:text-xl mb-10 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                        Clinically dosed, rigorously tested, and forged for those who refuse to be average. Elevate your performance today.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-5 justify-center lg:justify-start">
                        <a href="#store" class="clip-edge bg-primary text-black font-black uppercase tracking-widest px-10 py-5 text-lg hover:bg-white hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                            Shop Gear <span class="material-symbols-outlined">arrow_downward</span>
                        </a>
                    </div>
                </div>

                <div class="gsap-hero-image relative z-10 flex justify-center lg:justify-end mt-12 lg:mt-0">
                    <div class="relative">
                        <div class="absolute inset-0 border border-primary/20 rounded-full scale-150 animate-[spin_20s_linear_infinite]"></div>
                        <div class="absolute inset-0 border border-white/10 rounded-full scale-125 animate-[spin_15s_linear_infinite_reverse]"></div>
                        <img src="https://images.unsplash.com/photo-1593095948071-474c5cc2989d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Whey Protein" class="relative z-10 w-full max-w-md drop-shadow-[0_0_50px_rgba(251,191,36,0.3)] object-cover rounded-3xl" style="mask-image: linear-gradient(to bottom, black 80%, transparent 100%);">
                    </div>
                </div>
            </div>
        </section>

        <!-- ── 2. ABOUT US SECTION ──────────────────────────────────── -->
        <section id="about" class="py-32 bg-card relative border-y border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20 gsap-fade-up">
                    <h2 class="font-heading font-black text-5xl md:text-6xl uppercase italic mb-4">Beyond <span class="text-primary">The Label</span></h2>
                    <p class="text-gray-400 max-w-2xl mx-auto text-lg">We don't just sell supplements; we engineer performance. Every scoop is backed by science and proven in the gym.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="gsap-fade-up bg-surface border border-white/5 p-10 clip-edge hover:border-primary/50 transition duration-300 group">
                        <div class="w-16 h-16 bg-primary/10 text-primary flex items-center justify-center rounded-2xl mb-6 group-hover:scale-110 transition-transform"><span class="material-symbols-outlined text-4xl">science</span></div>
                        <h3 class="text-2xl font-black uppercase italic mb-4 text-white">Lab Tested</h3>
                        <p class="text-gray-400 leading-relaxed">Zero proprietary blends. Full transparency. Every batch is third-party tested for purity and banned substances.</p>
                    </div>
                    <div class="gsap-fade-up bg-surface border border-white/5 p-10 clip-edge hover:border-primary/50 transition duration-300 group" style="transition-delay: 100ms;">
                        <div class="w-16 h-16 bg-primary/10 text-primary flex items-center justify-center rounded-2xl mb-6 group-hover:scale-110 transition-transform"><span class="material-symbols-outlined text-4xl">bolt</span></div>
                        <h3 class="text-2xl font-black uppercase italic mb-4 text-white">Clinical Doses</h3>
                        <p class="text-gray-400 leading-relaxed">We use ingredients at the exact dosages proven by clinical studies to actually make a difference in your training.</p>
                    </div>
                    <div class="gsap-fade-up bg-surface border border-white/5 p-10 clip-edge hover:border-primary/50 transition duration-300 group" style="transition-delay: 200ms;">
                        <div class="w-16 h-16 bg-primary/10 text-primary flex items-center justify-center rounded-2xl mb-6 group-hover:scale-110 transition-transform"><span class="material-symbols-outlined text-4xl">workspace_premium</span></div>
                        <h3 class="text-2xl font-black uppercase italic mb-4 text-white">Premium Sourcing</h3>
                        <p class="text-gray-400 leading-relaxed">From grass-fed whey to patented amino acid profiles, we source only the highest quality raw materials globally.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── 3. OUR STORY SECTION ─────────────────────────────────── -->
        <section id="story" class="py-32 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="gsap-slide-right relative">
                    <div class="absolute -inset-4 bg-primary/20 blur-2xl z-0"></div>
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Gym Workout" class="relative z-10 w-full h-[600px] object-cover clip-edge grayscale hover:grayscale-0 transition duration-700">
                    <div class="absolute -bottom-8 -right-8 z-20 bg-primary text-black p-6 clip-edge shadow-2xl">
                        <p class="font-black font-heading text-5xl">10+</p>
                        <p class="font-bold uppercase tracking-widest text-sm mt-1">Years of Excellence</p>
                    </div>
                </div>

                <div class="gsap-slide-left lg:pl-10">
                    <p class="text-primary font-bold tracking-[0.2em] uppercase mb-4 flex items-center gap-4"><span class="w-12 h-[2px] bg-primary"></span> Origins</p>
                    <h2 class="font-heading font-black text-5xl md:text-6xl uppercase italic mb-8 leading-tight">Forged In <br/><span class="text-primary">The Iron</span></h2>
                    <div class="space-y-6 text-gray-400 text-lg leading-relaxed">
                        <p>NutriShop wasn't started in a corporate boardroom by people in suits. It was born in the squat rack, out of frustration with an industry full of fillers, under-dosed formulas, and false promises.</p>
                        <p>We wanted supplements that worked as hard as we did. When we couldn't find them, we decided to make them ourselves. We partnered with leading sports nutritionists to engineer formulas that push the boundaries of human potential.</p>
                    </div>
                    <blockquote class="mt-10 border-l-4 border-primary pl-6 py-2">
                        <p class="font-heading italic text-2xl text-white">"Compromise is the enemy of greatness. We built this brand for those who refuse to settle."</p>
                        <footer class="mt-4 text-primary font-bold uppercase tracking-widest text-sm">— The Founders</footer>
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- ── 4. STORE / PRODUCTS SECTION (HARDCODED FOR UI) ───────── -->
        <section id="store" class="py-32 bg-card border-y border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-end mb-16 gsap-fade-up">
                    <div>
                        <h2 class="font-heading font-black text-5xl md:text-6xl uppercase italic text-white">
                            Pro <span class="text-primary">Arsenal</span>
                        </h2>
                        <p class="text-gray-400 mt-4 text-lg">Top tier supplements ready to deploy.</p>
                    </div>
                    <a href="#" class="mt-6 md:mt-0 inline-flex items-center gap-2 text-primary hover:text-white transition font-black uppercase text-sm tracking-widest">
                        View Full Catalog <span class="material-symbols-outlined text-xl">trending_flat</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    <!-- Product Card 1 -->
                    <div class="gsap-product-card bg-surface border border-white/5 overflow-hidden group hover:border-primary/40 transition-all duration-300 clip-edge relative flex flex-col h-full">
                        <div class="relative h-72 bg-[#0A0A0A] p-8 flex justify-center items-center">
                            <span class="material-symbols-outlined text-8xl text-primary/40 group-hover:scale-110 group-hover:-translate-y-2 transition-all duration-500 z-10 relative">medication</span>
                            <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/5 transition-colors duration-500"></div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <p class="text-xs text-primary font-black tracking-widest uppercase mb-2">Protein</p>
                            <h3 class="text-xl font-black text-white mb-2 leading-tight uppercase italic line-clamp-2"><a href="#" class="hover:text-primary transition">100% Whey Isolate</a></h3>
                            <div class="mt-auto pt-6 flex justify-between items-center">
                                <span class="text-3xl font-black font-heading">$49.99</span>
                                <button type="button" class="bg-white/5 hover:bg-primary text-white hover:text-black w-12 h-12 flex items-center justify-center rounded-lg transition-colors duration-300 btn-add-cart group/btn">
                                    <span class="material-symbols-outlined group-hover/btn:scale-110 transition-transform">add_shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 2 -->
                    <div class="gsap-product-card bg-surface border border-white/5 overflow-hidden group hover:border-primary/40 transition-all duration-300 clip-edge relative flex flex-col h-full">
                        <div class="relative h-72 bg-[#0A0A0A] p-8 flex justify-center items-center">
                            <span class="material-symbols-outlined text-8xl text-red-500/40 group-hover:scale-110 group-hover:-translate-y-2 transition-all duration-500 z-10 relative">bolt</span>
                            <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/5 transition-colors duration-500"></div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <p class="text-xs text-primary font-black tracking-widest uppercase mb-2">Energy</p>
                            <h3 class="text-xl font-black text-white mb-2 leading-tight uppercase italic line-clamp-2"><a href="#" class="hover:text-primary transition">C4 Pre-Workout</a></h3>
                            <div class="mt-auto pt-6 flex justify-between items-center">
                                <span class="text-3xl font-black font-heading">$34.99</span>
                                <button type="button" class="bg-white/5 hover:bg-primary text-white hover:text-black w-12 h-12 flex items-center justify-center rounded-lg transition-colors duration-300 btn-add-cart group/btn">
                                    <span class="material-symbols-outlined group-hover/btn:scale-110 transition-transform">add_shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 3 -->
                    <div class="gsap-product-card bg-surface border border-white/5 overflow-hidden group hover:border-primary/40 transition-all duration-300 clip-edge relative flex flex-col h-full">
                        <div class="relative h-72 bg-[#0A0A0A] p-8 flex justify-center items-center">
                            <span class="material-symbols-outlined text-8xl text-blue-500/40 group-hover:scale-110 group-hover:-translate-y-2 transition-all duration-500 z-10 relative">local_drink</span>
                            <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/5 transition-colors duration-500"></div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <p class="text-xs text-primary font-black tracking-widest uppercase mb-2">Recovery</p>
                            <h3 class="text-xl font-black text-white mb-2 leading-tight uppercase italic line-clamp-2"><a href="#" class="hover:text-primary transition">BCAA + Hydration</a></h3>
                            <div class="mt-auto pt-6 flex justify-between items-center">
                                <span class="text-3xl font-black font-heading">$29.99</span>
                                <button type="button" class="bg-white/5 hover:bg-primary text-white hover:text-black w-12 h-12 flex items-center justify-center rounded-lg transition-colors duration-300 btn-add-cart group/btn">
                                    <span class="material-symbols-outlined group-hover/btn:scale-110 transition-transform">add_shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 4 -->
                    <div class="gsap-product-card bg-surface border border-white/5 overflow-hidden group hover:border-primary/40 transition-all duration-300 clip-edge relative flex flex-col h-full">
                        <div class="relative h-72 bg-[#0A0A0A] p-8 flex justify-center items-center">
                            <span class="material-symbols-outlined text-8xl text-purple-500/40 group-hover:scale-110 group-hover:-translate-y-2 transition-all duration-500 z-10 relative">science</span>
                            <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/5 transition-colors duration-500"></div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <p class="text-xs text-primary font-black tracking-widest uppercase mb-2">Strength</p>
                            <h3 class="text-xl font-black text-white mb-2 leading-tight uppercase italic line-clamp-2"><a href="#" class="hover:text-primary transition">Creatine Monohydrate</a></h3>
                            <div class="mt-auto pt-6 flex justify-between items-center">
                                <span class="text-3xl font-black font-heading">$24.99</span>
                                <button type="button" class="bg-white/5 hover:bg-primary text-white hover:text-black w-12 h-12 flex items-center justify-center rounded-lg transition-colors duration-300 btn-add-cart group/btn">
                                    <span class="material-symbols-outlined group-hover/btn:scale-110 transition-transform">add_shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ── 5. COMMENTS / TESTIMONIALS ───────────────────────────── -->
        <section id="comments" class="py-32 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20 gsap-fade-up">
                    <h2 class="font-heading font-black text-5xl md:text-6xl uppercase italic mb-4">Athlete <span class="text-primary">Reviews</span></h2>
                    <p class="text-gray-400 max-w-2xl mx-auto text-lg">Don't take our word for it. Hear from the athletes who rely on our gear daily.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="gsap-fade-up bg-card p-8 border border-white/5 clip-edge relative">
                        <span class="material-symbols-outlined absolute top-4 right-4 text-white/5 text-6xl">format_quote</span>
                        <div class="flex text-primary mb-4"><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span></div>
                        <p class="text-gray-300 italic mb-6">"Switched to their Whey Isolate 3 months ago. The recovery time is noticeably faster and the taste is actually incredible. No chalky aftertaste."</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-surface rounded-full flex items-center justify-center font-bold text-primary">MR</div>
                            <div>
                                <p class="text-white font-bold uppercase tracking-wide text-sm">Marcus R.</p>
                                <p class="text-gray-500 text-xs">Powerlifter</p>
                            </div>
                        </div>
                    </div>
                    <div class="gsap-fade-up bg-card p-8 border border-white/5 clip-edge relative" style="transition-delay: 150ms;">
                        <span class="material-symbols-outlined absolute top-4 right-4 text-white/5 text-6xl">format_quote</span>
                        <div class="flex text-primary mb-4"><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span></div>
                        <p class="text-gray-300 italic mb-6">"The pre-workout doesn't give me the jitters, just clean, sustained focus and an insane pump. Definitely a permanent staple in my gym bag now."</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-surface rounded-full flex items-center justify-center font-bold text-primary">SJ</div>
                            <div>
                                <p class="text-white font-bold uppercase tracking-wide text-sm">Sarah Jenkins</p>
                                <p class="text-gray-500 text-xs">CrossFit Competitor</p>
                            </div>
                        </div>
                    </div>
                    <div class="gsap-fade-up bg-card p-8 border border-white/5 clip-edge relative" style="transition-delay: 300ms;">
                        <span class="material-symbols-outlined absolute top-4 right-4 text-white/5 text-6xl">format_quote</span>
                        <div class="flex text-primary mb-4"><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined">star</span><span class="material-symbols-outlined text-gray-700">star</span></div>
                        <p class="text-gray-300 italic mb-6">"Shipping is insanely fast. Products are top tier. Only giving 4 stars because my favorite flavor sold out too quickly last month!"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-surface rounded-full flex items-center justify-center font-bold text-primary">DT</div>
                            <div>
                                <p class="text-white font-bold uppercase tracking-wide text-sm">David T.</p>
                                <p class="text-gray-500 text-xs">Bodybuilder</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── 6. CONTACT US ────────────────────────────────────────── -->
        <section id="contact" class="py-32 bg-card border-t border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    <div class="gsap-fade-up">
                        <h2 class="font-heading font-black text-5xl uppercase italic mb-6">Hit Us <span class="text-primary">Up</span></h2>
                        <p class="text-gray-400 text-lg mb-12">Got questions about your stack? Need help with an order? Drop us a line and our team of experts will get back to you within 24 hours.</p>
                        <div class="space-y-8">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary/10 text-primary flex items-center justify-center rounded shrink-0"><span class="material-symbols-outlined">location_on</span></div>
                                <div><h4 class="text-white font-bold uppercase tracking-widest text-sm mb-1">Headquarters</h4><p class="text-gray-400">123 Iron Avenue, Muscle City, NY 10001</p></div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary/10 text-primary flex items-center justify-center rounded shrink-0"><span class="material-symbols-outlined">mail</span></div>
                                <div><h4 class="text-white font-bold uppercase tracking-widest text-sm mb-1">Email Support</h4><p class="text-gray-400">support@nutrishop.com</p></div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary/10 text-primary flex items-center justify-center rounded shrink-0"><span class="material-symbols-outlined">phone</span></div>
                                <div><h4 class="text-white font-bold uppercase tracking-widest text-sm mb-1">Phone</h4><p class="text-gray-400">1-800-GET-HUGE</p></div>
                            </div>
                        </div>
                    </div>

                    <div class="gsap-slide-left bg-surface p-8 lg:p-10 border border-white/5 clip-edge">
                        <form action="#" method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div><label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Name</label><input type="text" class="w-full bg-dark border border-white/10 p-4 text-white focus:outline-none focus:border-primary transition" placeholder="John Doe"></div>
                                <div><label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Email</label><input type="email" class="w-full bg-dark border border-white/10 p-4 text-white focus:outline-none focus:border-primary transition" placeholder="john@example.com"></div>
                            </div>
                            <div><label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Subject</label><input type="text" class="w-full bg-dark border border-white/10 p-4 text-white focus:outline-none focus:border-primary transition" placeholder="Order Inquiry"></div>
                            <div><label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Message</label><textarea rows="5" class="w-full bg-dark border border-white/10 p-4 text-white focus:outline-none focus:border-primary transition resize-none" placeholder="How can we help?"></textarea></div>
                            <button type="button" class="w-full bg-primary text-black font-black uppercase tracking-widest p-4 hover:bg-white transition clip-edge flex justify-center items-center gap-2">Send Message <span class="material-symbols-outlined">send</span></button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ── 7. FOOTER ────────────────────────────────────────────── -->
    <footer class="bg-[#020202] pt-20 pb-10 border-t border-white/10 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div class="lg:col-span-1">
                    <a href="/" class="flex items-center gap-2 mb-6">
                        <span class="material-symbols-outlined text-primary text-4xl">fitness_center</span>
                        <span class="font-heading font-black text-2xl tracking-tighter uppercase text-white">Nutri<span class="text-primary">Shop</span></span>
                    </a>
                    <p class="text-gray-500 text-sm mb-6 leading-relaxed">Supplying athletes with premium, lab-tested nutrition. No BS, just results.</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded bg-surface border border-white/10 flex items-center justify-center text-gray-400 hover:bg-primary hover:text-black transition clip-edge"><span class="material-symbols-outlined text-lg">public</span></a>
                        <a href="#" class="w-10 h-10 rounded bg-surface border border-white/10 flex items-center justify-center text-gray-400 hover:bg-primary hover:text-black transition clip-edge"><span class="material-symbols-outlined text-lg">photo_camera</span></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-black text-white uppercase tracking-widest mb-6">Shop</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">Proteins</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">Pre-Workouts</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">Amino Acids</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">Apparel</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-black text-white uppercase tracking-widest mb-6">Support</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">FAQ</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">Shipping Info</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">Returns</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-primary transition text-sm">Track Order</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-black text-white uppercase tracking-widest mb-6">Join The Squad</h4>
                    <p class="text-gray-500 text-sm mb-4">Subscribe for exclusive deals, new drops, and training tips.</p>
                    <form action="#" class="flex flex-col gap-3">
                        <input type="email" placeholder="Email Address" class="w-full bg-surface border border-white/10 p-3 text-sm text-white focus:outline-none focus:border-primary clip-edge">
                        <button type="button" class="w-full bg-white/10 text-white hover:bg-primary hover:text-black font-bold uppercase tracking-widest p-3 text-sm transition clip-edge">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-600 uppercase tracking-widest font-bold">
                <p>&copy; {{ date('Y') }} NutriShop. Dominate The Day.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ── SCRIPTS (GSAP + Logic) ────────────────────────────── -->
    <script>
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('py-0');
            } else {
                navbar.classList.remove('py-0');
            }
        });

        document.addEventListener("DOMContentLoaded", (event) => {
            gsap.registerPlugin(ScrollTrigger);

            const heroTl = gsap.timeline();
            heroTl.from(".gsap-hero-content > *", { y: 50, opacity: 0, duration: 1, stagger: 0.15, ease: "power3.out" })
                  .from(".gsap-hero-image", { x: 50, opacity: 0, duration: 1.2, ease: "power3.out" }, "-=0.8");

            gsap.utils.toArray('.gsap-fade-up').forEach(element => {
                gsap.from(element, { scrollTrigger: { trigger: element, start: "top 85%", toggleActions: "play none none reverse" }, y: 50, opacity: 0, duration: 0.8, ease: "power3.out" });
            });

            gsap.from('.gsap-slide-right', { scrollTrigger: { trigger: '.gsap-slide-right', start: "top 80%" }, x: -50, opacity: 0, duration: 1, ease: "power3.out" });
            gsap.from('.gsap-slide-left', { scrollTrigger: { trigger: '.gsap-slide-left', start: "top 80%" }, x: 50, opacity: 0, duration: 1, ease: "power3.out" });
            gsap.from('.gsap-product-card', { scrollTrigger: { trigger: '#store', start: "top 70%" }, y: 40, opacity: 0, duration: 0.6, stagger: 0.1, ease: "power2.out" });
        });

        document.querySelectorAll('.btn-add-cart').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const icon = this.querySelector('.material-symbols-outlined');
                this.classList.replace('bg-white/5', 'bg-green-500');
                this.classList.replace('hover:bg-primary', 'hover:bg-green-600');
                icon.textContent = 'check';
            });
        });
    </script>
</body>
</html>