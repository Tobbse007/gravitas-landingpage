<!-- ══════════════════════════════════════════════════════════════
     FAQ — Titel zentriert, 2-Spalten Grid
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-12 sm:py-16 lg:py-20 bg-[#F9F8F5] overflow-hidden"
         x-data="{
             row1: false, row2: false, row3: false, row4: false,
             faq0: false, faq1: false, faq2: false, faq3: false, faq4: false, faq5: false, faq6: false, faq7: false,
             isMobile: window.innerWidth < 768,
             toggle(idx) {
                 if (this.isMobile) {
                     let key = 'faq' + idx;
                     this[key] = !this[key];
                 } else {
                     let row = Math.floor(idx / 2) + 1;
                     this['row' + row] = !this['row' + row];
                 }
             },
             isOpen(idx) {
                 if (this.isMobile) return this['faq' + idx];
                 let row = Math.floor(idx / 2) + 1;
                 return this['row' + row];
             }
         }"
         @resize.window="isMobile = window.innerWidth < 768">

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">
        <div class="max-w-5xl mx-auto">

            <!-- Header zentriert -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true" class="text-center mb-6 lg:mb-8">
                <span class="text-[#A2A3A6] font-bold tracking-[0.2em] uppercase text-xs mb-3 block transition-all duration-700 ease-out"
                      :class="s ? 'opacity-100' : 'opacity-0'">FAQ</span>
                <h2 class="font-serif text-[1.75rem] sm:text-3xl lg:text-4xl text-primary transition-all duration-700 ease-out"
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
                    ['q' => 'Warum ist das E-Book kostenlos?', 'a' => 'Weil wir damit zeigen wollen, wie wir arbeiten. Wer danach tiefer einsteigen will, kann ein kostenloses Erstgespräch buchen. Das E-Book ist unser Einstieg — ohne Haken.'],
                    ['q' => 'In welchem Format bekomme ich es?', 'a' => 'Als PDF direkt per E-Mail. Du kannst es auf dem Handy, Tablet oder Laptop lesen — auch offline.'],
                    ['q' => 'Wie lange dauert es, das E-Book zu lesen?', 'a' => 'Etwa 45 bis 60 Minuten. Du kannst es aber auch kapitelweise lesen, jedes Kapitel steht für sich.'],
                    ['q' => 'Wer steckt hinter Gravitas Invest?', 'a' => 'Ein Team aus unabhängigen Finanzberatern in Saarbrücken mit Fokus auf Vermögensaufbau, Immobilien und Steueroptimierung. Mehr als 500 Kunden vertrauen uns.'],
                ];
                foreach ($faqs as $fi => $faq):
                    $row = floor($fi / 2) + 1;
                ?>
                <div class="bg-primary rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-500 shadow-md"
                     :class="[
                         isOpen(<?= $fi ?>) ? 'shadow-2xl ring-1 ring-accent/30 z-10 relative' : '',
                         s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'
                     ]"
                     style="transition-delay: <?= $fi * 0.06 ?>s">
                    <button @click="toggle(<?= $fi ?>)"
                            class="w-full px-5 lg:px-6 py-5 flex items-center justify-between text-left focus:outline-none group cursor-pointer">
                        <span class="font-bold text-sm lg:text-[0.95rem] text-white pr-4 transition-colors duration-300 group-hover:text-accent"
                              :class="isOpen(<?= $fi ?>) ? '!text-accent' : ''"><?= $faq['q'] ?></span>
                        <div class="w-8 h-8 rounded-full bg-accent/10 flex items-center justify-center shrink-0 transition-all duration-500"
                             :class="isOpen(<?= $fi ?>) ? 'rotate-180 bg-accent/20 text-accent' : 'text-accent group-hover:bg-accent/20 group-hover:scale-110'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>
                    <div x-show="isOpen(<?= $fi ?>)" x-collapse.duration.400ms>
                        <div class="px-5 lg:px-6 pb-5 text-white/75 leading-relaxed font-light border-t border-white/10 pt-3 text-[0.9rem] lg:text-base">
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
        <p class="text-slate-400/50 text-xs text-center leading-relaxed">
            Hinweis: Das E-Book dient zu Informationszwecken und ersetzt keine individuelle Finanz-, Steuer- oder Rechtsberatung.
        </p>
    </div>
</section>
