@extends('layouts.app')

@section('title', 'Ucapan Idul Fitri')

@section('content')
<div id="app" class="relative min-h-screen overflow-hidden bg-[#020617] font-sans">
    
    <div class="absolute inset-0 bg-gradient-to-br from-[#022c22] via-[#065f46] to-[#10b981]/40">
        <div class="absolute inset-0 animate-pulse bg-gradient-to-tr from-[#10b981]/30 via-transparent to-[#065f46]/50"></div>
    </div>

    <div class="pointer-events-none absolute inset-0">
        <div class="animate-float-slow absolute left-10 top-10 h-3 w-3 rounded-full bg-[#10b981]/40 shadow-lg"></div>
        <div class="animate-float-fast absolute right-20 top-30 h-2 w-2 rounded-full bg-[#facc15]/40 delay-700"></div>
        <div class="absolute bottom-40 left-20 h-4 w-4 animate-bounce rounded-full bg-[#10b981]/30 delay-1000"></div>
        <div class="absolute bottom-20 right-10 h-2 w-2 animate-pulse rounded-full bg-[#6ee7b7]/50 delay-500"></div>
    </div>

    <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-10" viewBox="0 0 100 100">
        <defs>
            <pattern id="islamic-pattern-greeting" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse">
                <path d="M0 0 L5 5 L10 0 L5 10 Z" fill="#10b981" opacity="0.4"/>
            </pattern>
        </defs>
        <rect width="100" height="100" fill="url(#islamic-pattern-greeting)"/>
    </svg>

    <div class="relative z-10 flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-2xl text-center">
            
            <div class="relative mb-10 inline-block scale-90 md:scale-100">
                <div class="absolute inset-0 h-20 w-20 animate-[ping_4s_ease-in-out_infinite] rounded-full bg-[#facc15]/30 blur-2xl"></div>
                <svg class="relative z-10 h-20 w-20 drop-shadow-[0_0_20px_rgba(250,204,21,0.6)]" viewBox="0 0 100 100" fill="none">
                    <defs>
                        <linearGradient id="gold_grad_card" x1="50" y1="15" x2="50" y2="85" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#fffde7"/>
                            <stop offset="50%" stop-color="#facc15"/>
                            <stop offset="100%" stop-color="#ca8a04"/>
                        </linearGradient>
                    </defs>
                    <path d="M78.6,35.4 C70.2,21.7 54.9,13.5 38.6,15.1 C19.1,17.1 4.7,34.1 6.1,53.4 C7.6,74.7 26.6,90.4 47.7,87.6 C61.9,85.7 74.3,76.5 79.9,64.1 C68.2,70.5 53.6,69.5 42.9,61.4 C28.9,50.8 26.4,30.8 37.3,17.2 C31.6,23.5 29.8,32.4 33.1,40.8 C37.8,52.4 51.5,57.1 63.1,52.4 C68.2,50.3 72.2,46.5 74.5,41.9 L78.6,35.4 Z" fill="url(#gold_grad_card)"/>
                    <path class="animate-pulse" d="M52 24 L55 35 L66 38 L55 41 L52 52 L49 41 L38 38 L49 35 Z" fill="#fffde7"/>
                </svg>
            </div>

            <div class="relative mx-auto overflow-hidden rounded-[2.5rem] border border-[#10b981]/30 bg-gradient-to-br from-[#065f46]/60 via-[#022c22]/80 to-[#065f46]/60 p-8 shadow-2xl backdrop-blur-2xl md:p-14">
                
                <div class="absolute inset-0 animate-pulse bg-gradient-to-br from-[#10b981]/15 via-transparent to-[#facc15]/15"></div>

                <h1 id="greeting-title" class="animate-fade-in-up mb-8 bg-gradient-to-r from-[#6ee7b7] to-[#10b981] bg-clip-text text-3xl font-bold text-transparent md:text-5xl">
                    Memuat Ucapan...
                </h1>

                <div class="mb-10 flex items-center justify-center gap-4 opacity-70">
                    <div class="h-0.5 w-16 bg-gradient-to-r from-transparent to-[#10b981]"></div>
                    <div class="h-3 w-3 rotate-45 border-2 border-[#facc15] bg-transparent shadow-[0_0_8px_#facc15]"></div>
                    <div class="h-0.5 w-16 bg-gradient-to-l from-transparent to-[#10b981]"></div>
                </div>

                <div class="mb-12 space-y-6">
                    <p id="greeting-message" class="animate-fade-in-delay-1 text-lg leading-relaxed text-[#6ee7b7]/90 md:text-xl">
                        Sedang mengambil pesan ketulusan...
                    </p>
                    
                    <p id="greeting-from" class="animate-fade-in-delay-2 text-xl font-semibold text-[#facc15] md:text-2xl drop-shadow-md">
                        -
                    </p>

                    <blockquote id="greeting-quote" class="animate-fade-in-delay-3 mx-auto max-w-sm border-t border-[#10b981]/20 pt-6 text-sm italic text-[#6ee7b7]/60 md:text-base">
                        "Semoga keberkahan Idul Fitri membawa kedamaian dan kebahagiaan bagi kita semua."
                    </blockquote>
                </div>

                <div class="flex justify-center gap-3">
                    <div class="h-2 w-2 animate-bounce rounded-full bg-[#10b981]/80" style="animation-delay: 0.1s"></div>
                    <div class="h-2 w-2 animate-bounce rounded-full bg-[#facc15]/80" style="animation-delay: 0.3s"></div>
                    <div class="h-2 w-2 animate-bounce rounded-full bg-[#10b981]/80" style="animation-delay: 0.5s"></div>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-transparent via-[#facc15]/50 to-transparent blur-sm animate-pulse"></div>
            </div>

            <div class="mt-12">
                <a href="/" class="group inline-flex items-center gap-2 text-lg font-medium text-[#6ee7b7]/60 transition-all duration-300 hover:text-[#facc15]">
                    <span class="transition-transform duration-300 group-hover:-translate-x-2">←</span>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Animations */
    @keyframes float-custom { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
    .animate-float-slow { animation: float-custom 8s ease-in-out infinite; }
    .animate-float-fast { animation: float-custom 6s ease-in-out infinite reverse; }

    @keyframes fade-in-up { 
        from { opacity: 0; transform: translateY(30px); filter: blur(10px); } 
        to { opacity: 1; transform: translateY(0); filter: blur(0); } 
    }
    
    .animate-fade-in-up { animation: fade-in-up 1s cubic-bezier(0.16, 1, 0.3, 1) both; }
    .animate-fade-in-delay-1 { animation: fade-in-up 1s 0.3s cubic-bezier(0.16, 1, 0.3, 1) both; }
    .animate-fade-in-delay-2 { animation: fade-in-up 1s 0.6s cubic-bezier(0.16, 1, 0.3, 1) both; }
    .animate-fade-in-delay-3 { animation: fade-in-up 1s 0.9s cubic-bezier(0.16, 1, 0.3, 1) both; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        const titleEl = document.getElementById('greeting-title');
        const messageEl = document.getElementById('greeting-message');
        const fromEl = document.getElementById('greeting-from');

        try {
            const response = await fetch('/api/greetings/latest');
            const data = await response.json();
            
            if (data.success && data.data) {
                // Beri sedikit delay agar transisi visual terasa smooth
                setTimeout(() => {
                    titleEl.textContent = data.data.title || 'Taqabbalallahu Minna wa Minkum';
                    messageEl.textContent = data.data.message || 'Semoga Allah menerima amal ibadah kita semua.';
                    fromEl.textContent = `Dari: ${data.data.from || 'Keluarga'}`;
                }, 500);
            } else {
                throw new Error('No data');
            }
        } catch (e) {
            titleEl.textContent = 'Selamat Hari Raya';
            messageEl.textContent = 'Mohon maaf lahir dan batin atas segala kekhilafan selama ini.';
            fromEl.textContent = 'Keluarga Besar Kami';
        }
    });
</script>
@endsection