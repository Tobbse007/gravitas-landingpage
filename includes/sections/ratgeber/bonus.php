<!-- ══════════════════════════════════════════════════════════════
     BONUS-MATERIAL — 2 Boxen, warmer BG, Bild + Text abwechselnd
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-6 sm:py-10 lg:py-16 bg-[#F9F8F5] overflow-hidden">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-accent/[0.04] rounded-full blur-[150px] pointer-events-none"></div>
    <div class="absolute bottom-[-80px] left-[-80px] w-[400px] h-[400px] bg-primary/[0.02] rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">

        <!-- Section Header -->
        <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
             class="text-center max-w-2xl mx-auto mb-6 sm:mb-8 lg:mb-12">

            <h2 class="font-serif text-[1.75rem] sm:text-3xl lg:text-5xl text-primary leading-[1.1] transition-all duration-700 ease-out"
                :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                Du bekommst noch <span class="text-accent">mehr.</span>
            </h2>

            <p class="text-slate-400 text-sm lg:text-base font-light mt-3 lg:mt-4 transition-all duration-700 ease-out max-w-lg mx-auto"
               :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.14s">
                Im Playbook stecken zwei Extras, die du sofort einsetzen kannst.
            </p>
        </div>

        <!-- Bonus-Boxen -->
        <div class="max-w-5xl mx-auto space-y-5 sm:space-y-6 lg:space-y-10">

            <!-- ═══ BOX 1: Bild links, Text rechts ═══ -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
                 class="bg-white rounded-2xl lg:rounded-3xl border border-slate-200/80 overflow-hidden transition-all duration-700"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 style="transition-timing-function: cubic-bezier(0.23,1,0.32,1)">

                <div class="grid lg:grid-cols-[0.9fr_1.1fr] items-center">

                    <!-- Bild links -->
                    <div class="bg-primary/[0.03] p-6 sm:p-8 lg:p-10 flex items-center justify-center transition-all duration-700"
                         :class="s ? 'opacity-100 scale-100' : 'opacity-0 scale-95'" style="transition-delay: 0.1s">
                        <div class="relative w-full max-w-[280px] sm:max-w-[320px] lg:max-w-none">
                            <div class="aspect-[4/3] rounded-xl lg:rounded-2xl bg-primary/5 flex items-center justify-center overflow-hidden">
                                <div class="text-center">
                                    <div class="w-14 h-14 sm:w-20 sm:h-20 lg:w-24 lg:h-24 rounded-2xl bg-accent/15 flex items-center justify-center mx-auto mb-2 sm:mb-3 lg:mb-4">
                                        <i class="ph-duotone ph-receipt text-accent text-2xl sm:text-4xl lg:text-5xl"></i>
                                    </div>
                                    <span class="text-primary/20 font-bold text-[9px] sm:text-[10px] lg:text-xs uppercase tracking-widest">Checkliste</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Text rechts -->
                    <div class="px-5 pb-5 pt-1 sm:p-7 lg:p-10 xl:p-12">
                        <span class="text-accent font-bold text-[10px] lg:text-xs uppercase tracking-[0.15em] mb-1.5 sm:mb-2 block transition-all duration-700 ease-out"
                              :class="s ? 'opacity-100' : 'opacity-0'" style="transition-delay: 0.12s">Bonus #1</span>

                        <h3 class="font-serif text-lg sm:text-2xl lg:text-[1.7rem] text-primary font-bold leading-snug mb-2 sm:mb-3 transition-all duration-700 ease-out"
                            :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.15s">
                            Die Steuer-Checkliste <span class="text-accent">für Anleger</span>
                        </h3>

                        <p class="text-slate-500 text-[13px] sm:text-sm lg:text-base font-light leading-relaxed mb-4 lg:mb-6 transition-all duration-700 ease-out"
                           :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.22s">
                            Welche Freibeträge du jedes Jahr verschenkst, wo du als Angestellter oder Selbständiger sofort Geld zurückholen kannst, und wie du deine Kapitalerträge legal um bis zu <span class="text-primary font-semibold">4.000 € pro Jahr</span> steuerfrei stellst. Auf einer Seite, zum Abhaken.
                        </p>

                        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 transition-all duration-700 ease-out"
                             :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 0.3s">
                            <div class="flex items-center gap-1.5">
                                <i class="ph-fill ph-lightning text-accent text-sm"></i>
                                <span class="text-primary text-xs sm:text-sm font-medium">Sofortiger Zugriff</span>
                            </div>
                            <span class="inline-block px-2.5 sm:px-3 py-0.5 sm:py-1 bg-accent/15 text-primary text-xs sm:text-sm font-bold rounded-lg border border-accent/25">Gratis</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ═══ BOX 2: Text links, Bild rechts ═══ -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
                 class="bg-white rounded-2xl lg:rounded-3xl border border-slate-200/80 overflow-hidden transition-all duration-700"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 style="transition-delay: 0.06s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">

                <div class="grid lg:grid-cols-[1.1fr_0.9fr] items-center">

                    <!-- Bild oben auf Mobile -->
                    <div class="lg:hidden bg-primary/[0.03] p-6 sm:p-8 flex items-center justify-center transition-all duration-700"
                         :class="s ? 'opacity-100 scale-100' : 'opacity-0 scale-95'" style="transition-delay: 0.1s">
                        <div class="relative w-full max-w-[280px] sm:max-w-[320px]">
                            <div class="aspect-[4/3] rounded-xl bg-primary/5 flex items-center justify-center overflow-hidden">
                                <div class="text-center">
                                    <div class="w-14 h-14 sm:w-20 sm:h-20 rounded-2xl bg-accent/15 flex items-center justify-center mx-auto mb-2 sm:mb-3">
                                        <i class="ph-duotone ph-vault text-accent text-2xl sm:text-4xl"></i>
                                    </div>
                                    <span class="text-primary/20 font-bold text-[9px] sm:text-[10px] uppercase tracking-widest">Konten-System</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Text links -->
                    <div class="px-5 pb-5 pt-1 sm:p-7 lg:p-10 xl:p-12">
                        <span class="text-accent font-bold text-[10px] lg:text-xs uppercase tracking-[0.15em] mb-1.5 sm:mb-2 block transition-all duration-700 ease-out"
                              :class="s ? 'opacity-100' : 'opacity-0'" style="transition-delay: 0.12s">Bonus #2 · Neu</span>

                        <h3 class="font-serif text-lg sm:text-2xl lg:text-[1.7rem] text-primary font-bold leading-snug mb-2 sm:mb-3 transition-all duration-700 ease-out"
                            :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.15s">
                            Das 3-Konten-System <span class="text-accent">für Autopilot</span>
                        </h3>

                        <p class="text-slate-500 text-[13px] sm:text-sm lg:text-base font-light leading-relaxed mb-4 lg:mb-6 transition-all duration-700 ease-out"
                           :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.22s">
                            Die exakte Kontostruktur, mit der du <span class="text-primary font-semibold">Sparen, Investieren und Lifestyle</span> trennst, ohne jeden Monat nachzudenken. Einmal aufsetzen, danach läuft alles automatisch. Das gleiche System, das wir unseren Kunden im Erstgespräch empfehlen.
                        </p>

                        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 transition-all duration-700 ease-out"
                             :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 0.3s">
                            <div class="flex items-center gap-1.5">
                                <i class="ph-fill ph-lightning text-accent text-sm"></i>
                                <span class="text-primary text-xs sm:text-sm font-medium">Sofortiger Zugriff</span>
                            </div>
                            <span class="inline-block px-2.5 sm:px-3 py-0.5 sm:py-1 bg-accent/15 text-primary text-xs sm:text-sm font-bold rounded-lg border border-accent/25">Gratis</span>
                        </div>
                    </div>

                    <!-- Bild rechts (nur Desktop) -->
                    <div class="hidden lg:flex bg-primary/[0.03] p-8 lg:p-10 items-center justify-center transition-all duration-700"
                         :class="s ? 'opacity-100 scale-100' : 'opacity-0 scale-95'" style="transition-delay: 0.1s">
                        <div class="relative w-full">
                            <div class="aspect-[4/3] rounded-2xl bg-primary/5 flex items-center justify-center overflow-hidden">
                                <div class="text-center">
                                    <div class="w-24 h-24 rounded-2xl bg-accent/15 flex items-center justify-center mx-auto mb-4">
                                        <i class="ph-duotone ph-vault text-accent text-5xl"></i>
                                    </div>
                                    <span class="text-primary/20 font-bold text-xs uppercase tracking-widest">Konten-System</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div x-data="{ s: false }" x-intersect.threshold.0.3="s = true"
             class="text-center mt-8 sm:mt-12 lg:mt-16 transition-all duration-700 ease-out"
             :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'">
            <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 sm:px-12 py-3.5 sm:py-5 text-sm sm:text-base lg:text-lg cursor-pointer w-full sm:w-auto">
                <span>Playbook + Bonus sichern</span>
                <i class="ph-bold ph-arrow-right text-xl"></i>
            </button>
            <p class="text-slate-400 text-[11px] lg:text-xs mt-2 lg:mt-3">Alles inklusive · Kostenlos · Kein Abo</p>
        </div>
    </div>
</section>
