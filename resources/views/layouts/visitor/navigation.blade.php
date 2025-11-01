<header class="relative z-10">
    <nav id="navbar"
        class="fixed top-0 left-0 w-full transition-all duration-300 flex items-center justify-between p-6 lg:px-8 bg-white z-50"
        aria-label="Global">
        <div class="flex lg:flex-1">
            <a href="/" class="-m-1.5 p-1.5">
                <span class="sr-only">SIWULAN</span>
                <img class="h-[58px] w-[250px]" src="{{ asset('img/logo1.png') }}" alt="SI WULAN">
            </a>
        </div>
        <div class="hidden lg:flex lg:gap-x-12">
            <a href="#layanan"
                class="relative text-[18px] font-semibold text-gray-900 group overflow-hidden scroll-link">
                Layanan
                <span
                    class="absolute left-0 bottom-0 h-1 bg-[#0A3D91] w-0 transition-[width,transform] duration-300 ease-in-out group-hover:w-full"></span>
            </a>
            <a href="/view-semua-jadwal" class="relative text-[18px] font-semibold text-gray-900 group overflow-hidden">
                Jadwal
                <span
                    class="absolute left-0 bottom-0 h-1 bg-[#0A3D91] w-0 transition-[width,transform] duration-300 ease-in-out group-hover:w-full group-hover:translate-x-0 group-focus:w-full group-hover:origin-left group-hover:scale-x-100"></span>
            </a>
            <a href="/berita" class="relative text-[18px] font-semibold text-gray-900 group overflow-hidden">
                Berita
                <span
                    class="absolute left-0 bottom-0 h-1 bg-[#0A3D91] w-0 transition-[width,transform] duration-300 ease-in-out group-hover:w-full group-hover:translate-x-0 group-focus:w-full group-hover:origin-left group-hover:scale-x-100"></span>
            </a>
        </div>
        <div class="hidden lg:flex lg:flex-1 lg:justify-end">
            <a href="/about"
                class="flex items-center gap-2 px-4 py-2 bg-[#0A3D91] text-white font-semibold rounded-lg shadow-md hover:bg-[#082c6c] transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 21h16.5M4.5 3.75l7.5 5.25 7.5-5.25m-15 0h15m-15 0v11.25m15-11.25v11.25"></path>
                </svg>
                <span>Tentang Kami</span>
            </a>
        </div>
    </nav>
    <nav class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 shadow-inner z-50 lg:hidden">
        <div class="flex justify-around items-center py-2 text-sm text-gray-700">
            <a href="/" class="flex flex-col items-center">
                <svg class="h-6 w-6 mb-1 text-[#0A3D91]" fill="none" stroke="currentColor" stroke-width="1.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 12l2-2m0 0l7-7 7 7m-9 2v8h4v-8m5 8h2a2 2 0 002-2v-5a2 2 0 00-2-2h-1.5" />
                </svg>
                <span>Beranda</span>
            </a>
            <a href="/view-semua-jadwal" class="flex flex-col items-center">
                <svg class="h-6 w-6 mb-1 text-[#0A3D91]" fill="none" stroke="currentColor" stroke-width="1.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                </svg>
                <span>Jadwal</span>
            </a>
            <a href="/berita" class="flex flex-col items-center">
                <svg class="h-6 w-6 mb-1 text-[#0A3D91]" fill="none" stroke="currentColor" stroke-width="1.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 3h-15A1.5 1.5 0 003 4.5v15A1.5 1.5 0 004.5 21h15a1.5 1.5 0 001.5-1.5v-15A1.5 1.5 0 0019.5 3zM7.5 8.25h9M7.5 12h9m-9 3.75h6" />
                </svg>
                <span>Berita</span>
            </a>
            <a href="/about" class="flex flex-col items-center">
                <svg class="h-6 w-6 mb-1 text-[#0A3D91]" fill="none" stroke="currentColor" stroke-width="1.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                </svg>
                <span>Tentang</span>
            </a>

        </div>
    </nav>

</header>

<script>
    window.addEventListener("scroll", function () {
        const navbar = document.getElementById("navbar");
        if (window.scrollY > 50) {
            navbar.classList.add("bg-white", "shadow-md");
        } else {
            navbar.classList.remove("bg-white", "shadow-md");
        }
    });
</script>

<script>
    document.querySelectorAll('.scroll-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetID = this.getAttribute('href');
            const targetElement = document.querySelector(targetID);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
</script>