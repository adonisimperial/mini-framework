<?php $title = 'About Us'; ?>

<?php require __DIR__ . '/partials/head.php' ?>
<?php require __DIR__ . '/partials/header.php' ?>

Text here

<?php 

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

dd($uri);

?>

<?php require __DIR__ . '/partials/foot.php' ?>