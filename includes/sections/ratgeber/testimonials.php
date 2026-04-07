<!-- ══════════════════════════════════════════════════════════════
     GOOGLE REVIEWS — Echte Kundenbewertungen
     ══════════════════════════════════════════════════════════════ -->
<section class="relative pt-12 pb-8 sm:pt-14 sm:pb-10 lg:pt-16 lg:pb-16 bg-[#F9F8F5] overflow-hidden">
    <!-- Mobile-Trenner -->
    <div class="lg:hidden absolute top-0 left-5 right-5 h-[1px] bg-slate-200/60"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/[0.02] rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-[1920px] mx-auto px-5 sm:px-8 lg:px-20 xl:px-32 2xl:px-48 relative z-10">

        <div x-data="{ s: false }" x-intersect.threshold.0.15="s = true" class="text-center max-w-2xl mx-auto mb-6 sm:mb-8 lg:mb-14">

            <!-- Google Rating Badge -->
            <a href="https://www.google.com/maps/search/?api=1&query=Gravitas+Invest+Mainzer+Stra%C3%9Fe+183+66121+Saarbr%C3%BCcken" target="_blank" rel="noopener"
               class="inline-flex items-center gap-3 bg-white px-5 py-2.5 rounded-full shadow-sm mb-6 hover:shadow-md transition-all duration-300"
               :class="s ? 'opacity-100 scale-100' : 'opacity-0 scale-95'">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <div class="flex gap-0.5">
                    <i class="ph-fill ph-star text-[#FBBC05] text-xs"></i>
                    <i class="ph-fill ph-star text-[#FBBC05] text-xs"></i>
                    <i class="ph-fill ph-star text-[#FBBC05] text-xs"></i>
                    <i class="ph-fill ph-star text-[#FBBC05] text-xs"></i>
                    <i class="ph-fill ph-star text-[#FBBC05] text-xs"></i>
                </div>
                <span class="text-primary text-sm font-bold">4.9/5</span>
                <span class="text-slate-400 text-xs font-light">· 120+ Bewertungen</span>
                <i class="ph-bold ph-arrow-square-out text-[0.6rem] text-slate-300"></i>
            </a>

            <h2 class="font-serif text-[1.75rem] sm:text-3xl lg:text-5xl text-primary leading-[1.1] transition-all duration-700 ease-out"
                :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'">
                Was echte <span class="text-accent">Kunden</span> sagen.
            </h2>

            <p class="text-slate-400 text-sm lg:text-base font-light mt-4 transition-all duration-700 ease-out"
               :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" style="transition-delay: 0.1s">
                Verifizierte Google-Bewertungen von Kunden, die mit Gravitas Invest zusammenarbeiten.
            </p>
        </div>

        <?php
        $googleReviewsUrl = 'https://www.google.com/maps/search/?api=1&query=Gravitas+Invest+Mainzer+Stra%C3%9Fe+183+66121+Saarbr%C3%BCcken';

        // Google-style Profilbild-Farben
        $avatarColors = ['#4285F4','#EA4335','#FBBC05','#34A853','#A142F4','#F538A0','#24C1E0','#F29900','#1AA260','#6D4C41','#5C6BC0','#00897B'];

        $reviews = [
            [
                'text' => 'Super Beratung von Pascal, bin sehr zufrieden. Von der Altersvorsorge über Absicherung, Investment etc. haben wir zusammen ein tolles Konzept entwickelt. Kein „unter Druck setzen" o.ä. Kann es jedem empfehlen, sich hier beraten zu lassen. Ein tolles Team mit einer tollen Beratungsatmosphäre.',
                'name' => 'Giu Za',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocJbyvXUdDPNJL8V9M0ZM8vTj_XzBOtL84-7Jhfe2hleZ8yJZQ=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChdDSUhNMG9nS0VJQ0FnSURUODQyaTZBRRAB!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Pascal überzeugt durch Bodenständigkeit, Souveränität und absolute Ehrlichkeit. Von Anfang an fühlte ich mich bestens beraten! Die Kommunikation ist klar und verständlich.',
                'name' => 'Anna Rech',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocIcwKojziGUwg2Z4GJrtO2Zhz6ZOdo1hA0RcvHyreS1tbtrDA=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChZDSUhNMG9nS0VJQ0FnSUN2MnZIS0JREAE!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Wurde hier sehr freundlich und kompetent von Pascal Blaß beraten. Er nahm sich die Zeit und ging auf meine individuelle Situation ein. Sehr zu empfehlen wenn man sich Gedanken um die Zukunft und finanzielle Absicherungen macht.',
                'name' => 'Piet Shepherd',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a-/ALV-UjX6P6mPE1U7OUIg5y7pkruHivTaYTGjHiNUwXdwU2-x7ZS40MpzDg=w72-h72-p-rp-mo-ba2-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChdDSUhNMG9nS0VJQ0FnTUR3X092WHZnRRAB!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Ich bin absolut überzeugt von Gravitas Invest. Die Damen und Herren des Teams sind hervorragend – freundlich, kompetent und stets hilfsbereit. Von Anfang an wurde ich professionell beraten.',
                'name' => 'Julian Weyrich',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a-/ALV-UjUIHap0aT7zVtzdPPJLfTIWSO6-cbonniZJG-sA3x7n3iSFyvqq=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0158778,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChZDSUhNMG9nS0VJQ0FnSUNMeGJYZVV3EAE!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Ich bin sehr zufrieden mit der Beratung von Tim Klos bei Gravitas Invest. Er hat sich viel Zeit genommen, meine Bedürfnisse zu verstehen und mir maßgeschneiderte Anlageempfehlungen gegeben. Sehr professionell und vertrauenswürdig!',
                'name' => 'Lea',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocIKX1YLQ8hyeLDFgc7ltbP91GYaQ3GHL46kIuemfHwbQqsY7w=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChZDSUhNMG9nS0VJQ0FnSUNyOGVMM1BREAE!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Ich kann die Beratung durch GRAVITAS, insbesondere durch Herrn Blass und Herrn Klos, nur wärmstens empfehlen.',
                'name' => 'Helmut Wagner',
                'time' => 'vor 1 Monat',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocJbqkap3UQy-IF3PsTaXHLWH04BG-SqpbJpgDsCNLZLc357FA=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sCi9DQUlRQUNvZENodHljRjlvT21SVlNISmxjMVl6WkRkNWVrTnlPR2hMUlVneE1YYxAB!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Sehr ausführliche, detaillierte und kompetente Beratung. Insgesamt ein sehr netter Kontakt. Berater, die ihr Handwerk wirklich verstehen. Absolut empfehlenswert.',
                'name' => 'Gotti Gottesleben',
                'time' => 'vor 1 Monat',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocJnOsuLAcf_TL5sm0kT2325nKVQVe3XhKieVCHV11WFdP14nQ=w72-h72-p-rp-mo-ba4-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sCi9DQUlRQUNvZENodHljRjlvT2psaWQzRjRibUZRWkhkSFJVdDVPWHB3TWtWelkwRRAB!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Das Team von Gravitas Invest schafft es, auch Themen, mit denen man sich sonst weniger gerne beschäftigt, verständlich und positiv zu vermitteln. Man wird genau da abgeholt, wo man steht.',
                'name' => 'Pamela Esther Schuster',
                'time' => 'vor 1 Monat',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocKAnYBSESEQ0WOCGbtAhKkM9Yak5tPRIZOteelvelwoypInrw=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChZDSUhNMG9nS0VJQ0FnSUNQcHBYT2N3EAE!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Als jemand der schon tiefere Einblicke in das Team und die Arbeitsweise bekommen hat, kann ich erfreut sagen, dass man hier als Kunde sehr geschätzt und professionell sowie fürsorglich beraten und einem stets geholfen wird. Vielen Dank dafür 🙏',
                'name' => 'Marius Hoffmann',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocJz0ejSmcbdrKOHZnOytl1BCS2uw4zXqFt81TUJ7zq8_KDYWQ=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChRDSUhNMG9nS0VJQ0FnSUR6c2UxdBAB!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Ich werd seit Jahren von Pascal beraten. Immer sehr kompetent und freundlich. Als Unternehmer habe ich viel Steuern gezahlt und wandle jetzt jährlich tausende € in Vermögen um.',
                'name' => 'Thomas Geiger',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocJu4gwFriLiqFegWFIlOsEQUFAqvROOdQ3nc1Ttq5zXQdMwDnU=w72-h72-p-rp-mo-ba3-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChZDSUhNMG9nS0VJQ0FnSUN6bTdhQ2Z3EAE!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Auch für erfahrene Anleger sehr attraktiv. Das tiefgründige Fachwissen und die hohe Kompetenz ermöglichen eine individuelle Anpassung an Wünsche und Bedürfnisse, um das bestehende Vermögen optimal zu verwalten. Absolute Empfehlung.',
                'name' => 'Tim Nichter',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocKYCD_i5MYM1z5NTGA-SvxsUP4eBdjX2kPamb8CZTyhNaV_i5M=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChdDSUhNMG9nS0VJQ0FnSUNMaGVmdXpBRRAB!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Kann das Gravitas-Team nur jedem wärmstens weiterempfehlen, der gesamte Service lief einwandfrei und professionell. Ich habe mich bei Herrn Blass bestens aufgehoben und beraten gefühlt, danke für die tolle Arbeit!',
                'name' => 'Mortimer Kewenig',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a/ACg8ocKrghN3gbECySNpw65l4vdCWWwL2sd8iJFHSqyTWeELm0fPPw=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChZDSUhNMG9nS0VJQ0FnSUNINmJDYURBEAE!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
            [
                'text' => 'Bei Gravitas Invest steht der Kunde und seine individuellen Bedürfnisse im absoluten Vordergrund. Robin versichert euch nicht nur euer hab und gut oder kümmert sich um euer Altersvorsorge, er feilt solange an der passenden Investment Strategie für euch bis ihr euch nicht nur im Alter sondern schon jetzt zurücklehnen könnt.',
                'name' => 'Philipp Henkel',
                'time' => 'vor 1 Jahr',
                'stars' => 5,
                'img' => 'https://lh3.googleusercontent.com/a-/ALV-UjX6VnoPQy4K0CzqqpVJpYOUNSmFaVF-e5bE6ttU-IBnslU7sfg=w72-h72-p-rp-mo-br100',
                'url' => 'https://www.google.com/maps/reviews/@49.2275938,7.0184527,17z/data=!3m1!4b1!4m6!14m5!1m4!2m3!1sChdDSUhNMG9nS0VJQ0FnSUR6NjVyUnZBRRAB!2m1!1s0x0:0xbca6da74b845ea1c?entry=ttu',
            ],
        ];
        $charLimit = 140;
        $totalMobile = count($reviews);
        $chunks = array_chunk($reviews, 4);
        $totalDesktop = count($chunks);
        ?>

        <!-- ===== MOBILE: Einzelne Cards als Slider (< md) ===== -->
        <div class="md:hidden" x-data="{
                page: 0,
                total: <?= $totalMobile ?>,
                s: false,
                iv: null,
                next() { this.page = (this.page + 1) % this.total },
                prev() { this.page = (this.page - 1 + this.total) % this.total },
                play() { clearInterval(this.iv); this.iv = setInterval(() => this.next(), 4000) },
                pause() { clearInterval(this.iv); this.iv = null }
             }"
             x-intersect:enter.threshold.15="s = true; play()"
             x-intersect:leave="pause()"
             @mouseenter="pause()" @mouseleave="play()"
             @touchstart="pause()" @touchend="setTimeout(() => play(), 5000)">

            <div class="relative overflow-hidden">
                <div class="flex transition-transform duration-700"
                     style="transition-timing-function: cubic-bezier(0.23,1,0.32,1)"
                     :style="'transform: translateX(-' + (page * 100) + '%)'">

                    <?php foreach ($reviews as $ri => $r):
                        $initial = mb_substr($r['name'], 0, 1);
                        $color = $avatarColors[$ri % count($avatarColors)];
                        $reviewUrl = !empty($r['url']) ? $r['url'] : $googleReviewsUrl;
                    ?>
                    <div class="flex-shrink-0 w-full px-1 transition-all duration-700"
                         :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'">
                        <a href="<?= $reviewUrl ?>" target="_blank" rel="noopener" class="bg-white rounded-2xl p-6 shadow-sm flex flex-col h-full block group hover:shadow-md transition-shadow duration-300 cursor-pointer">
                            <!-- Header: Avatar + Name + Google -->
                            <div class="flex items-center gap-3 mb-4">
                                <?php if (!empty($r['img'])): ?>
                                <img src="<?= $r['img'] ?>" alt="<?= $r['name'] ?>" class="w-10 h-10 rounded-full object-cover flex-shrink-0" loading="lazy" referrerpolicy="no-referrer">
                                <?php else: ?>
                                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold text-sm"
                                     style="background-color: <?= $color ?>">
                                    <?= $initial ?>
                                </div>
                                <?php endif; ?>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-primary font-bold text-sm truncate"><?= $r['name'] ?></span>
                                        <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="12" fill="#4285F4"/><path d="M10 15.17l-3.59-3.58L5 13l5 5 9-9-1.41-1.42L10 15.17z" fill="white"/></svg>
                                    </div>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-slate-400 text-xs font-light"><?= $r['time'] ?> bei</span>
                                        <svg class="h-3 flex-shrink-0" viewBox="0 0 272 92" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M115.75 47.18c0 12.77-9.99 22.18-22.25 22.18s-22.25-9.41-22.25-22.18C71.25 34.32 81.24 25 93.5 25s22.25 9.32 22.25 22.18zm-9.74 0c0-7.98-5.79-13.44-12.51-13.44S80.99 39.2 80.99 47.18c0 7.9 5.79 13.44 12.51 13.44s12.51-5.55 12.51-13.44z" fill="#EA4335"/>
                                            <path d="M163.75 47.18c0 12.77-9.99 22.18-22.25 22.18s-22.25-9.41-22.25-22.18c0-12.85 9.99-22.18 22.25-22.18s22.25 9.32 22.25 22.18zm-9.74 0c0-7.98-5.79-13.44-12.51-13.44s-12.51 5.46-12.51 13.44c0 7.9 5.79 13.44 12.51 13.44s12.51-5.55 12.51-13.44z" fill="#FBBC05"/>
                                            <path d="M209.75 26.34v39.82c0 16.38-9.66 23.07-21.08 23.07-10.75 0-17.22-7.19-19.66-13.07l8.48-3.53c1.51 3.61 5.21 7.87 11.17 7.87 7.31 0 11.84-4.51 11.84-13v-3.19h-.34c-2.18 2.69-6.38 5.04-11.68 5.04-11.09 0-21.25-9.66-21.25-22.09 0-12.52 10.16-22.26 21.25-22.26 5.29 0 9.49 2.35 11.68 4.96h.34v-3.61h9.25zm-8.56 20.92c0-7.81-5.21-13.52-11.84-13.52-6.72 0-12.35 5.71-12.35 13.52 0 7.73 5.63 13.36 12.35 13.36 6.63 0 11.84-5.63 11.84-13.36z" fill="#4285F4"/>
                                            <path d="M225 3v65h-9.5V3h9.5z" fill="#34A853"/>
                                            <path d="M262.02 54.48l7.56 5.04c-2.44 3.61-8.32 9.83-18.48 9.83-12.6 0-22.01-9.74-22.01-22.18 0-13.19 9.49-22.18 20.92-22.18 11.51 0 17.14 9.16 18.98 14.11l1.01 2.52-29.65 12.28c2.27 4.45 5.8 6.72 10.75 6.72 4.96 0 8.4-2.44 10.92-6.14zm-23.27-7.98l19.82-8.23c-1.09-2.77-4.37-4.7-8.23-4.7-4.95 0-11.84 4.37-11.59 12.93z" fill="#EA4335"/>
                                            <path d="M35.29 41.19V32H67c.31 1.64.47 3.58.47 5.68 0 7.06-1.93 15.79-8.15 22.01-6.05 6.3-13.78 9.66-24.02 9.66C16.32 69.35.36 53.89.36 34.91.36 15.93 16.32.47 35.3.47c10.5 0 17.98 4.12 23.6 9.49l-6.64 6.64c-4.03-3.78-9.49-6.72-16.97-6.72-13.86 0-24.7 11.17-24.7 25.03 0 13.86 10.84 25.03 24.7 25.03 8.99 0 14.11-3.61 17.39-6.89 2.66-2.66 4.41-6.46 5.1-11.65l-22.49-.01z" fill="#4285F4"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Stars -->
                            <div class="flex gap-0.5 mb-3">
                                <?php for ($i = 0; $i < $r['stars']; $i++): ?>
                                <i class="ph-fill ph-star text-[#FBBC05] text-base"></i>
                                <?php endfor; ?>
                            </div>

                            <!-- Review Text -->
                            <?php
                            $isLong = mb_strlen($r['text']) > $charLimit;
                            $displayText = $isLong ? mb_substr($r['text'], 0, $charLimit) . '…' : $r['text'];
                            ?>
                            <p class="text-slate-600 text-sm font-light leading-relaxed flex-1"><?= $displayText ?></p>
                            <?php if ($isLong): ?>
                            <span class="text-slate-400 text-sm font-light mt-1.5 group-hover:text-primary transition-colors duration-300 inline-block">Mehr lesen</span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Mobile Nav -->
            <div class="flex items-center justify-center gap-5 mt-6 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100' : 'opacity-0'">
                <button @click="prev()" class="w-10 h-10 rounded-full border border-slate-300 flex items-center justify-center hover:border-accent hover:text-accent transition-colors duration-300 cursor-pointer text-slate-400">
                    <i class="ph-bold ph-caret-left text-sm"></i>
                </button>
                <span class="text-slate-400 text-sm font-light" x-text="(page + 1) + ' / <?= $totalMobile ?>'"></span>
                <button @click="next()" class="w-10 h-10 rounded-full border border-slate-300 flex items-center justify-center hover:border-accent hover:text-accent transition-colors duration-300 cursor-pointer text-slate-400">
                    <i class="ph-bold ph-caret-right text-sm"></i>
                </button>
            </div>
        </div>

        <!-- ===== DESKTOP: 4er-Grid Pages (≥ md) ===== -->
        <div class="hidden md:block" x-data="{
                page: 0,
                total: <?= $totalDesktop ?>,
                s: false,
                iv: null,
                next() { this.page = (this.page + 1) % this.total },
                prev() { this.page = (this.page - 1 + this.total) % this.total },
                play() { clearInterval(this.iv); this.iv = setInterval(() => this.next(), 5000) },
                pause() { clearInterval(this.iv); this.iv = null }
             }"
             x-intersect:enter.threshold.15="s = true; play()"
             x-intersect:leave="pause()"
             @mouseenter="pause()" @mouseleave="play()">

            <div class="relative overflow-hidden">
                <div class="flex transition-transform duration-700"
                     style="transition-timing-function: cubic-bezier(0.23,1,0.32,1)"
                     :style="'transform: translateX(-' + (page * 100) + '%)'">

                    <?php foreach ($chunks as $ci => $chunk): ?>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 flex-shrink-0 w-full">
                        <?php foreach ($chunk as $ti => $r):
                            $globalIdx = $ci * 4 + $ti;
                            $initial = mb_substr($r['name'], 0, 1);
                            $color = $avatarColors[$globalIdx % count($avatarColors)];
                            $reviewUrl = !empty($r['url']) ? $r['url'] : $googleReviewsUrl;
                        ?>
                        <div class="transition-all duration-700"
                             :class="s ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                             style="transition-delay: <?= ($ci === 0 ? $ti * 0.08 : 0) ?>s; transition-timing-function: cubic-bezier(0.23,1,0.32,1)">
                            <a href="<?= $reviewUrl ?>" target="_blank" rel="noopener" class="bg-white rounded-2xl p-6 lg:p-7 shadow-sm flex flex-col h-full block group hover:shadow-md transition-shadow duration-300 cursor-pointer">
                                <!-- Header: Avatar + Name + Google -->
                                <div class="flex items-center gap-3 mb-4">
                                    <?php if (!empty($r['img'])): ?>
                                    <img src="<?= $r['img'] ?>" alt="<?= $r['name'] ?>" class="w-11 h-11 rounded-full object-cover flex-shrink-0" loading="lazy" referrerpolicy="no-referrer">
                                    <?php else: ?>
                                    <div class="w-11 h-11 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold text-sm"
                                         style="background-color: <?= $color ?>">
                                        <?= $initial ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-primary font-bold text-sm truncate"><?= $r['name'] ?></span>
                                            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="12" fill="#4285F4"/><path d="M10 15.17l-3.59-3.58L5 13l5 5 9-9-1.41-1.42L10 15.17z" fill="white"/></svg>
                                        </div>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-slate-400 text-xs font-light"><?= $r['time'] ?> bei</span>
                                            <svg class="h-3 flex-shrink-0" viewBox="0 0 272 92" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M115.75 47.18c0 12.77-9.99 22.18-22.25 22.18s-22.25-9.41-22.25-22.18C71.25 34.32 81.24 25 93.5 25s22.25 9.32 22.25 22.18zm-9.74 0c0-7.98-5.79-13.44-12.51-13.44S80.99 39.2 80.99 47.18c0 7.9 5.79 13.44 12.51 13.44s12.51-5.55 12.51-13.44z" fill="#EA4335"/>
                                                <path d="M163.75 47.18c0 12.77-9.99 22.18-22.25 22.18s-22.25-9.41-22.25-22.18c0-12.85 9.99-22.18 22.25-22.18s22.25 9.32 22.25 22.18zm-9.74 0c0-7.98-5.79-13.44-12.51-13.44s-12.51 5.46-12.51 13.44c0 7.9 5.79 13.44 12.51 13.44s12.51-5.55 12.51-13.44z" fill="#FBBC05"/>
                                                <path d="M209.75 26.34v39.82c0 16.38-9.66 23.07-21.08 23.07-10.75 0-17.22-7.19-19.66-13.07l8.48-3.53c1.51 3.61 5.21 7.87 11.17 7.87 7.31 0 11.84-4.51 11.84-13v-3.19h-.34c-2.18 2.69-6.38 5.04-11.68 5.04-11.09 0-21.25-9.66-21.25-22.09 0-12.52 10.16-22.26 21.25-22.26 5.29 0 9.49 2.35 11.68 4.96h.34v-3.61h9.25zm-8.56 20.92c0-7.81-5.21-13.52-11.84-13.52-6.72 0-12.35 5.71-12.35 13.52 0 7.73 5.63 13.36 12.35 13.36 6.63 0 11.84-5.63 11.84-13.36z" fill="#4285F4"/>
                                                <path d="M225 3v65h-9.5V3h9.5z" fill="#34A853"/>
                                                <path d="M262.02 54.48l7.56 5.04c-2.44 3.61-8.32 9.83-18.48 9.83-12.6 0-22.01-9.74-22.01-22.18 0-13.19 9.49-22.18 20.92-22.18 11.51 0 17.14 9.16 18.98 14.11l1.01 2.52-29.65 12.28c2.27 4.45 5.8 6.72 10.75 6.72 4.96 0 8.4-2.44 10.92-6.14zm-23.27-7.98l19.82-8.23c-1.09-2.77-4.37-4.7-8.23-4.7-4.95 0-11.84 4.37-11.59 12.93z" fill="#EA4335"/>
                                                <path d="M35.29 41.19V32H67c.31 1.64.47 3.58.47 5.68 0 7.06-1.93 15.79-8.15 22.01-6.05 6.3-13.78 9.66-24.02 9.66C16.32 69.35.36 53.89.36 34.91.36 15.93 16.32.47 35.3.47c10.5 0 17.98 4.12 23.6 9.49l-6.64 6.64c-4.03-3.78-9.49-6.72-16.97-6.72-13.86 0-24.7 11.17-24.7 25.03 0 13.86 10.84 25.03 24.7 25.03 8.99 0 14.11-3.61 17.39-6.89 2.66-2.66 4.41-6.46 5.1-11.65l-22.49-.01z" fill="#4285F4"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Stars -->
                                <div class="flex gap-0.5 mb-3">
                                    <?php for ($i = 0; $i < $r['stars']; $i++): ?>
                                    <i class="ph-fill ph-star text-[#FBBC05] text-base"></i>
                                    <?php endfor; ?>
                                </div>

                                <!-- Review Text -->
                                <?php
                                $isLong = mb_strlen($r['text']) > $charLimit;
                                $displayText = $isLong ? mb_substr($r['text'], 0, $charLimit) . '…' : $r['text'];
                                ?>
                                <p class="text-slate-600 text-sm font-light leading-relaxed flex-1"><?= $displayText ?></p>
                                <?php if ($isLong): ?>
                                <span class="text-slate-400 text-sm font-light mt-1.5 group-hover:text-primary transition-colors duration-300 inline-block">Mehr lesen</span>
                                <?php endif; ?>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Desktop Nav -->
            <div class="flex items-center justify-center gap-5 mt-8 transition-all duration-700 ease-out"
                 :class="s ? 'opacity-100' : 'opacity-0'" style="transition-delay: 0.3s">
                <button @click="prev()" class="w-10 h-10 rounded-full border border-slate-300 flex items-center justify-center hover:border-accent hover:text-accent transition-colors duration-300 cursor-pointer text-slate-400">
                    <i class="ph-bold ph-caret-left text-sm"></i>
                </button>
                <div class="flex gap-2">
                    <?php for ($i = 0; $i < $totalDesktop; $i++): ?>
                    <button @click="page = <?= $i ?>"
                            class="w-2 h-2 rounded-full transition-all duration-300 cursor-pointer"
                            :class="page === <?= $i ?> ? 'bg-accent w-6' : 'bg-slate-300 hover:bg-slate-400'"></button>
                    <?php endfor; ?>
                </div>
                <button @click="next()" class="w-10 h-10 rounded-full border border-slate-300 flex items-center justify-center hover:border-accent hover:text-accent transition-colors duration-300 cursor-pointer text-slate-400">
                    <i class="ph-bold ph-caret-right text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</section>
