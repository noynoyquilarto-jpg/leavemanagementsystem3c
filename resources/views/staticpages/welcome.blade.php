<x-layout>

    <header class="sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center backdrop-blur-md bg-white/20 rounded-b-2xl neumorphic-flat mx-auto mt-2">
            <a href="#" class="text-2xl font-bold text-gradient">Welcome</a>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="#features" class="hover:text-purple-600 font-medium transition-colors">Features</a>
                <a href="#testimonials" class="hover:text-purple-600 font-medium transition-colors">Testimonials</a>
                <a href="#contact" class="hover:text-purple-600 font-medium transition-colors">Contact</a>
            </div>
            
            <a href="#contact" class="hidden md:block px-6 py-2 rounded-full font-semibold neumorphic-flat hover:neumorphic-pressed transition-all">Get Started</a>

            <button id="mobile-menu-button" class="md:hidden p-2 rounded-full neumorphic-flat hover:neumorphic-pressed">
                <i data-lucide="menu"></i>
            </button>
        </nav>
        
        <div id="mobile-menu" class="hidden md:hidden container mx-auto px-6 pb-4">
             <div class="mt-4 p-4 neumorphic-flat rounded-xl space-y-4">
                <a href="#features" class="block py-2 text-center hover:text-gradient font-medium">Features</a>
                <a href="#testimonials" class="block py-2 text-center hover:text-gradient font-medium">Testimonials</a>
                <a href="#contact" class="block py-2 text-center hover:text-gradient font-medium">Contact</a>
                <a href="#contact" class="block w-full text-center py-3 rounded-full font-semibold neumorphic-flat hover:neumorphic-pressed">Get Started</a>
             </div>
        </div>
    </header>

    <main>
        <section class="min-h-[85vh] flex items-center">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-6 tracking-tight">
                    Experience Design
                    <span class="block text-gradient">Redefined.</span>
                </h1>
                <p class="max-w-2xl mx-auto text-lg md:text-2xl mb-12 opacity-80">
                    AuraUI brings a fresh, tactile feel to your digital interfaces. Discover the beauty of neomorphism and create stunning user experiences.
                </p>
                <div class="flex justify-center items-center gap-6">
                    <a href="#features" class="px-10 py-5 rounded-full text-xl font-bold neumorphic-flat hover:neumorphic-pressed transition-all">
                        Learn More
                    </a>
                </div>
            </div>
        </section>

        <section id="features" class="py-24">
            <div class="container mx-auto px-6">
                <div class="text-center mb-20">
                    <h2 class="text-4xl md:text-5xl font-bold">Why RexUI?</h2>
                    <p class="mt-4 text-xl opacity-70">The next generation of user interface design is here.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="p-10 text-center rounded-3xl neumorphic-flat hover-lift">
                        <div class="inline-flex p-6 rounded-full neumorphic-inset mb-6">
                            <i data-lucide="layers" class="w-12 h-12 text-gradient"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Soft & Tactile</h3>
                        <p class="leading-relaxed">Our components feel like they're extruded from the screen, providing a unique, physical interaction.</p>
                    </div>

                    <div class="p-10 text-center rounded-3xl neumorphic-flat hover-lift">
                        <div class="inline-flex p-6 rounded-full neumorphic-inset mb-6">
                            <i data-lucide="smartphone" class="w-12 h-12 text-gradient"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Fully Responsive</h3>
                        <p class="leading-relaxed">Beautifully crafted to work perfectly on any screen size, from mobile phones to desktops.</p>
                    </div>

                    <div class="p-10 text-center rounded-3xl neumorphic-flat hover-lift">
                        <div class="inline-flex p-6 rounded-full neumorphic-inset mb-6">
                            <i data-lucide="settings-2" class="w-12 h-12 text-gradient"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Easy to Customize</h3>
                        <p class="leading-relaxed">Built with clean HTML and Tailwind CSS, making it incredibly simple to adapt to your needs.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="testimonials" class="py-24 bg-white/10">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold">Loved by Creatives</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <div class="p-10 rounded-3xl neumorphic-flat">
                        <p class="text-xl italic mb-8 opacity-90">"This is a game-changer. The neomorphic design adds a level of sophistication I haven't seen before. My users love the new feel."</p>
                        <div class="flex items-center">
                            <img src="https://i.pravatar.cc/150?img=11" alt="Sarah" class="w-16 h-16 rounded-full border-4 border-white/50 shadow-inner">
                            <div class="ml-4">
                                <p class="font-bold text-xl">Sarah Johnson</p>
                                <p class="text-purple-600">Lead Designer, TechCorp</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-10 rounded-3xl neumorphic-flat">
                        <p class="text-xl italic mb-8 opacity-90">"I was skeptical about neomorphism, but AuraUI made me a believer. It's clean, modern, and surprisingly easy to implement."</p>
                        <div class="flex items-center">
                            <img src="https://i.pravatar.cc/150?img=32" alt="Michael" class="w-16 h-16 rounded-full border-4 border-white/50 shadow-inner">
                            <div class="ml-4">
                                <p class="font-bold text-xl">Michael Chen</p>
                                <p class="text-purple-600">Freelance Developer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-24">
            <div class="container mx-auto px-6">
                <div class="max-w-4xl mx-auto text-center p-16 rounded-[3rem] neumorphic-flat">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to Elevate Your Design?</h2>
                    <p class="text-xl mb-10 opacity-70">Join our newsletter to get the latest updates and exclusive access to new components.</p>
                    <form class="flex flex-col md:flex-row gap-6 max-w-2xl mx-auto">
                        <input type="email" placeholder="Enter your email" 
                               class="w-full px-8 py-5 rounded-full neumorphic-inset focus:outline-none focus:ring-2 focus:ring-purple-400">
                        <button type="submit" class="w-full md:w-auto px-10 py-5 rounded-full font-bold text-xl neumorphic-flat hover:neumorphic-pressed whitespace-nowrap transition-all">
                            Sign Up
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-16">
        <div class="container mx-auto px-6 text-center">
            <div class="flex justify-center space-x-8 mb-10">
                <a href="#" class="p-4 rounded-full neumorphic-flat hover:neumorphic-pressed transition-all">
                    <i data-lucide="twitter"></i>
                </a>
                <a href="#" class="p-4 rounded-full neumorphic-flat hover:neumorphic-pressed transition-all">
                    <i data-lucide="github"></i>
                </a>
                <a href="#" class="p-4 rounded-full neumorphic-flat hover:neumorphic-pressed transition-all">
                    <i data-lucide="dribbble"></i>
                </a>
            </div>
            <p class="text-lg opacity-60">© 2026 RexUI. All Rights Reserved. Designed with <i data-lucide="heart" class="inline-block w-5 h-5 text-red-500 fill-current"></i>.</p>
        </div>
    </footer>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Mobile Menu Toggle
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
        
        // Close menu on link click
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => menu.classList.add('hidden'));
        });
    </script>
</x-layout>