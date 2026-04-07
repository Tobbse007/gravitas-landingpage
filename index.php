<?php
/* ──────────────────────────────────────────────────────────
   Landing Page: Das Finanz-Playbook — V6 (modular)
   Standalone — eigener Head, kein normaler Header/Footer.
   Jede Section als eigene PHP-Datei.
   ────────────────────────────────────────────────────────── */

$rp = ''; // Root-Path für Assets
?>
<!DOCTYPE html>
<html lang="de" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Das Finanz-Playbook — Gravitas Invest</title>
    <meta name="description" content="48 Seiten geballtes Finanzwissen. Kostenlos. Vermögensaufbau, Steueroptimierung, Immobilien und die Denkfehler, die dich Tausende kosten.">
    <meta property="og:title" content="Das Finanz-Playbook — Gravitas Invest">
    <meta property="og:description" content="48 Seiten geballtes Finanzwissen. Kostenlos.">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= $rp ?>assets/phosphor/regular/style.css">
    <link rel="stylesheet" href="<?= $rp ?>assets/phosphor/fill/style.css">
    <link rel="stylesheet" href="<?= $rp ?>assets/phosphor/bold/style.css">
    <link rel="stylesheet" href="<?= $rp ?>assets/phosphor/duotone/style.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.13.3/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.13.3/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#042944', light: '#0a3557', dark: '#02182b' },
                        accent: { DEFAULT: '#DBC6A9', light: '#e8d9c4', 50: '#f9fafb' },
                        surface: { DEFAULT: '#F8F9FA', 50: '#F8F9FA', 100: '#f1f5f9' }
                    },
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                        serif: ['Manrope', 'sans-serif'],
                    },
                }
            }
        };
    </script>

    <style>
        .btn-lp {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            font-weight: 700; cursor: pointer; text-decoration: none; border: none;
            border-radius: 0.75rem;
            transition: transform 400ms cubic-bezier(0.23,1,0.32,1), box-shadow 400ms ease;
        }
        .btn-lp:hover { transform: scale(1.02) translateY(-1px); }
        .btn-lp-accent {
            background: #DBC6A9; color: #042944;
            box-shadow: 0 4px 20px rgba(219,198,169,0.15);
        }
        .btn-lp-accent:hover { box-shadow: 0 8px 32px rgba(219,198,169,0.3); }

        .input-lp {
            width: 100%; background: white; border: 1.5px solid #e5e7eb;
            border-radius: 0.75rem; padding: 0.85rem 1rem; color: #042944;
            font-size: 0.95rem; transition: border-color 300ms ease, box-shadow 300ms ease;
            outline: none;
        }
        .input-lp::placeholder { color: #94a3b8; }
        .input-lp:focus { border-color: #DBC6A9; box-shadow: 0 0 0 3px rgba(219,198,169,0.15); }

        .popup-overlay {
            background: rgba(4, 41, 68, 0.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
    </style>
</head>

<body class="antialiased selection:bg-accent/30 selection:text-primary bg-[#F9F8F5]">

    <?php include 'includes/sections/ratgeber/popup.php'; ?>
    <?php include 'includes/sections/ratgeber/hero.php'; ?>
    <?php include 'includes/sections/ratgeber/proof.php'; ?>
    <?php include 'includes/sections/ratgeber/testimonials.php'; ?>
    <?php include 'includes/sections/ratgeber/takeaways.php'; ?>
    <?php include 'includes/sections/ratgeber/bonus.php'; ?>
    <?php include 'includes/sections/ratgeber/slideshow.php'; ?>
    <?php include 'includes/sections/ratgeber/team.php'; ?>
    <?php include 'includes/sections/ratgeber/learnings.php'; ?>
    <?php include 'includes/sections/ratgeber/cta.php'; ?>
    <?php include 'includes/sections/ratgeber/faq.php'; ?>
    <?php include 'includes/sections/ratgeber/footer.php'; ?>

</body>
</html>
