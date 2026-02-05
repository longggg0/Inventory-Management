<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IMS - Computer Inventory</title>

    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Kantumruy Pro', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        .hero-gradient {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('https://www.kpc.de/wp-content/uploads/2025/06/K-P-Computer-Stockmanagement-1.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans" x-data="{ sideMenu: false }">

    <nav class="fixed top-0 w-full z-50 bg-white/90 backdrop-blur-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="sideMenu = true" class="p-2 hover:bg-gray-100 rounded-lg">
                    <i class="ph ph-list text-2xl"></i>
                </button>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-red-600 rounded flex items-center justify-center">
                        <i class="ph ph-desktop text-white"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tighter">COMPUTER <span class="text-red-600">IMS</span></span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-red-600 text-white rounded-full text-sm font-semibold hover:bg-red-700 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-red-600">ចូលប្រើប្រាស់</a>
                    <a href="{{ route('register') }}" class="px-5 py-2 border border-gray-300 rounded-full text-sm font-semibold hover:bg-gray-50 transition">ចុះឈ្មោះ</a>
                @endauth
            </div>
        </div>
    </nav>

    <div x-show="sideMenu" x-cloak class="fixed inset-0 z-[60]">
        <div class="absolute inset-0 bg-black/50" @click="sideMenu = false"></div>
        <aside class="absolute top-0 left-0 h-full w-72 bg-white shadow-2xl transition-transform"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8">
                    <span class="font-bold text-xl text-red-600">មីនុយ</span>
                    <button @click="sideMenu = false"><i class="ph ph-x text-2xl"></i></button>
                </div>
                <nav class="space-y-2">
                    <a href="#" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 text-gray-700 hover:text-red-600 transition">
                        <i class="ph ph-house text-xl"></i> ទំព័រដើម
                    </a>
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 text-gray-700 hover:text-red-600 transition">
                        <i class="ph ph-layout text-xl"></i> Dashboard
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 text-gray-700 hover:text-red-600 transition">
                        <i class="ph ph-package text-xl"></i> ផលិតផល
                    </a>
                    <hr class="my-4 border-gray-100">
                    <a href="#" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 text-gray-700 hover:text-red-600 transition">
                        <i class="ph ph-info text-xl"></i> អំពីយើង
                    </a>
                </nav>
            </div>
        </aside>
    </div>

    <section class="hero-gradient min-h-[80vh] flex items-center justify-center pt-16">
        <div class="text-center px-6 max-w-4xl">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-600/20 border border-red-600/30 text-red-400 text-xs font-bold mb-6 backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                </span>
                SMART INVENTORY SOLUTION
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                ប្រព័ន្ធគ្រប់គ្រងស្តុក <br>ទំនិញកុំព្យូទ័រ
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-10 leading-relaxed">
                គ្រប់គ្រងប្រភេទទំនិញ គ្រឿងបន្លាស់ ការបញ្ជាទិញ និងអតិថិជនយ៉ាងងាយស្រួល និងច្បាស់លាស់បំផុត។
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto px-10 py-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition shadow-lg shadow-red-600/30">
                        ចូលទៅកាន់ Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition shadow-lg shadow-red-600/30">
                        ចាប់ផ្តើមប្រើប្រាស់
                    </a>
                    <a href="#features" class="w-full sm:w-auto px-10 py-4 bg-white/10 text-white font-bold rounded-xl backdrop-blur-md border border-white/20 hover:bg-white/20 transition">
                        ស្វែងយល់បន្ថែម
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-2xl border border-gray-100 hover:border-red-100 hover:shadow-2xl hover:shadow-red-500/5 transition duration-300">
                    <div class="w-14 h-14 bg-red-50 text-red-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="ph ph-package text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">គ្រប់គ្រងទំនិញ</h3>
                    <p class="text-gray-500 leading-relaxed">តាមដានរាល់ទំនិញកុំព្យូទ័រ និងគ្រឿងបន្លាស់ក្នុងស្តុកយ៉ាងច្បាស់លាស់ មិនឱ្យមានការបាត់បង់។</p>
                </div>
                <div class="p-8 rounded-2xl border border-gray-100 hover:border-red-100 hover:shadow-2xl hover:shadow-red-500/5 transition duration-300">
                    <div class="w-14 h-14 bg-red-50 text-red-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="ph ph-chart-line text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">របាយការណ៍លក់</h3>
                    <p class="text-gray-500 leading-relaxed">វិភាគទិន្នន័យលក់ និងទិន្នន័យចំណូលចំណាយប្រចាំថ្ងៃ និងប្រចាំខែបានរហ័ស។</p>
                </div>
                <div class="p-8 rounded-2xl border border-gray-100 hover:border-red-100 hover:shadow-2xl hover:shadow-red-500/5 transition duration-300">
                    <div class="w-14 h-14 bg-red-50 text-red-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="ph ph-users text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">គ្រប់គ្រងអតិថិជន</h3>
                    <p class="text-gray-500 leading-relaxed">រក្សាទុកព័ត៌មានអតិថិជន និងប្រវត្តិទិញទំនិញ ដើម្បីផ្ដល់សេវាកម្មកាន់តែប្រសើរ។</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-12 bg-gray-50 border-t border-gray-200 text-center">
        <p class="text-gray-500 text-sm">© {{ date('Y') }} {{ config('app.name') }}. រក្សាសិទ្ធិគ្រប់យ៉ាង។</p>
    </footer>

</body>
</html>
