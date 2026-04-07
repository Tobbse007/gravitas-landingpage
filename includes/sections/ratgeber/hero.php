<!-- ══════════════════════════════════════════════════════════════
     HERO
     ══════════════════════════════════════════════════════════════ -->
<section class="relative bg-[#F9F8F5] overflow-hidden flex flex-col">

    <!-- Animated Blobs -->
    <div class="absolute top-[-10%] right-[-5%] w-[800px] h-[800px] bg-accent/10 rounded-full blur-[200px] pointer-events-none hero-blob-1"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-[600px] h-[600px] bg-primary/[0.03] rounded-full blur-[150px] pointer-events-none hero-blob-2"></div>
    <div class="absolute top-[30%] left-[20%] w-[400px] h-[400px] bg-accent/[0.06] rounded-full blur-[180px] pointer-events-none hero-blob-3"></div>

    <!-- Header / Logo Banner -->
    <header class="relative z-20 w-full bg-primary">
        <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 py-4 lg:py-5 flex items-center justify-center relative"
             x-data="{ s: false }" x-init="setTimeout(() => s = true, 50)">
            <a href="https://gravitas-invest.de" class="absolute left-5 sm:left-8 lg:left-20 xl:left-32 2xl:left-48 text-white/50 text-xs sm:text-sm font-light hover:text-white/80 transition-all duration-700 flex items-center gap-1.5"
               :class="s ? 'opacity-100' : 'opacity-0'" style="transition-delay: 0.2s">
                <i class="ph-bold ph-arrow-left text-sm"></i>
                <span class="hidden sm:inline">Zur Website</span>
            </a>
            <a href="https://gravitas-invest.de" class="inline-block transition-all duration-1000 ease-out hover:opacity-60"
               :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-4'">
                <img src="https://gravitas-invest.de/wp-content/uploads/2024/03/Gravitas-Invest-Logo-Side.png"
                     alt="Gravitas Invest" class="h-7 lg:h-9 w-auto object-contain brightness-0 invert">
            </a>
        </div>
    </header>

    <!-- Main Content Area -->
    <div class="relative z-10 py-4 sm:py-8 lg:py-10">
        <div class="max-w-[1920px] mx-auto w-full px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48">

            <div class="grid lg:grid-cols-2 gap-5 sm:gap-8 lg:gap-16 items-center"
                 x-data="{ s: false }" x-init="setTimeout(() => s = true, 300)">

                <!-- Linke Spalte: Text + CTA -->
                <div class="order-2 lg:order-1"
                     x-data="{ m: false }"
                     x-init="setTimeout(() => m = true, 300)"
                     x-intersect.once.threshold.10="m = true">

                    <!-- Tag -->
                    <div class="flex items-center gap-3 mb-3 sm:mb-4 overflow-hidden">
                        <span class="text-accent font-bold tracking-[0.15em] uppercase text-xs sm:text-sm flex items-center gap-2 transition-all duration-700"
                              :class="m ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                              style="transition-timing-function: cubic-bezier(0.23,1,0.32,1); transition-delay: 0.1s">
                            <i class="ph-bold ph-book-open text-sm"></i> Für Angestellte &amp; Selbständige
                        </span>
                    </div>

                    <!-- Headline Desktop -->
                    <h1 class="hidden lg:block font-serif font-extrabold text-[2.6rem] xl:text-[3rem] text-primary leading-[1.15] tracking-tight mb-5 transition-all duration-1000 ease-out"
                        :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        style="transition-delay: 0.15s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                        Dein Finanz-Playbook<br class="hidden xl:block">für echten <span class="hero-shimmer-wrap">Vermögensaufbau.<span class="hero-shimmer-bar" aria-hidden="true"></span></span>
                    </h1>

                    <!-- Paragraph Desktop -->
                    <p class="hidden lg:block text-slate-500 text-xl font-light leading-[1.6] mb-7 max-w-xl transition-all duration-1000"
                       :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                       style="transition-delay: 0.5s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                        Vergiss veraltete Bankberater-Tipps. Das echte System für puren Vermögensaufbau, smarte Steueroptimierung und die Vermeidung von teuren Denkfehlern. 48 Seiten geballtes Praxiswissen.
                    </p>

                    <!-- Paragraph Mobile -->
                    <p class="lg:hidden text-slate-500 text-base sm:text-lg font-light leading-[1.5] mb-5 sm:mb-7 transition-all duration-800"
                       :class="m ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                       style="transition-delay: 0.2s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                        48 Seiten Praxiswissen: Vermögensaufbau, Steueroptimierung und die Denkfehler, die dich Tausende kosten.
                    </p>

                    <!-- CTA Button -->
                    <div class="transition-all duration-800"
                         :class="m ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                         style="transition-delay: 0.35s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                        <button @click="$dispatch('open-download')"
                                class="btn-lp btn-lp-accent px-8 sm:px-12 py-3.5 sm:py-5 text-sm sm:text-base lg:text-lg cursor-pointer w-full sm:w-auto hero-cta-pulse">
                            <span>E-Book kostenlos herunterladen</span>
                            <i class="ph-bold ph-arrow-right text-xl hero-arrow-bounce"></i>
                        </button>
                        <p class="text-[0.7rem] text-slate-400 mt-2 sm:mt-3 px-1">
                            Bereits 400+ Downloads · Kein Spam · Sofort in deinem Postfach.
                        </p>
                    </div>
                </div>

                <!-- Rechte Spalte: Bild + Trust-Badges -->
                <div class="order-1 lg:order-2">

                    <!-- Headline Mobile -->
                    <h1 class="lg:hidden font-serif font-extrabold text-[2.2rem] sm:text-[2.8rem] text-primary leading-[1.15] tracking-tight -mb-1 sm:mb-0 text-center transition-all duration-1000 ease-out"
                        :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        style="transition-delay: 0.1s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                        Dein Finanz-Playbook<br>für echten <span class="hero-shimmer-wrap">Vermögensaufbau.<span class="hero-shimmer-bar" aria-hidden="true"></span></span>
                    </h1>

                    <!-- E-Book Bild -->
                    <div x-data="{ si: false }" x-init="setTimeout(() => si = true, 550)"
                         class="flex flex-col items-center justify-center transition-all duration-[1.8s]"
                         :class="si ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-20 scale-90'"
                         style="transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                        <div class="overflow-hidden max-w-[340px] sm:max-w-[380px] lg:max-w-[460px] xl:max-w-[500px] mx-auto" style="margin-bottom: -120px;">
                            <img src="https://onecdn.io/media/8f84d637-9bbf-4540-ac9b-d234d5649248/xlg"
                                 alt="Das Finanz-Playbook — E-Book Cover"
                                 class="w-[calc(100%+16px)] max-w-none -ml-[8px] -mt-[60px] drop-shadow-2xl hover:scale-[1.02] transition-transform duration-700"
                                 loading="eager">
                        </div>

                        <!-- Trust-Badges -->
                        <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-3 relative z-10 mt-4 sm:mt-2 lg:-mt-4">
                            <div class="flex items-center gap-1 sm:gap-1.5 bg-white/70 backdrop-blur-sm rounded-full px-2.5 sm:px-3 py-1.5 shadow-sm transition-all duration-700"
                                 :class="si ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                                 style="transition-delay: 1.3s">
                                <i class="ph-fill ph-check-circle text-accent text-sm sm:text-base"></i>
                                <span class="text-primary font-semibold text-[11px] sm:text-sm">Kostenlos</span>
                            </div>
                            <div class="flex items-center gap-1 sm:gap-1.5 bg-white/70 backdrop-blur-sm rounded-full px-2.5 sm:px-3 py-1.5 shadow-sm transition-all duration-700"
                                 :class="si ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                                 style="transition-delay: 1.45s">
                                <i class="ph-fill ph-lightning text-accent text-sm sm:text-base"></i>
                                <span class="text-primary font-semibold text-[11px] sm:text-sm">Sofort-Download</span>
                            </div>
                            <div class="flex items-center gap-1 sm:gap-1.5 bg-white/70 backdrop-blur-sm rounded-full px-2.5 sm:px-3 py-1.5 shadow-sm transition-all duration-700"
                                 :class="si ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                                 style="transition-delay: 1.6s">
                                <i class="ph-fill ph-book-open text-accent text-sm sm:text-base"></i>
                                <span class="text-primary font-semibold text-[11px] sm:text-sm">5 Kapitel</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        /* Blob-Animationen */
        @keyframes blob-drift-1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(40px, -30px) scale(1.07); }
            66%       { transform: translate(-20px, 20px) scale(0.95); }
        }
        @keyframes blob-drift-2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(-50px, 30px) scale(1.05); }
            66%       { transform: translate(30px, -20px) scale(0.97); }
        }
        @keyframes blob-drift-3 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%       { transform: translate(60px, -40px) scale(1.1); }
        }
        .hero-blob-1 { animation: blob-drift-1 18s ease-in-out infinite; }
        .hero-blob-2 { animation: blob-drift-2 22s ease-in-out infinite; }
        .hero-blob-3 { animation: blob-drift-3 26s ease-in-out infinite; }

        /* Shimmer — translateX Overlay, zuverlässig */
        .hero-shimmer-wrap {
            position: relative;
            display: inline-block;
            color: #DBC6A9;
            overflow: visible;
        }
        .hero-shimmer-bar {
            position: absolute;
            top: -5%; bottom: -5%;
            left: 0; right: 0;
            background: linear-gradient(
                90deg,
                transparent 20%,
                rgba(255, 250, 238, 0.44) 50%,
                transparent 80%
            );
            transform: translateX(-140%);
            pointer-events: none;
            animation: shimmer-bar 8s linear infinite 1.5s;
        }
        @keyframes shimmer-bar {
            0%    { transform: translateX(-140%); }
            20%   { transform: translateX(140%); }
            20.1% { transform: translateX(-140%); }
            100%  { transform: translateX(-140%); }
        }

        /* CTA Pfeil wippt */
        @keyframes arrow-bounce {
            0%, 100% { transform: translateX(0); }
            50%       { transform: translateX(5px); }
        }
        .hero-arrow-bounce { animation: arrow-bounce 1.8s ease-in-out infinite; }

        /* CTA Button — sanfter Glow-Puls nach 1.5s */
        @keyframes cta-glow {
            0%, 100% { box-shadow: 0 4px 20px rgba(219,198,169,0.15); }
            50%       { box-shadow: 0 8px 40px rgba(219,198,169,0.5), 0 0 0 6px rgba(219,198,169,0.1); }
        }
        .hero-cta-pulse { animation: cta-glow 3s ease-in-out infinite 1.5s; }
    </style>
</section>
