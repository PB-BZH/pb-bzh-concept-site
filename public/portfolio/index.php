<?php
declare(strict_types=1);

$siteName = 'PB BZH Concept';
$siteSubtitle = 'Applications métier et automatisation';
$contactEmail = 'admin@pb-bzh-concept.fr';

$services = [
  [
    'number' => '01',
    'title' => 'Applications Windows métier',
    'text' => 'Gestion interne, planning, formulaires, exports PDF/Excel, base locale, installateur MSI.',
  ],
  [
    'number' => '02',
    'title' => 'Applications Android privées',
    'text' => 'APK signé, usage terrain, stockage local SQLite, PDF, partage de documents et workflows simples.',
  ],
  [
    'number' => '03',
    'title' => 'Automatisation Windows',
    'text' => 'Installation de PC, Wi-Fi, mises à jour, Office, outils, scripts et déploiement sans intervention.',
  ],
];

$projects = [
    [
        'title' => 'MsiSoftwarePackager',
        'images' => [
                'assets/msi-software-packager.png',
            ],
        'alt' => 'Capture de MsiSoftwarePackager',
        'text' => 'Outil Windows de génération MSI avec WiX, profil JSON, prévisualisation, publication web, upload SFTP, signature et catalogue logiciel.',
        'tags' => ['C# WinForms', 'WiX', 'WinSCP','MSI', 'SFTP', 'profils JSON' ,'License'],
    ],
    [
        'title' => 'DeployConfigurator',
        'images' => [
                'assets/deploy-configurator.png',
            ],
        'alt' => 'Capture de DeployConfigurator',
        'text' => 'Application Windows de préparation et de génération de scripts pour le déploiement automatisé de postes Microsoft Windows : partitions, WinPE, Wi-Fi, drivers, Office et outils.',
        'tags' => ['.NET 10', 'WinForms', 'Scripts', 'Déploiement Windows', 'C#', 'JSON', 'License'],
    ],
    [
        'title' => 'Gestion des services universitaires',
        'images' => [
            'assets/gestion-de-service-1.png',
            #'assets/gestion-de-service-2.png',
            #'assets/gestion-de-service-3.png',
            ],
        'alt' => 'Capture de GestionServiceGEII',
        'text' => 'Application Windows de gestion des services d’enseignement d’une composante universitaire. Lecture et mise à jour du fichier source Excel via EPPlus, contrôle des affectations et génération de fiches de service PDF.',
        'tags' => ['.NET 10', 'WinForms', 'C#', 'JSON', 'Excel', 'EPPLUS', 'PDF'],
    ],
    [
        'title' => 'LicenseGeneratorLab',
        'images' => [
            'assets/license-generator-mobile-1.png',
            'assets/license-generator-mobile-2.jpg',
            'assets/license-generator-mobile-3.jpg',
            ],
        'alt' => 'Capture de License Generator Mobile',
        'text' => 'Application Android de génération de licences signées RSA, profils JSON, import de clé privée sécurisé, partage de fichiers licence.',
        'tags' => ['.NET MAUI', 'Android APK', 'RSA', 'SecureStorage'],
    ],
    [
        'title' => 'GestionPlanningPersonnel Mobile',
        'images' => [
            'assets/planning-mobile-1.png',
            'assets/planning-mobile-2.jpg',
            'assets/planning-mobile-3.jpg',
            ],
        'alt' => 'Capture de Gestion Planning Personnel Mobile',
        'text' => 'Application Android de planning avec personnels, absences, modèle tournant, planning mensuel, PDF individuel, partage WhatsApp et créneaux exceptionnels.',
        'tags' => ['.NET MAUI', 'SQLite', 'PDF', 'WhatsApp', 'Android'],
    ],
];

