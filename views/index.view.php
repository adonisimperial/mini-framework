<?php $title = 'Home'; ?>

<?php require __DIR__ . '/partials/head.php' ?>
<?php require __DIR__ . '/partials/header.php' ?>

<h2>List of Apps</h2>

<ul>
    <?php foreach ($filtered_app as $app) : ?>
        <li>
            <?= "{$app['app_name']} ({$app['launch_date']}) by {$app['developer']}" ?>
        </li>
    <?php endforeach ?>
</ul>

<?php 

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

dd($uri);

?>

<?php require __DIR__ . '/partials/foot.php' ?>
