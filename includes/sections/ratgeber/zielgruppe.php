<!-- ══════════════════════════════════════════════════════════════
     FÜR WEN IST DIESES E-BOOK? — 3 Zielgruppen-Karten
     ══════════════════════════════════════════════════════════════ -->
<section class="relative pt-10 pb-2 sm:pt-16 sm:pb-4 lg:pt-28 lg:pb-6 bg-white overflow-hidden">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-accent/[0.04] rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">

        <!-- Section Header — zentriert -->
        <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true" class="text-center max-w-2xl mx-auto mb-10 lg:mb-14">
            <span class="text-accent font-bold tracking-[0.2em] uppercase text-xs block mb-4 transition-all duration-700 ease-out"
                  :class="s ? 'opacity-100' : 'opacity-0'">Zielgruppe</span>
            <h2 class="font-serif text-[1.75rem] sm:text-3xl lg:text-5xl text-primary leading-[1.1] transition-all duration-700 ease-out"
                :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                Für wen ist dieses <span class="text-accent">E-Book?</span>
            </h2>
        </div>

        <!-- 3 Karten -->
        <div class="grid md:grid-cols-3 gap-5 lg:gap-8 max-w-5xl mx-auto">

            <?php
            $personas = [
                [
                    'icon'  => 'ph-graduation-cap',
                    'title' => 'Berufseinsteiger',
                    'text'  => 'Du bist zwischen 20 und 30, verdienst dein erstes richtiges Geld — und fragst dich, was du damit machen sollst? Das hier ist dein Startpunkt.',
                ],
                [
                    'icon'  => 'ph-briefcase',
                    'title' => 'Arbeitnehmer & Selbstständige',
                    'text'  => 'Du verdienst gut, aber dein Geld liegt auf dem Girokonto oder steckt in teuren Fonds? Hier lernst du, wie du mehr daraus machst.',
                ],
                [
                    'icon'  => 'ph-receipt',
                    'title' => 'Steuer-Optimierer',
                    'text'  => 'Du willst wissen, welche Steuervorteile du als Angestellter oder Selbstständiger nutzen kannst? Kapitel 3 allein lohnt sich.',
                ],
            ];
            foreach ($personas as $pi => $p): ?>

            <div x-data="{ s: false }" x-intersect.threshold.0.2="s = true"
                 class="bg-[#F9F8F5] rounded-2xl p-5 sm:p-6 lg:p-8 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 style="transition-delay: <?= $pi * 0.1 ?>s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">

                <div class="flex items-center gap-3 mb-4">
                    <i class="ph-fill <?= $p['icon'] ?> text-accent text-2xl lg:text-3xl"></i>
                    <h3 class="font-serif text-xl lg:text-2xl text-primary font-bold leading-snug"><?= $p['title'] ?></h3>
                </div>
                <p class="text-slate-500 font-light leading-relaxed text-base"><?= $p['text'] ?></p>
            </div>

            <?php endforeach; ?>
        </div>

        <!-- CTA -->
        <div x-data="{ s: false }" x-intersect.threshold.0.3="s = true"
             class="text-center mt-12 lg:mt-16 transition-all duration-700 ease-out"
             :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'">
            <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 sm:px-12 py-4 sm:py-5 text-sm sm:text-base lg:text-lg cursor-pointer w-full sm:w-auto">
                <span>E-Book kostenlos herunterladen</span>
                <i class="ph-bold ph-arrow-right text-xl"></i>
            </button>
            <p class="text-slate-400 text-xs mt-3">Bereits <span class="font-bold text-slate-500">400+</span> Downloads · Kostenlos · Kein Abo</p>
        </div>
    </div>
</section>
