<?php
$siteTitle = 'Portfolio | Web Developer';
require __DIR__ . '/data/portfolio.php';
?>

<?php require __DIR__ . '/components/header.php'; ?>
<?php require __DIR__ . '/components/navbar.php'; ?>

<main>
    <?php require __DIR__ . '/components/hero.php'; ?>
    <?php require __DIR__ . '/components/about.php'; ?>
    <?php require __DIR__ . '/components/skills.php'; ?>
    <?php require __DIR__ . '/components/experience.php'; ?>
    <?php require __DIR__ . '/components/projects.php'; ?>
    <?php require __DIR__ . '/components/contact.php'; ?>
</main>

<?php require __DIR__ . '/components/footer.php'; ?>
