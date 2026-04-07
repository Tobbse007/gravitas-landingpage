<!-- ══════════════════════════════════════════════════════════════
     LEARNINGS — 3 große Punkte + Bild
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-8 sm:py-16 lg:py-28 bg-[#F9F8F5] overflow-hidden">
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-accent/[0.04] rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">
        <div class="max-w-6xl mx-auto" x-data="{ s: false }" x-intersect.threshold.0.15="s = true">

            <!-- Grid: Learnings links, Bild rechts (Desktop) -->
            <div class="grid lg:grid-cols-2 gap-6 sm:gap-10 lg:gap-12 items-center">

                <!-- Links: Tag + Titel + Learnings -->
                <div>
                    <!-- Tag -->
                    <div class="flex items-center gap-4 mb-3 transition-all duration-700 ease-out"
                         :class="s ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-6'">
                        <div class="w-8 lg:w-10 h-[2px] lg:h-1 bg-accent rounded-full"></div>
                        <span class="text-accent font-bold tracking-[0.2em] uppercase text-[10px] lg:text-xs">Learnings</span>
                    </div>

                    <h2 class="font-serif text-[1.75rem] sm:text-3xl lg:text-5xl text-primary leading-[1.15] lg:leading-[1.1] mb-5 lg:mb-6 transition-all duration-700 ease-out"
                        :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                        Was nach dem Lesen<br><span class="text-accent">hängen bleibt.</span>
                    </h2>

                    <!-- Bild: Auf Mobile unter dem Titel -->
                    <div class="flex lg:hidden justify-center mb-6 transition-all duration-700"
                         :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                         style="transition-delay: 0.12s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                        <img src="https://onecdn.io/media/2a09da75-7fba-4beb-952f-765fa000487c/lg"
                             alt="Finanz-Playbook Learnings"
                             class="w-full max-w-[200px] sm:max-w-[280px] rounded-2xl"
                             loading="lazy">
                    </div>

                    <?php
                    $learnings = [
                        ['title' => 'Die 80/20-Wahrheit über Geldanlage', 'text' => 'Warum 80 % der Deutschen ihr Geld falsch anlegen — und was die anderen 20 % anders machen. Inklusive dem Steuervorteil, der dir pro Jahr bis zu 4.000 € bringen kann.'],
                        ['title' => 'Vermögen aufbauen mit 200 € im Monat', 'text' => 'Wie du mit einem überschaubaren Betrag ein sechsstelliges Vermögen aufbaust — ohne Risiko-Wetten. Plus: Die eine Kennzahl, die dir sofort zeigt, ob sich eine Immobilie lohnt.'],
                        ['title' => 'Dein Kopf ist dein größter Gegner', 'text' => 'Warum dein größter Feind beim Investieren nicht der Markt ist, sondern deine eigene Psychologie. Und welche konkreten Gegenstrategien wirklich funktionieren.'],
                    ];
                    ?>
                    <div class="space-y-5 sm:space-y-8">
                        <?php foreach ($learnings as $li => $l): ?>
                        <div class="flex items-start gap-3 sm:gap-4 transition-all duration-700 ease-out"
                             :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                             style="transition-delay: <?= 0.15 + $li * 0.1 ?>s">
                            <i class="ph-bold ph-check text-accent text-lg lg:text-xl flex-shrink-0 mt-0.5"></i>
                            <div>
                                <h3 class="font-serif text-base lg:text-xl text-primary font-bold mb-1 lg:mb-1.5"><?= $l['title'] ?></h3>
                                <p class="text-slate-500 text-[13px] lg:text-base font-light leading-relaxed"><?= $l['text'] ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-7 lg:mt-10 transition-all duration-700 ease-out"
                         :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.5s">
                        <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 sm:px-12 py-3.5 sm:py-5 text-sm sm:text-base lg:text-lg cursor-pointer w-full sm:w-auto">
                            <span>Playbook kostenlos holen</span>
                            <i class="ph-bold ph-arrow-right text-xl"></i>
                        </button>
                        <p class="text-slate-400 text-[11px] lg:text-xs mt-2 lg:mt-3">Bereits <span class="font-bold text-slate-500">400+</span> Downloads · Kostenlos · Kein Abo</p>
                    </div>
                </div>

                <!-- Rechts: Bild (nur Desktop) -->
                <div class="hidden lg:flex justify-center transition-all duration-700"
                     :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                     style="transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                    <img src="https://onecdn.io/media/2a09da75-7fba-4beb-952f-765fa000487c/lg"
                         alt="Finanz-Playbook Learnings"
                         class="w-full max-w-[460px] rounded-2xl"
                         loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