$steps = [
  ['title' => 'Analyse', 'text' => 'Comprendre le métier, les fichiers existants et les irritants.'],
  ['title' => 'Prototype', 'text' => 'Créer une première version utilisable sur un vrai scénario.'],
  ['title' => 'Tests', 'text' => 'Corriger avec l’utilisateur et sécuriser les données.'],
  ['title' => 'Livraison', 'text' => 'Installer, publier, documenter et prévoir la maintenance.'],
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
  <title><?= e($siteName) ?> - Applications métier Windows et Android</title>
  <meta name="description" content="Développement d'applications métier Windows et Android, automatisation, déploiement Windows, PDF, Excel, SQLite, MSI et APK.">
    <link rel="stylesheet" href="styles.css?v=20260709-1">
</head>
<body>
<header class="site-header">
    <a class="brand" href="#accueil" aria-label="Retour à l'accueil">
        <img class="brand-logo"
             src="assets/pb-bzh-logo.png"
             alt="PB-BZH Concept">
        <span>
            <strong><?= e($siteName) ?></strong>
            <small><?= e($siteSubtitle) ?></small>
        </span>
    </a>

    <img
            class="site-banner"
            src="assets/banner-pb-bzh-concept.png"
            alt="PB BZH Concept - Applications sur mesure, déploiement sécurisé, solutions numériques">

    <nav class="site-nav" aria-label="Navigation principale">
        <a href="/">Accueil du site</a>
        <a href="#prestations">Prestations</a>
        <a href="#realisations">Réalisations</a>
        <a href="#methode">Méthode</a>
        <a href="#contact">Contact</a>
    </nav>
</header>
  <main id="accueil">
    <section class="hero">
      <div class="hero-content">
        <p class="eyebrow">Développement C# .NET, Windows, Android, déploiement</p>
        <h1>Applications métier Windows et Android pour petites structures et services techniques.</h1>
        <p class="hero-text">
          Je conçois des outils simples, robustes et adaptés aux besoins réels :
          planning, licences, PDF, Excel, SQLite, MSI/APK, publication privée et automatisation Windows.
        </p>

        <div class="hero-actions">
          <a class="button primary" href="#realisations">Voir les réalisations</a>
          <a class="button secondary" href="#contact">Discuter d'un besoin</a>
        </div>
      </div>

      <div class="hero-panel" aria-label="Exemples de livrables">
        <div class="status-card">
          <span class="status-label">Livrables typiques</span>
          <strong>Application + installateur + documentation</strong>
        </div>
        <div class="metric-grid">
          <div>
            <strong>Windows</strong>
            <span>WinForms, MSI, WiX</span>
          </div>
          <div>
            <strong>Android</strong>
            <span>MAUI, APK, SQLite</span>
          </div>
          <div>
            <strong>Documents</strong>
            <span>PDF, Excel, rapports</span>
          </div>
          <div>
            <strong>Déploiement</strong>
            <span>Scripts, Wi-Fi, Office</span>
          </div>
        </div>
      </div>
    </section>
    <section class="section" id="prestations">
      <div class="section-heading">
        <p class="eyebrow">Prestations</p>
        <h2>Des outils opérationnels, pas des promesses abstraites.</h2>
        <p>
          L'objectif est de remplacer les manipulations fragiles, les fichiers Excel difficiles à maintenir
          ou les procédures manuelles par des applications claires et installables.
        </p>
      </div>

      <div class="service-grid">
        <?php foreach ($services as $service): ?>
          <article class="service-card">
            <span class="service-icon"><?= e($service['number']) ?></span>
            <h3><?= e($service['title']) ?></h3>
            <p><?= e($service['text']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="section section-alt" id="realisations">
      <div class="section-heading">
        <p class="eyebrow">Réalisations</p>
        <h2>Quelques projets concrets déjà développés.</h2>
      </div>

        <div class="project-list">
            <?php foreach ($projects as $project): ?>
                <article class="project-card <?= count($project['images']) > 1 ? 'project-card-gallery' : 'project-card-single' ?>">
                    <div class="project-images">
                        <?php foreach ($project['images'] as $image): ?>
                            <button
                                    type="button"
                                    class="project-image-button"
                                    data-full-image="<?= e($image) ?>"
                                    data-image-alt="<?= e($project['alt']) ?>">
                                <img src="<?= e($image) ?>" alt="<?= e($project['alt']) ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="project-content">
                        <h3><?= e($project['title']) ?></h3>
                        <p><?= e($project['text']) ?></p>

                        <ul class="tag-list">
                            <?php foreach ($project['tags'] as $tag): ?>
                                <li><?= e($tag) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>    </section>

    <section class="section split-section" id="methode">
      <div>
        <p class="eyebrow">Méthode</p>
        <h2>Une progression par version utilisable.</h2>
        <p>
          Je privilégie les prototypes testables rapidement. L'utilisateur voit, corrige et valide
          les fonctions au fur et à mesure, au lieu d'attendre une livraison opaque.
        </p>
      </div>

      <ol class="steps">
        <?php foreach ($steps as $step): ?>
          <li>
            <strong><?= e($step['title']) ?></strong>
            <span><?= e($step['text']) ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>

    <section class="section contact-section" id="contact">
      <div class="contact-card">
        <p class="eyebrow">Contact</p>
        <h2>Vous avez un outil Excel, une procédure manuelle ou une application métier à créer ?</h2>
        <p>
          Présentez le besoin, les fichiers existants, les utilisateurs concernés et le résultat attendu.
          Je peux vous proposer une première approche pragmatique.
        </p>
        <a class="button primary" href="mailto:<?= e($contactEmail) ?>?subject=Demande%20application%20m%C3%A9tier"><?= e($contactEmail) ?></a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <span><?= e($siteName) ?></span>
    <span>Développement d'applications métier Windows et Android</span>
  </footer>
<div class="image-modal" id="imageModal" aria-hidden="true">
    <button type="button" class="image-modal-close" id="imageModalClose" aria-label="Fermer l'image agrandie">
        ×
    </button>

    <img id="imageModalPicture" src="" alt="">
</div>

<script>
    const modal = document.getElementById('imageModal');
    const modalPicture = document.getElementById('imageModalPicture');
    const modalClose = document.getElementById('imageModalClose');

    document.querySelectorAll('.project-image-button').forEach((button) => {
        button.addEventListener('click', () => {
            modalPicture.src = button.dataset.fullImage;
            modalPicture.alt = button.dataset.imageAlt || '';
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    function closeImageModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        modalPicture.src = '';
        modalPicture.alt = '';
    }

    modalClose.addEventListener('click', closeImageModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeImageModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeImageModal();
        }
    });
</script>

</body>
</html>
