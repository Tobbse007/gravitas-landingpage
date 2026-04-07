<!-- ══════════════════════════════════════════════════════════════
     PROOF — Logo-Bar
     ══════════════════════════════════════════════════════════════ -->

<!-- Helle Logo-Bar — Infinite Scroll -->
<section class="relative bg-[#F9F8F5] py-8 sm:py-10 overflow-hidden border-t border-b border-slate-200/50">

    <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true"
         class="transition-all duration-700 ease-out"
         :class="s ? 'opacity-100' : 'opacity-0'">

        <p class="text-center text-slate-400 text-xs uppercase tracking-[0.15em] font-bold mb-5">Bekannt von & Partner</p>

        <div class="lp-logo-slider">
            <?php for ($set = 0; $set < 2; $set++): ?>
            <div class="lp-logo-track" <?php if ($set > 0) echo 'aria-hidden="true"'; ?>>

                <!-- Logos durchmischt: Partner & Social Media abwechselnd -->
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/partners/Allianz.svg.png" alt="Allianz Logo"
                         class="max-h-[32px] lg:max-h-[42px] max-w-[110px] lg:max-w-[140px] object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/social/instagram.png"
                         alt="Instagram" class="h-[30px] lg:h-[38px] w-auto object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/partners/HDI.svg.png" alt="HDI Logo"
                         class="max-h-[32px] lg:max-h-[42px] max-w-[110px] lg:max-w-[140px] object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/social/tiktok.svg"
                         alt="TikTok" class="h-[30px] lg:h-[38px] w-auto object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/partners/sparkasse-logo.jpg" alt="Sparkasse Logo"
                         class="max-h-[32px] lg:max-h-[42px] max-w-[110px] lg:max-w-[140px] object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/social/youtube.png"
                         alt="YouTube" class="h-[28px] lg:h-[34px] w-auto object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/partners/Nuernberger.png" alt="Nürnberger Logo"
                         class="max-h-[32px] lg:max-h-[42px] max-w-[110px] lg:max-w-[140px] object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/social/linkedin.png"
                         alt="LinkedIn" class="h-[30px] lg:h-[38px] w-auto object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/partners/fnz.png" alt="FNZ Logo"
                         class="max-h-[32px] lg:max-h-[42px] max-w-[110px] lg:max-w-[140px] object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/social/xing.png"
                         alt="Xing" class="h-[26px] lg:h-[32px] w-auto object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/partners/Liechtenstein-Life.png" alt="Liechtenstein Life Logo"
                         class="max-h-[32px] lg:max-h-[42px] max-w-[110px] lg:max-w-[140px] object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/social/google.png"
                         alt="Google" class="h-[28px] lg:h-[36px] w-auto object-contain" loading="lazy">
                </div>
                <div class="lp-logo-item">
                    <img src="<?= $rp ?>assets/images/partners/acta_01_Zeichenflaeche-1-Kopie-13.svg" alt="Acta Logo"
                         class="max-h-[32px] lg:max-h-[42px] max-w-[110px] lg:max-w-[140px] object-contain" loading="lazy">
                </div>

            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<style>
    .lp-logo-slider {
        display: flex;
        width: max-content;
    }
    .lp-logo-track {
        display: flex;
        flex-shrink: 0;
        animation: lp-logo-scroll 45s linear infinite;
    }
    .lp-logo-item {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 120px;
        flex-shrink: 0;
    }
    @media (min-width: 1024px) {
        .lp-logo-item { width: 155px; }
    }
    @keyframes lp-logo-scroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }
</style>
