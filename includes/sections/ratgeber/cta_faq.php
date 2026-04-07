<!-- ══════════════════════════════════════════════════════════════
     FINAL CTA — Blauer Hintergrund, kreatives Design
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-14 sm:py-20 lg:py-28 bg-primary overflow-hidden">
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


<!-- ══════════════════════════════════════════════════════════════
     FAQ — Titel zentriert, 2×2 Grid darunter
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-12 lg:py-16 bg-[#F6F6F6] overflow-hidden" x-data="{ row1: false, row2: false, row3: false, row4: false }">

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">
        <div class="max-w-5xl mx-auto">

            <!-- Header zentriert -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true" class="text-center mb-6 lg:mb-8">
                <span class="text-[#A2A3A6] font-bold tracking-[0.2em] uppercase text-xs mb-3 block transition-all duration-700 ease-out"
                      :class="s ? 'opacity-100' : 'opacity-0'">FAQ</span>
                <h2 class="font-serif text-2xl lg:text-4xl text-primary transition-all duration-700 ease-out"
                    :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.06s">
                    Häufig gestellte <span class="text-accent">Fragen</span>
                </h2>
            </div>

            <!-- FAQ 2×2 Grid — Paare öffnen sich gleichzeitig -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
                 class="grid md:grid-cols-2 gap-4">

                <?php
                $faqs = [
                    ['q' => 'Ist das E-Book wirklich kostenlos?', 'a' => 'Ja, komplett. Kein Haken, keine Kreditkarte, kein Abo. Du gibst deine E-Mail ein und bekommst es sofort.'],
                    ['q' => 'Was passiert mit meinen Daten?', 'a' => 'Wir schicken dir das E-Book und gelegentlich Finanz-Tipps per Mail. Abmelden geht jederzeit mit einem Klick. Kein Spam, keine Weitergabe.'],
                    ['q' => 'Brauche ich Vorwissen?', 'a' => 'Nein. Das E-Book startet bei null. Wenn du schon Erfahrung hast, findest du trotzdem neue Perspektiven.'],
                    ['q' => 'Ersetzt das E-Book eine Beratung?', 'a' => 'Nein. Es gibt dir das Wissen für bessere Entscheidungen. Danach kannst du ein kostenloses Erstgespräch buchen.'],
                    ['q' => 'Für wen ist das E-Book gedacht?', 'a' => 'Für alle zwischen 20 und 40, die ihr Geld endlich sinnvoll anlegen wollen. Egal ob Berufseinsteiger oder schon ein paar Jahre im Job.'],
                    ['q' => 'In welchem Format bekomme ich es?', 'a' => 'Als PDF direkt per E-Mail. Du kannst es auf dem Handy, Tablet oder Laptop lesen — auch offline.'],
                    ['q' => 'Wie lange dauert es, das E-Book zu lesen?', 'a' => 'Etwa 45 bis 60 Minuten. Du kannst es aber auch kapitelweise lesen, jedes Kapitel steht für sich.'],
                    ['q' => 'Wer steckt hinter Gravitas Invest?', 'a' => 'Ein Team aus unabhängigen Finanzberatern mit über 10 Jahren Erfahrung. Wir arbeiten auf Honorarbasis, nicht auf Provisionsbasis.'],
                ];
                foreach ($faqs as $fi => $faq):
                    $row = floor($fi / 2) + 1;
                ?>
                <div class="bg-primary rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-500 shadow-md"
                     :class="[
                         row<?= $row ?> ? 'shadow-2xl ring-1 ring-accent/30 z-10 relative' : '',
                         s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'
                     ]"
                     style="transition-delay: <?= $fi * 0.06 ?>s">
                    <button @click="row<?= $row ?> = !row<?= $row ?>"
                            class="w-full px-5 lg:px-6 py-5 flex items-center justify-between text-left focus:outline-none group cursor-pointer">
                        <span class="font-bold text-sm lg:text-[0.95rem] text-white pr-4 transition-colors duration-300 group-hover:text-accent"
                              :class="row<?= $row ?> ? '!text-accent' : ''"><?= $faq['q'] ?></span>
                        <div class="w-8 h-8 rounded-full bg-accent/10 flex items-center justify-center shrink-0 transition-all duration-500"
                             :class="row<?= $row ?> ? 'rotate-180 bg-accent/20 text-accent' : 'text-accent group-hover:bg-accent/20 group-hover:scale-110'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>
                    <div x-show="row<?= $row ?>" x-collapse.duration.400ms>
                        <div class="px-5 lg:px-6 pb-5 text-white/75 leading-relaxed font-light border-t border-white/10 pt-3 text-sm">
                            <?= $faq['a'] ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>

    <!-- Disclaimer -->
    <div class="max-w-5xl mx-auto px-5 sm:px-8 lg:px-16 mt-6 sm:mt-8">
        <p class="text-slate-400/50 text-[0.6rem] text-center leading-relaxed">
            Hinweis: Das E-Book dient zu Informationszwecken und ersetzt keine individuelle Finanz-, Steuer- oder Rechtsberatung.
        </p>
    </div>
</section>
