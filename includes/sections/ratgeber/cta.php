<!-- ══════════════════════════════════════════════════════════════
     FINAL CTA — Blauer Hintergrund, kreatives Design
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-10 sm:py-16 lg:py-28 bg-primary overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>

    <!-- Deko-Elemente -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-accent/[0.06] rounded-full blur-[180px] pointer-events-none"></div>
    <div class="absolute bottom-1/4 left-[-100px] w-[300px] h-[300px] bg-accent/[0.03] rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">

        <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
             class="text-center max-w-3xl mx-auto">

            <span class="text-accent font-bold text-xs uppercase tracking-[0.2em] block mb-6 transition-all duration-700 ease-out"
                  :class="s ? 'opacity-100' : 'opacity-0'" style="transition-delay: 0.05s">
                Kostenloses E-Book · 48 Seiten · 5 Kapitel
            </span>

            <h2 class="font-serif text-3xl sm:text-4xl lg:text-6xl text-white leading-[1.05] mb-4 sm:mb-5 transition-all duration-700 ease-out"
                :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.1s">
                Hol dir jetzt dein <span class="text-accent">Finanz-Playbook.</span>
            </h2>

            <p class="text-white/50 text-base sm:text-lg lg:text-xl font-light leading-relaxed mb-6 sm:mb-10 max-w-xl mx-auto transition-all duration-700 ease-out"
               :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.18s">
                Sofort in deinem Postfach. Null Euro, null Verpflichtung.
            </p>

            <!-- Download Counter -->
            <div class="flex items-center justify-center gap-3 mb-6 sm:mb-10 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 0.25s">
                <div class="flex -space-x-2">
                    <div class="w-8 h-8 rounded-full bg-accent/20 border-2 border-primary flex items-center justify-center">
                        <i class="ph-fill ph-user text-accent text-xs"></i>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-accent/15 border-2 border-primary flex items-center justify-center">
                        <i class="ph-fill ph-user text-accent/80 text-xs"></i>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-accent/10 border-2 border-primary flex items-center justify-center">
                        <i class="ph-fill ph-user text-accent/60 text-xs"></i>
                    </div>
                </div>
                <span class="text-white/50 text-sm font-light">Bereits <span class="text-accent font-bold">400+</span> Downloads</span>
            </div>

            <!-- CTA Button -->
            <div class="transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.32s">
                <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 sm:px-14 py-4 sm:py-5 text-sm sm:text-base lg:text-lg cursor-pointer w-full sm:w-auto">
                    <span>E-Book kostenlos anfordern</span>
                    <i class="ph-bold ph-arrow-right text-xl"></i>
                </button>
            </div>

            <!-- Trust Badges -->
            <div class="flex flex-wrap justify-center gap-4 sm:gap-8 mt-6 sm:mt-10 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 0.4s">
                <div class="flex items-center gap-2">
                    <i class="ph-fill ph-check-circle text-accent text-lg"></i>
                    <span class="text-white/60 text-base font-light">Kein Spam</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="ph-fill ph-check-circle text-accent text-lg"></i>
                    <span class="text-white/60 text-base font-light">Kein Abo</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="ph-fill ph-check-circle text-accent text-lg"></i>
                    <span class="text-white/60 text-base font-light">Sofort per E-Mail</span>
                </div>
            </div>
        </div>
    </div>
</section>
