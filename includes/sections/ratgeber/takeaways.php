<!-- ══════════════════════════════════════════════════════════════
     DAS NIMMST DU MIT — Desktop: 3 Karten / Mobile: Timeline
     ══════════════════════════════════════════════════════════════ -->
<section class="relative pt-4 pb-6 sm:pt-6 sm:pb-10 lg:pt-8 lg:pb-16 bg-[#F9F8F5] overflow-hidden">
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-accent/[0.04] rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">

        <?php
        $cards = [
            [
                'img'   => $rp . 'assets/images/ratgeber/takeaways/3d_piechart-removebg-preview.png',
                'title' => 'Du strukturierst dein Geld wie ein Profi',
                'desc'  => 'Kein Blindflug mehr am Monatsende. Du lernst das exakte Kontensystem kennen, mit dem du deinen Vermögensaufbau vollautomatisierst.',
            ],
            [
                'img'   => $rp . 'assets/images/ratgeber/takeaways/3d_documents-removebg-preview.png',
                'title' => 'Du erkennst teure Kostenfallen sofort',
                'desc'  => 'Ausgabeaufschläge, intransparente Steuern und versteckte Gebühren fressen oft ein Drittel der Rendite. Danach bist du immun dagegen.',
            ],
            [
                'img'   => $rp . 'assets/images/ratgeber/takeaways/3d_barchart_plan-removebg-preview.png',
                'title' => 'Du investierst mit einem Plan, nicht auf Hoffnung',
                'desc'  => 'Wissenschaftlich fundierte Methoden statt Bauchgefühl. Dieselben Prinzipien, nach denen auch institutionelle Anleger arbeiten.',
            ],
        ];
        ?>

        <!-- Section Header -->
        <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true" class="text-center max-w-2xl mx-auto mb-6 lg:mb-12">
            <h2 class="font-serif text-[1.75rem] sm:text-3xl lg:text-5xl text-primary leading-[1.15] lg:leading-[1.1] transition-all duration-700 ease-out"
                :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'">
                Das nimmst du aus dem <span class="text-accent whitespace-nowrap">E&#8209;Book</span> mit.
            </h2>
        </div>

        <!-- ========== MOBILE: Timeline mit Bildern + Zeitstrahl ========== -->
        <div class="block md:hidden">

            <div class="relative"
                 x-data="{ progress: 0, hit0: false, hit1: false, hit2: false }"
                 x-init="
                     let update = () => {
                         let rect = $el.getBoundingClientRect();
                         let center = window.innerHeight / 2;
                         let filled = center - rect.top;
                         progress = Math.max(0, Math.min(100, (filled / rect.height) * 100));
                         let earlyTrigger = window.innerHeight * 0.75;
                         $el.querySelectorAll('[data-circle]').forEach((c, i) => {
                             let cy = c.getBoundingClientRect().top + c.getBoundingClientRect().height / 2;
                             if (cy <= earlyTrigger) {
                                 if (i === 0) hit0 = true;
                                 if (i === 1) hit1 = true;
                                 if (i === 2) hit2 = true;
                             }
                         });
                     };
                     update();
                     window.addEventListener('scroll', update, { passive: true });
                 ">
                <!-- Hintergrundlinie (grau, durchgehend) -->
                <div class="absolute left-[13px] top-0 bottom-0 w-[2px] bg-slate-200"></div>
                <!-- Fortschrittslinie (accent, scroll-gesteuert) -->
                <div class="absolute left-[13px] top-0 w-[2px] bg-accent" :style="`height: ${progress}%`"></div>

                <?php foreach ($cards as $ci => $card):
                    $hitVar = 'hit' . $ci;
                ?>
                <div class="relative flex gap-4 <?= $ci < count($cards) - 1 ? 'pb-6' : '' ?>">

                    <!-- LINKS: Kreis auf der Linie -->
                    <div class="relative flex flex-col items-center" style="width: 28px; flex-shrink: 0">
                        <div class="flex-grow"></div>

                        <!-- Kreis / Checkmark -->
                        <div data-circle
                             class="w-7 h-7 rounded-full border-2 flex items-center justify-center flex-shrink-0 relative z-10 transition-all duration-500"
                             :class="<?= $hitVar ?> ? 'bg-accent border-accent scale-110 shadow-[0_0_0_4px_rgba(219,198,169,0.25)]' : 'bg-[#F9F8F5] border-slate-300 scale-90'">
                            <i class="ph-bold ph-check text-white text-[10px] transition-all duration-500"
                               :class="<?= $hitVar ?> ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"></i>
                        </div>

                        <div class="flex-grow"></div>
                    </div>

                    <!-- RECHTS: Bild + Text -->
                    <div class="flex-1 min-w-0">
                        <!-- Bild zentriert und groß — erscheint früher als Text -->
                        <div class="flex justify-center mb-3 transition-all duration-600"
                             :class="<?= $hitVar ?> ? 'opacity-100 scale-100' : 'opacity-0 scale-95'"
                             style="transition-delay: 0s">
                            <img src="<?= $card['img'] ?>" alt="<?= $card['title'] ?>"
                                 class="w-[200px] h-auto" loading="lazy">
                        </div>

                        <!-- Text -->
                        <div class="transition-all duration-500"
                             :class="<?= $hitVar ?> ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-4'"
                             style="transition-delay: 0.15s">
                            <h3 class="font-serif text-[15px] text-primary font-bold mb-1 leading-snug"><?= $card['title'] ?></h3>
                            <p class="text-slate-500 text-[13px] font-light leading-relaxed"><?= $card['desc'] ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- CTA Mobile -->
            <div x-data="{ s: false }" x-intersect.threshold.0.3="s = true"
                 class="mt-7 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'">
                <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 py-3.5 text-sm cursor-pointer w-full">
                    <span>E-Book kostenlos herunterladen</span>
                    <i class="ph-bold ph-arrow-right text-lg"></i>
                </button>
                <p class="text-slate-400 text-[11px] mt-2 text-center">Bereits <span class="font-bold text-slate-500">400+</span> Downloads · Kostenlos · Kein Abo</p>
            </div>
        </div>

        <!-- ========== DESKTOP: 3 Karten mit Bildern ========== -->
        <div class="hidden md:grid md:grid-cols-3 gap-6 sm:gap-8 lg:gap-10 max-w-5xl mx-auto">
            <?php foreach ($cards as $ci => $card): ?>
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
                 class="transition-all duration-700"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 style="transition-delay: <?= $ci * 0.12 ?>s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">

                <div class="mb-4 flex justify-center w-full overflow-visible">
                    <img src="<?= $card['img'] ?>" alt="<?= $card['title'] ?>"
                         class="w-full h-auto max-w-[280px] lg:max-w-[340px] transform hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>

                <h3 class="font-serif text-xl lg:text-2xl text-primary font-bold mb-3 leading-snug"><?= $card['title'] ?></h3>
                <p class="text-slate-500 font-light leading-relaxed text-sm lg:text-base"><?= $card['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA Desktop -->
        <div x-data="{ s: false }" x-intersect.threshold.0.3="s = true"
             class="hidden md:block text-center mt-14 lg:mt-20 transition-all duration-700 ease-out"
             :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'">
            <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-12 py-5 text-lg cursor-pointer">
                <span>E-Book kostenlos herunterladen</span>
                <i class="ph-bold ph-arrow-right text-xl"></i>
            </button>
            <p class="text-slate-400 text-xs mt-3">Bereits <span class="font-bold text-slate-500">400+</span> Downloads · Kostenlos · Kein Abo</p>
        </div>
    </div>
</section>
