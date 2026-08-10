<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>บทความทั้งหมด | Ratikan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Kanit:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', 'Kanit', sans-serif;
            background: linear-gradient(135deg, #fff5f7 0%, #fce7f3 50%, #fbcfe8 100%);
        }

        .glass {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px -8px rgba(244, 114, 182, 0.3);
            border-color: rgba(244, 114, 182, 0.5);
            background: rgba(255, 255, 255, 0.85);
        }
    </style>
</head>

<body
    class="text-pink-950 min-h-screen flex flex-col justify-between overflow-x-hidden selection:bg-pink-300 selection:text-pink-900">

    <!-- Glowing background blobs -->
    <div
        class="absolute top-[-20%] left-[-10%] w-[500px] h-[500px] rounded-full bg-pink-300/40 blur-[120px] pointer-events-none">
    </div>
    <div
        class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] rounded-full bg-rose-200/50 blur-[120px] pointer-events-none">
    </div>

    <!-- Header Navigation -->
    <header class="w-full max-w-6xl mx-auto px-6 py-5 flex justify-between items-center z-10">
        <a href="/"
            class="text-xl font-bold tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-rose-400 hover:scale-105 transition-transform duration-200">
           RATIKAN.MA
        </a>
        <nav class="flex items-center gap-6 glass px-6 py-2 rounded-full shadow-sm">
            <a href="/welcome"
                class="text-sm font-medium text-pink-800 hover:text-pink-600 transition-colors">หน้าแรก</a>
            <a href="/blog"
                class="text-sm font-semibold text-pink-600 hover:text-pink-500 transition-colors">บทความ</a>
            <a href="/about"
                class="text-sm font-medium text-pink-800 hover:text-pink-600 transition-colors">เกี่ยวกับฉัน</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="w-full max-w-6xl mx-auto px-6 py-12 z-10 flex-grow">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-pink-950 mb-4">บทความทั้งหมด</h1>
            <p class="text-pink-800/80 text-lg max-w-xl mx-auto">
                ติดตามเทคนิคการพัฒนาเว็บไซต์ การอัปเดต และคู่มือต่างๆ สำหรับนักพัฒนา
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach ($blogs as $blog)
                <article
                    class="glass rounded-2xl p-6 flex flex-col justify-between card-hover transition-all duration-300 shadow-sm border border-pink-100">
                    <div>
                        <div class="flex items-center justify-between mb-4 text-xs">
                            <div class="flex items-center gap-3 text-pink-700/80">
                                <span
                                    class="px-2.5 py-1 rounded-md bg-pink-100 text-pink-700 font-semibold border border-pink-200">บทความ</span>
                                <span>13 ก.ค. 2026</span>
                            </div>

                            @if ($blog['status'])
                                <span
                                    class="px-2 py-0.5 rounded text-emerald-700 bg-emerald-100 border border-emerald-200 font-medium">เผยแพร่</span>
                            @else
                                <span
                                    class="px-2 py-0.5 rounded text-rose-700 bg-rose-100 border border-rose-200 font-medium">ไม่เผยแพร่</span>
                            @endif
                        </div>

                        <h2
                            class="text-xl font-bold text-pink-950 mb-3 hover:text-pink-600 transition-colors duration-200">
                            {{ $blog['title'] }}
                        </h2>

                        <p class="text-pink-900/70 text-sm leading-relaxed mb-6">
                            {{ $blog['content'] }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between text-xs text-pink-600/70 border-t border-pink-200/60 pt-4">
                        <span>ใช้เวลาอ่าน 5 นาที</span>
                        <a href="#"
                            class="text-pink-600 hover:text-pink-800 font-semibold inline-flex items-center gap-1 group">
                            อ่านเพิ่มเติม
                            <span class="group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach

        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full text-center py-8 text-pink-400 text-sm border-t border-pink-200/50 mt-12 z-10">
        <p>&copy; 2026 RM RATIKAN. All rights reserved.</p>
    </footer>

</body>

</html>