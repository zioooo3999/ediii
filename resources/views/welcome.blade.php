@extends('layouts.app')

@section('title', 'Selamat Hari Raya Idul Fitri')

@section('content')
<div id="app" class="relative min-h-screen overflow-hidden font-sans">
    
    <div class="absolute inset-0 bg-gradient-to-br from-[#022c22] via-[#065f46] to-[#10b981]/40">
        <div class="absolute inset-0 animate-pulse bg-gradient-to-tr from-[#10b981]/30 via-transparent to-[#065f46]/50"></div>
    </div>

    <div class="pointer-events-none absolute inset-0">
        <div class="animate-float animate-pulse absolute left-10 top-20 h-2 w-2 rounded-full bg-[#10b981]/50 shadow-lg"></div>
        <div class="animate-float absolute right-20 top-40 h-1 w-1 rounded-full bg-[#facc15]/50 delay-1000"></div>
        <div class="absolute bottom-32 left-1/4 h-3 w-3 animate-bounce rounded-full bg-[#10b981]/30 delay-2000"></div>
        <div class="absolute bottom-20 right-1/3 h-2 w-2 animate-pulse rounded-full bg-[#facc15]/40 delay-3000"></div>
    </div>

    <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-20" viewBox="0 0 100 100">
        <defs>
            <pattern id="islamic-pattern" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse">
                <path d="M0 0 L5 5 L10 0 L5 10 Z" fill="currentColor" opacity="0.3"/>
            </pattern>
        </defs>
        <rect width="100" height="100" fill="url(#islamic-pattern)" color="#10b981"/>
    </svg>

    <div class="relative z-10 flex min-h-screen items-center justify-center px-4 py-12 text-center">
        <div class="max-w-3xl">
            
            <div class="relative mb-12 inline-block">
                <div class="absolute inset-0 translate-y-2 scale-150 rounded-full bg-[#facc15]/10 blur-3xl opacity-70"></div>
                <div class="absolute inset-0 h-24 w-24 animate-[ping_4s_ease-in-out_infinite] rounded-full bg-[#facc15]/20 blur-2xl"></div>

                <svg class="relative z-10 h-24 w-24 drop-shadow-[0_10px_15px_rgba(250,204,21,0.4)]" viewBox="0 0 100 100" fill="none">
                    <defs>
                        <linearGradient id="lunar_gold" x1="50" y1="15" x2="50" y2="85" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#fffde7"/>
                            <stop offset="40%" stop-color="#facc15"/>
                            <stop offset="100%" stop-color="#ca8a04"/>
                        </linearGradient>
                        <radialGradient id="star_glow" cx="52" cy="38" r="12" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#ffffff"/>
                            <stop offset="70%" stop-color="#facc15"/>
                            <stop offset="100%" stop-color="#f59e0b" stop-opacity="0"/>
                        </radialGradient>
                    </defs>
                    
                    <path d="M78.6,35.4 C70.2,21.7 54.9,13.5 38.6,15.1 C19.1,17.1 4.7,34.1 6.1,53.4 C7.6,74.7 26.6,90.4 47.7,87.6 C61.9,85.7 74.3,76.5 79.9,64.1 C68.2,70.5 53.6,69.5 42.9,61.4 C28.9,50.8 26.4,30.8 37.3,17.2 C31.6,23.5 29.8,32.4 33.1,40.8 C37.8,52.4 51.5,57.1 63.1,52.4 C68.2,50.3 72.2,46.5 74.5,41.9 C73.5,45.2 71.9,48.3 69.4,50.8 C59.2,61 42.4,61.3 31.6,51.4 C20.8,41.4 19.3,24.8 28.1,13.1 C33.1,6.5 40.8,2.5 48.9,1.5 C40.4,2.5 32.7,6.5 27.7,13.1 C18.9,24.8 20.4,41.4 31.2,51.4 C42,61.3 58.8,61 69,50.8 C72.5,47.3 74.9,42.9 76.5,38.2 L78.6,35.4 Z" fill="url(#lunar_gold)"/>
                    
                    <g class="animate-[pulse_4s_ease-in-out_infinite]" style="transform-origin: 52px 38px;">
                        <circle cx="52" cy="38" r="10" fill="url(#star_glow)" opacity="0.8"/>
                        <path d="M52 24 L55 35 L66 38 L55 41 L52 52 L49 41 L38 38 L49 35 Z" fill="#fffde7"/>
                    </g>
                    
                    <circle class="animate-pulse opacity-60" cx="75" cy="72" r="2.5" fill="#facc15"/>
                </svg>
            </div>

            <h1 class="mb-4 bg-gradient-to-r from-[#6ee7b7] to-[#10b981] bg-clip-text text-5xl font-bold text-transparent drop-shadow-lg md:text-7xl">
                Selamat Hari Raya<br>
                <span class="text-[#facc15]">Idul Fitri</span>
            </h1>

            <p class="mx-auto mb-12 max-w-md text-xl text-[#6ee7b7]/80 md:text-2xl">
                Mohon maaf lahir dan batin
            </p>

            <div id="greeting-preview" class="animate-fade-in mb-8 rounded-3xl border border-[#10b981]/30 bg-[#065f46]/30 p-8 backdrop-blur-xl">
                <div class="mb-4 text-lg text-[#6ee7b7]">Ucapan Terbaru:</div>
                <div id="preview-content" class="animate-pulse font-medium text-[#facc15]">Menghubungkan ke server...</div>
            </div>

            <a href="/greeting" class="group relative inline-block overflow-hidden rounded-full bg-gradient-to-r from-[#10b981] to-[#065f46] px-12 py-6 text-xl font-semibold text-white shadow-2xl shadow-[#10b981]/50 transition-all duration-300 hover:scale-105 hover:shadow-[#10b981]/70">
                <span class="relative z-10">Buka Ucapan Selengkapnya</span>
                <div class="absolute inset-0 bg-gradient-to-r from-[#facc15]/20 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
            </a>

            <div class="mt-12 flex justify-center gap-2">
                <div class="h-3 w-3 animate-bounce rounded-full bg-[#10b981]" style="animation-delay: 0s"></div>
                <div class="h-3 w-3 animate-bounce rounded-full bg-[#facc15]" style="animation-delay: 0.2s"></div>
                <div class="h-3 w-3 animate-bounce rounded-full bg-[#10b981]" style="animation-delay: 0.4s"></div>
            </div>

        </div>
    </div>
</div>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }

    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 1s ease-out; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        const previewElement = document.getElementById('preview-content');
        try {
            const response = await fetch('/api/greetings/latest');
            const data = await response.json();
            
            if (data.success && data.data) {
                previewElement.classList.remove('animate-pulse');
                previewElement.textContent = `"${data.data.title}"`;
            } else {
                previewElement.textContent = 'Belum ada ucapan masuk';
            }
        } catch (e) {
            previewElement.classList.remove('animate-pulse');
            previewElement.textContent = 'Gagal memuat ucapan';
        }
    });
</script>
@endsection