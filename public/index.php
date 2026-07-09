<?php
declare(strict_types=1);

$siteName = 'PB BZH Concept';

$links = [
    [
        'title' => 'Portfolio',
        'subtitle' => 'Applications métier Windows et Android',
        'description' => 'Présentation des réalisations, prestations, méthode de travail et contact.',
        'url' => '/portfolio/',
        'externalUrl' => 'https://portfolio.pb-bzh-concept.fr/',
        'label' => 'Voir le portfolio',
    ],
    [
        'title' => 'Softwares',
        'subtitle' => 'Catalogue logiciel',
        'description' => 'Téléchargement des applications, installateurs, APK, manifestes et fichiers de publication.',
        'url' => '/softwares/',
        'externalUrl' => 'https://softwares.pb-bzh-concept.fr/',
        'label' => 'Voir les logiciels',
    ],
];

function e(string $value): string {
    return htmlspecialchars($value,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8');
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($siteName) ?></title>
    <meta name="description" content="PB BZH Concept - Applications métier, logiciels Windows et Android, catalogue de téléchargement.">

    <style>
        :root {
            --bg: #f6f8fb;
            --surface: #ffffff;
            --text: #16202a;
            --muted: #5d6978;
            --line: #d9e1ea;
            --primary: #195a94;
            --primary-dark: #0d406f;
            --primary-soft: #d8eafe;
            --radius: 8px;
            --shadow: 0 18px 40px rgba(20, 46, 76, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        header img {
            width: 140px;
            height: 140px;
            object-fit: contain;
            border-radius: 12px;
            display: block;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", system-ui, sans-serif;
            color: var(--text);
            background: var(--bg);
        }

        .page {
            max-width: 980px;
            margin: 0 auto;
            padding: 48px 20px;
        }

        header {
            margin-bottom: 34px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            color: #ffffff;
            background: var(--primary);
            border-radius: var(--radius);
            font-weight: 800;
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.1;
        }

        .intro {
            max-width: 700px;
            margin: 16px 0 0;
            color: var(--muted);
            font-size: 1.08rem;
            line-height: 1.6;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            display: flex;
            flex-direction: column;
            min-height: 260px;
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-decoration: none;
            color: inherit;
        }

        .card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            transition: 160ms ease;
        }

        .card small {
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .site-banner {
            display: block;
            max-width: 600px;
            width: 34vw;
            height: auto;
            object-fit: contain;
        }

        .card h2 {
            margin: 12px 0 8px;
            font-size: 1.55rem;
        }

        .card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: fit-content;
            min-height: 42px;
            margin-top: auto;
            padding: 0 16px;
            color: #ffffff;
            background: var(--primary);
            border-radius: var(--radius);
            font-weight: 700;
        }

        footer {
            margin-top: 34px;
            padding-top: 18px;
            color: var(--muted);
            border-top: 1px solid var(--line);
            font-size: 0.95rem;
        }

        @media (max-width: 720px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .page {
                padding-top: 32px;
            }
        }
    </style>
</head>

<body>
<div class="page">
    <header>
        <div class="brand">
            <img src="portfolio/assets/pb-bzh-logo.png" alt="PB-BZH Concept">
        <img
                class="site-banner"
                src="portfolio/assets/banner-pb-bzh-concept.png"
                alt="PB BZH Concept - Applications sur mesure, déploiement sécurisé, solutions numériques">
        </div>
        <h1>Applications métier, logiciels et outils de publication.</h1>

        <p class="intro">
            Retrouvez les réalisations, les prestations et le catalogue des logiciels publiés par PB BZH Concept.
        </p>
    </header>

    <main class="cards">
        <?php foreach ($links as $link): ?>
            <a class="card" href="<?= e($link['url']) ?>">
                <small><?= e($link['subtitle']) ?></small>
                <h2><?= e($link['title']) ?></h2>
                <p><?= e($link['description']) ?></p>
                <span class="button"><?= e($link['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </main>

    <footer>
        <?= e($siteName) ?> - Développement d'applications métier Windows et Android.
    </footer>
</div>
</body>
</html>
