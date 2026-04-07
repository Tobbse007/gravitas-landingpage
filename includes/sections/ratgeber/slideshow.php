<!-- ══════════════════════════════════════════════════════════════
     EIN BLICK INS E-BOOK — Text rechts, Endlos-Scroll links (wie Partner-Logos)
     ══════════════════════════════════════════════════════════════ -->
<section class="relative bg-primary overflow-hidden">
    <!-- Dreieck oben Mitte -->
    <div class="absolute top-0 left-0 w-full overflow-hidden leading-[0] z-20">
        <svg class="relative block w-full" style="height: 40px" viewBox="0 0 1200 40" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0 H560 L600 40 L640 0 H1200 V0 H0Z" fill="#F9F8F5"/>
        </svg>
    </div>
    <!-- Abrundung unten -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-[0] z-20">
        <svg class="relative block w-full h-[25px] lg:h-[50px]" viewBox="0 0 1200 50" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0 C300 50 900 50 1200 0 V50 H0Z" fill="#F9F8F5"/>
        </svg>
    </div>

    <div class="pt-10 sm:pt-14 lg:pt-16 pb-10 sm:pb-14 lg:pb-16">
    <div class="absolute top-1/4 right-0 w-[500px] h-[500px] bg-accent/[0.04] rounded-full blur-[200px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-[-100px] w-[400px] h-[400px] bg-accent/[0.03] rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-6 lg:px-10 xl:px-16 relative z-10">

        <?php
        $slides = [
            ['label' => 'Inhaltsverzeichnis',    'icon' => 'ph-list-bullets'],
            ['label' => 'Dein Finanz-Kompass',   'icon' => 'ph-compass'],
            ['label' => 'Vermögensaufbau',       'icon' => 'ph-chart-line-up'],
            ['label' => 'Steuern & Kosten',      'icon' => 'ph-receipt'],
            ['label' => 'Immobilien als Hebel',  'icon' => 'ph-buildings'],
            ['label' => 'Zusammenfassung',       'icon' => 'ph-bookmark-simple'],
        ];
        ?>

        <!-- === MOBILE LAYOUT (< lg): Titel → Slideshow → Text → CTA === -->
        <div class="lg:hidden" x-data="{ s: false }" x-intersect.threshold.0.15="s = true">

            <!-- Titel -->
            <div class="flex items-center gap-3 mb-4 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-6'">
                <div class="w-8 h-[2px] bg-accent rounded-full"></div>
                <span class="text-accent font-bold tracking-[0.2em] uppercase text-[10px]">Vorschau</span>
            </div>

            <h2 class="font-serif text-[1.75rem] sm:text-3xl text-white leading-[1.1] mb-6 transition-all duration-700 ease-out"
                :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                Ein Blick ins <span class="text-accent whitespace-nowrap">E&#8209;Book.</span>
            </h2>

            <!-- Slideshow -->
            <div class="mb-6 transition-all duration-700 ease-out min-w-0 overflow-hidden"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'" style="transition-delay: 0.14s">
                <div class="ebook-scroll-wrapper">
                    <div class="ebook-scroll-wrapper__inner">
                    <?php for ($set = 0; $set < 2; $set++): ?>
                    <div class="ebook-scroll-track" <?php if ($set > 0) echo 'aria-hidden="true"'; ?>>
                        <?php foreach ($slides as $si => $slide): ?>
                        <div class="ebook-scroll-card">
                            <div class="ebook-scroll-card__inner">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-accent/10 flex items-center justify-center mb-3">
                                    <i class="ph-duotone <?= $slide['icon'] ?> text-accent text-lg sm:text-xl"></i>
                                </div>
                                <p class="text-white/50 font-medium text-[10px] sm:text-xs tracking-wide leading-tight"><?= $slide['label'] ?></p>
                                <p class="text-white/20 text-[10px] mt-1 font-light">Seite <?= $si + 1 ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- Text + CTA -->
            <p class="text-white/50 text-sm sm:text-base font-light leading-relaxed mb-6 transition-all duration-700 ease-out"
               :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.2s">
                48 Seiten Praxiswissen — von Vermögensaufbau über Steueroptimierung bis hin zu Immobilien-Strategien.
            </p>

            <div class="flex items-center gap-3 mb-6 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 0.26s">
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

            <div class="transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.32s">
                <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 sm:px-12 py-3.5 sm:py-5 text-sm sm:text-base cursor-pointer w-full sm:w-auto">
                    <span>E-Book kostenlos herunterladen</span>
                    <i class="ph-bold ph-arrow-right text-xl"></i>
                </button>
                <p class="text-white/30 text-xs mt-3">Kostenlos · Kein Abo · Sofort per E-Mail</p>
            </div>
        </div>

        <!-- === DESKTOP LAYOUT (≥ lg): Original 2-Spalten === -->
        <div class="hidden lg:grid lg:grid-cols-[1.2fr_0.8fr] gap-12 items-center">

            <!-- LINKS: Endlos-Scroll (Desktop) -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
                 class="transition-all duration-700 ease-out min-w-0 overflow-hidden"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'">

                <div class="ebook-scroll-wrapper">
                    <div class="ebook-scroll-wrapper__inner">
                    <?php for ($set = 0; $set < 2; $set++): ?>
                    <div class="ebook-scroll-track" <?php if ($set > 0) echo 'aria-hidden="true"'; ?>>
                        <?php foreach ($slides as $si => $slide): ?>
                        <div class="ebook-scroll-card">
                            <div class="ebook-scroll-card__inner">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-accent/10 flex items-center justify-center mb-3">
                                    <i class="ph-duotone <?= $slide['icon'] ?> text-accent text-lg sm:text-xl"></i>
                                </div>
                                <p class="text-white/50 font-medium text-[10px] sm:text-xs tracking-wide leading-tight"><?= $slide['label'] ?></p>
                                <p class="text-white/20 text-[10px] mt-1 font-light">Seite <?= $si + 1 ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- RECHTS: Text + CTA -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true">

                <div class="flex items-center gap-4 mb-5 transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-6'">
                    <div class="w-10 h-1 bg-accent rounded-full"></div>
                    <span class="text-accent font-bold tracking-[0.2em] uppercase text-xs">Vorschau</span>
                </div>

                <h2 class="font-serif text-[1.75rem] sm:text-3xl lg:text-5xl text-white leading-[1.1] mb-5 transition-all duration-700 ease-out"
                    :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                    Ein Blick ins <span class="text-accent whitespace-nowrap">E&#8209;Book.</span>
                </h2>

                <p class="text-white/50 text-base lg:text-lg font-light leading-relaxed mb-8 transition-all duration-700 ease-out"
                   :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.14s">
                    48 Seiten Praxiswissen — von Vermögensaufbau über Steueroptimierung bis hin zu Immobilien-Strategien. Hier ein kleiner Vorgeschmack.
                </p>

                <!-- Download-Counter -->
                <div class="flex items-center gap-3 mb-8 transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 0.2s">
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

                <!-- CTA -->
                <div class="transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.28s">
                    <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 sm:px-12 py-4 sm:py-5 text-sm sm:text-base lg:text-lg cursor-pointer w-full sm:w-auto">
                        <span>E-Book kostenlos herunterladen</span>
                        <i class="ph-bold ph-arrow-right text-xl"></i>
                    </button>
                    <p class="text-white/30 text-xs mt-3">Kostenlos · Kein Abo · Sofort per E-Mail</p>
                </div>
            </div>

        </div>
    </div>

    <style>
        .ebook-scroll-wrapper {
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            mask-image: linear-gradient(to right, transparent 0%, black 6%, black 94%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 6%, black 94%, transparent 100%);
        }
        .ebook-scroll-wrapper__inner {
            display: flex;
            width: max-content;
        }
        .ebook-scroll-track {
            display: flex;
            flex-shrink: 0;
            gap: 10px;
            padding-right: 10px;
            animation: ebook-scroll 25s linear infinite;
        }
        @media (min-width: 1024px) {
            .ebook-scroll-track {
                gap: 16px;
                padding-right: 16px;
                animation-duration: 30s;
            }
        }
        .ebook-scroll-card {
            flex-shrink: 0;
            width: 120px;
        }
        @media (min-width: 640px) {
            .ebook-scroll-card { width: 170px; }
        }
        @media (min-width: 1024px) {
            .ebook-scroll-card { width: 240px; }
        }
        .ebook-scroll-card__inner {
            aspect-ratio: 3 / 4;
            background: linear-gradient(135deg, rgba(255,255,255,0.07) 0%, rgba(255,255,255,0.02) 100%);
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 16px;
        }
        @keyframes ebook-scroll {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
    </style>
    </div>
</section>
