<!-- ══════════════════════════════════════════════════════════════
     POPUP — Download-Formular
     ══════════════════════════════════════════════════════════════ -->
<div x-data="{ open: false }"
     x-on:open-download.window="open = true"
     x-on:keydown.escape.window="open = false">

    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 popup-overlay flex items-center justify-center p-4 sm:p-6"
         @click.self="open = false" style="display: none;">

        <!-- Mobile: slide-up, Desktop: scale -->
        <div x-show="open"
             x-transition:enter="transition ease-out duration-300 delay-75"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             class="bg-white rounded-2xl shadow-2xl w-full sm:max-w-lg relative max-h-[88vh] sm:max-h-[90vh] overflow-y-auto">

            <div class="p-6 sm:p-10 lg:p-14">

                <button @click="open = false" class="absolute top-3 right-3 sm:top-4 sm:right-4 w-9 h-9 flex items-center justify-center rounded-full hover:bg-slate-100 active:bg-slate-200 transition-colors duration-200 cursor-pointer">
                    <i class="ph-bold ph-x text-primary/40 text-base"></i>
                </button>

                <h3 class="font-serif text-[1.5rem] sm:text-3xl lg:text-4xl text-primary leading-[1.1] mb-2 sm:mb-3">Dein <span class="text-accent">Finanz-Playbook.</span></h3>
                <p class="text-slate-400 text-[13px] sm:text-base font-light mb-5 sm:mb-8">48 Seiten. Sofort in deinem Postfach. Kostenlos.</p>

                <form action="ratgeber/danke.php" method="GET" class="space-y-3 sm:space-y-4">
                    <input type="text" name="vorname" required placeholder="Dein Vorname" class="input-lp" autocomplete="given-name">
                    <input type="email" name="email" required placeholder="Deine E-Mail-Adresse" class="input-lp" autocomplete="email" inputmode="email">
                    <div class="flex items-start gap-2.5 pt-1">
                        <input type="checkbox" name="consent" required id="consent-popup"
                               class="mt-0.5 w-5 h-5 accent-[#DBC6A9] rounded flex-shrink-0">
                        <label for="consent-popup" class="text-slate-400 text-[0.7rem] sm:text-xs leading-relaxed">
                            Ich stimme zu, dass Gravitas Invest mich per E-Mail kontaktieren darf. <a href="datenschutz.php" class="text-accent hover:underline" target="_blank">Datenschutz</a>
                        </label>
                    </div>
                    <button type="submit" class="btn-lp btn-lp-accent w-full py-4 sm:py-5 text-[15px] sm:text-base">
                        <span>E-Book kostenlos anfordern</span>
                        <i class="ph-bold ph-arrow-right text-lg"></i>
                    </button>
                </form>

                <p class="text-slate-300 text-[0.6rem] sm:text-[0.65rem] mt-3 text-center">Kein Spam, kein Abo. Abmeldung jederzeit.</p>
            </div>

        </div>
    </div>
</div>
