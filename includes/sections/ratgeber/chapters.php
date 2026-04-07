<!-- ══════════════════════════════════════════════════════════════
     BLICK INS E-BOOK — Bild links, Accordion rechts mit Stichpunkten
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-12 sm:py-16 lg:py-22 bg-primary overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
    <div class="absolute top-1/4 right-0 w-[500px] h-[500px] bg-accent/[0.04] rounded-full blur-[200px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">

        <?php
        $chapters = [
            [
                'title' => 'Dein Finanz-Kompass',
                'teaser' => 'Wo stehst du wirklich?',
                'intro' => 'Bevor du investierst, musst du wissen, wo du stehst.',
                'points' => [
                    'Deine tatsächlichen Einnahmen und Ausgaben analysieren',
                    'Sparquote und Vermögensbilanz aufstellen',
                    'Finanzielle Ziele definieren, die zu deinem Leben passen',
                ],
            ],
            [
                'title' => 'Vermögensaufbau mit System',
                'teaser' => 'Die Strategie, die zu dir passt.',
                'intro' => 'Welche Anlagestrategien funktionieren wirklich?',
                'points' => [
                    'ETF-Sparplan vs. Einzelaktien — was passt zu dir',
                    'Mit 200 € im Monat ein sechsstelliges Vermögen aufbauen',
                    'Risiko richtig einschätzen und Diversifikation nutzen',
                ],
            ],
            [
                'title' => 'Steuern & versteckte Kosten',
                'teaser' => 'Renditekiller aufdecken.',
                'intro' => 'Die meisten verlieren jedes Jahr Geld, ohne es zu merken.',
                'points' => [
                    'Versteckte Gebühren in Finanzprodukten erkennen',
                    'Steuervorteile nutzen, die kaum jemand kennt',
                    'Depotstruktur optimieren und Kosten senken',
                ],
            ],
            [
                'title' => 'Immobilien als Hebel',
                'teaser' => 'Einstieg, Finanzierung, Cashflow.',
                'intro' => 'Immobilien können ein starker Hebel sein — wenn die Zahlen stimmen.',
                'points' => [
                    'Immobilien realistisch bewerten und Rendite berechnen',
                    'Finanzierungsmodelle verstehen und vergleichen',
                    'Die eine Kennzahl, die dir sofort zeigt, ob es sich lohnt',
                ],
            ],
            [
                'title' => 'Denkfehler beim Investieren',
                'teaser' => 'Die Fallen, in die 95 % tappen.',
                'intro' => 'Dein Kopf ist beim Investieren oft dein größter Feind.',
                'points' => [
                    'Loss Aversion, Herdentrieb und Overconfidence erkennen',
                    'Emotionale Entscheidungen vermeiden',
                    'Konkrete Strategien für rationaleres Investieren',
                ],
            ],
        ];
        ?>

        <div x-data="{ active: null, s: false }" x-intersect.threshold.0.15="s = true">

            <!-- Section Header — Titel links, Beschreibung rechts -->
            <div class="mb-6 lg:mb-8">
                <div class="flex items-center gap-4 mb-5 transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-6'">
                    <div class="w-10 h-1 bg-accent rounded-full"></div>
                    <span class="text-accent font-bold tracking-[0.2em] uppercase text-xs">Kapitelübersicht</span>
                </div>
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 lg:gap-12">
                    <h2 class="font-serif text-3xl lg:text-5xl text-white leading-[1.1] transition-all duration-700 ease-out"
                        :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                        Ein Blick ins <span class="text-accent">E-Book.</span>
                    </h2>
                    <p class="text-white/40 text-sm lg:text-base font-light leading-relaxed max-w-md lg:text-right lg:pb-1 transition-all duration-700 ease-out"
                       :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.14s">
                        5 Kapitel, die dich Schritt für Schritt vom Finanz-Einsteiger zum souveränen Investor machen.
                    </p>
                </div>
            </div>

            <!-- Bild: Auf Mobile zwischen Header und Accordion, auf Desktop im Grid links -->
            <div class="flex lg:hidden items-center justify-center mb-8 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                 style="transition-delay: 0.15s">
                <div class="rounded-2xl overflow-hidden max-w-[280px] sm:max-w-[340px] mx-auto">
                    <img src="https://onecdn.io/media/d3a029d4-97bb-42c5-bca3-80aecf9a2bf8/lg"
                         alt="Blick ins Finanz-Playbook"
                         class="w-full h-auto" loading="lazy">
                </div>
            </div>

            <div class="grid lg:grid-cols-[1fr_1.1fr] gap-10 lg:gap-14 items-center">

                <!-- Links: Bild (nur Desktop) -->
                <div class="hidden lg:flex items-center justify-center transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                     style="transition-delay: 0.15s">
                    <div class="rounded-2xl overflow-hidden max-w-[440px] mx-auto">
                        <img src="https://onecdn.io/media/d3a029d4-97bb-42c5-bca3-80aecf9a2bf8/lg"
                             alt="Blick ins Finanz-Playbook"
                             class="w-full h-auto" loading="lazy">
                    </div>
                </div>

                <!-- Rechts: Kapitel-Accordion mit Stichpunkten -->
                <div class="space-y-0">
                    <?php foreach ($chapters as $chi => $ch): ?>
                    <div class="border-b border-white/8 transition-all duration-700 ease-out"
                         :class="s ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-6'"
                         style="transition-delay: <?= 0.1 + $chi * 0.05 ?>s">

                        <button @click="active = active === <?= $chi ?> ? null : <?= $chi ?>"
                                class="w-full flex items-center justify-between py-5 lg:py-6 text-left cursor-pointer group">
                            <div class="flex items-center gap-3 sm:gap-5">
                                <span class="font-serif text-sm font-bold w-7 flex-shrink-0 transition-colors duration-300"
                                      :class="active === <?= $chi ?> ? 'text-accent' : 'text-white/20'"><?= str_pad($chi + 1, 2, '0', STR_PAD_LEFT) ?></span>
                                <div>
                                    <span class="font-serif text-base lg:text-lg font-bold block transition-colors duration-300"
                                          :class="active === <?= $chi ?> ? 'text-white' : 'text-white/60 group-hover:text-white/80'"><?= $ch['title'] ?></span>
                                    <span class="text-white/25 text-sm font-light mt-0.5 block"><?= $ch['teaser'] ?></span>
                                </div>
                            </div>
                            <i class="ph-bold ph-caret-down text-white/25 text-sm flex-shrink-0 ml-4 transition-transform duration-300"
                               :class="active === <?= $chi ?> ? 'rotate-180 !text-accent' : ''"></i>
                        </button>

                        <div x-show="active === <?= $chi ?>" x-collapse>
                            <div class="pl-6 sm:pl-12 pb-5 sm:pb-6">
                                <p class="text-white/50 font-light leading-relaxed text-[0.95rem] lg:text-base mb-3"><?= $ch['intro'] ?></p>
                                <ul class="space-y-1.5">
                                    <?php foreach ($ch['points'] as $point): ?>
                                    <li class="flex items-start gap-3">
                                        <i class="ph-bold ph-caret-right text-accent text-[0.6rem] mt-[7px] flex-shrink-0"></i>
                                        <span class="text-white/60 text-[0.95rem] lg:text-base font-light leading-snug"><?= $point ?></span>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- CTA -->
                    <div class="pt-8 transition-all duration-700 ease-out"
                         :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                         style="transition-delay: 0.4s">
                        <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-10 py-4 text-[0.95rem] cursor-pointer">
                            Jetzt kostenlos herunterladen
                            <i class="ph-bold ph-arrow-right text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
