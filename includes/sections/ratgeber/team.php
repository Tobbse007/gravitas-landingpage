<!-- ══════════════════════════════════════════════════════════════
     WER STECKT HINTER DEM PLAYBOOK? — Team + Credentials
     ══════════════════════════════════════════════════════════════ -->
<section class="relative py-6 sm:py-8 lg:py-12 bg-[#F9F8F5] overflow-hidden">
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-accent/[0.04] rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">

        <?php
        $credentials = [
            ['icon' => 'ph-users-three', 'text' => '500+ betreute Kunden'],
            ['icon' => 'ph-wallet', 'text' => '30 Mio. € verwaltetes Volumen'],
            ['icon' => 'ph-buildings', 'text' => 'Expertise in Investment, Immobilien & Baufinanzierung'],
            ['icon' => 'ph-star', 'text' => '4.9/5 Kundenbewertung'],
        ];
        ?>

        <!-- === MOBILE LAYOUT (< lg): Titel → Bild → Text + CTA === -->
        <div class="lg:hidden max-w-6xl mx-auto" x-data="{ s: false }" x-intersect.threshold.0.15="s = true">

            <!-- Tag + Titel -->
            <div class="flex items-center gap-4 mb-3 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-6'">
                <div class="w-10 h-1 bg-accent rounded-full"></div>
                <span class="text-accent font-bold tracking-[0.2em] uppercase text-xs">Über uns</span>
            </div>

            <h2 class="font-serif text-[1.75rem] sm:text-3xl text-primary leading-[1.1] mb-5 transition-all duration-700 ease-out"
                :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                Wer steckt hinter dem <span class="text-accent">Playbook?</span>
            </h2>

            <!-- Bild -->
            <div class="mb-5 transition-all duration-700 ease-out overflow-visible"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                 style="transition-delay: 0.14s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                <div class="mx-auto relative">
                    <img src="<?= $rp ?>assets/images/Timeline 1_00086424.png"
                         alt="Das Team von Gravitas Invest — Pascal Blaß, Tim Klos und Finn Klein"
                         class="w-full h-auto object-cover"
                         loading="lazy">
                    <div class="absolute bottom-0 left-0 right-0 h-14 pointer-events-none" style="background: linear-gradient(to top, #F9F8F5 0%, #F9F8F5e6 20%, #F9F8F5aa 45%, #F9F8F544 70%, transparent 100%)"></div>
                </div>
            </div>

            <!-- Text -->
            <p class="text-slate-500 text-base font-light leading-relaxed mb-5 transition-all duration-700 ease-out"
               :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.2s">
                Gravitas Invest steht für unabhängige Finanzberatung aus Saarbrücken. Pascal Blaß, Tim Klos und Finn Klein beraten mit Fokus auf Vermögensaufbau, Immobilien und Steueroptimierung.
            </p>

            <!-- Credentials -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                <?php foreach ($credentials as $ci => $c): ?>
                <div class="flex items-center gap-3 transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                     style="transition-delay: <?= 0.26 + $ci * 0.06 ?>s">
                    <i class="ph-fill <?= $c['icon'] ?> text-accent text-lg flex-shrink-0"></i>
                    <span class="text-primary text-sm font-medium"><?= $c['text'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- CTA -->
            <div class="transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.5s">
                <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-8 sm:px-12 py-4 sm:py-5 text-sm sm:text-base cursor-pointer w-full sm:w-auto">
                    <span>E-Book kostenlos herunterladen</span>
                    <i class="ph-bold ph-arrow-right text-xl"></i>
                </button>
                <p class="text-slate-400 text-xs mt-3">Kostenlos · Kein Abo · Sofort per E-Mail</p>
            </div>
        </div>

        <!-- === DESKTOP LAYOUT (≥ lg): Original 2-Spalten === -->
        <div class="hidden lg:grid lg:grid-cols-2 gap-12 items-center max-w-6xl mx-auto">

            <!-- Links: Teamfoto -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
                 class="transition-all duration-700 ease-out overflow-visible"
                 :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                 style="transition-timing-function: cubic-bezier(0.23,1,0.32,1)">

                <div class="mx-auto lg:mx-0 relative lg:w-[175%] lg:-ml-[45%] lg:-mb-4 lg:-mt-6">
                    <img src="<?= $rp ?>assets/images/Timeline 1_00086424.png"
                         alt="Das Team von Gravitas Invest — Pascal Blaß, Tim Klos und Finn Klein"
                         class="w-full h-auto object-cover"
                         loading="lazy">
                    <div class="absolute bottom-0 left-0 right-0 h-14 pointer-events-none" style="background: linear-gradient(to top, #F9F8F5 0%, #F9F8F5e6 20%, #F9F8F5aa 45%, #F9F8F544 70%, transparent 100%)"></div>
                </div>
            </div>

            <!-- Rechts: Text + Credentials -->
            <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true">

                <div class="flex items-center gap-4 mb-3 transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-6'">
                    <div class="w-10 h-1 bg-accent rounded-full"></div>
                    <span class="text-accent font-bold tracking-[0.2em] uppercase text-xs">Über uns</span>
                </div>

                <h2 class="font-serif lg:text-5xl text-primary leading-[1.1] mb-3 transition-all duration-700 ease-out"
                    :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: 0.08s">
                    Wer steckt hinter dem <span class="text-accent">Playbook?</span>
                </h2>

                <p class="text-slate-500 lg:text-lg font-light leading-relaxed mb-5 transition-all duration-700 ease-out"
                   :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.14s">
                    Gravitas Invest steht für unabhängige Finanzberatung aus Saarbrücken. Pascal Blaß, Tim Klos und Finn Klein beraten mit Fokus auf Vermögensaufbau, Immobilien und Steueroptimierung.
                </p>

                <!-- Credentials -->
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <?php foreach ($credentials as $ci => $c): ?>
                    <div class="flex items-center gap-3 transition-all duration-700 ease-out"
                         :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                         style="transition-delay: <?= 0.2 + $ci * 0.06 ?>s">
                        <i class="ph-fill <?= $c['icon'] ?> text-accent text-lg flex-shrink-0"></i>
                        <span class="text-primary text-sm font-medium"><?= $c['text'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- CTA -->
                <div class="transition-all duration-700 ease-out"
                     :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.45s">
                    <button @click="$dispatch('open-download')" class="btn-lp btn-lp-accent px-12 py-5 text-base lg:text-lg cursor-pointer w-auto">
                        <span>E-Book kostenlos herunterladen</span>
                        <i class="ph-bold ph-arrow-right text-xl"></i>
                    </button>
                    <p class="text-slate-400 text-xs mt-3">Kostenlos · Kein Abo · Sofort per E-Mail</p>
                </div>
            </div>
        </div>
    </div>
</section>
