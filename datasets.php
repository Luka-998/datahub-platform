<?php
    error_reporting(E_ALL);
    ini_set("display_errors",1);
    include_once __DIR__ . "/config/db.php";
    require_once __DIR__ . "/db_helper/db_allDatasets.php";
    $allDatasets = getDatasets($databaseConnection);

    
?>

<!DOCTYPE html>
<html lang="en">
    <?php include __DIR__ . '/components/header.php'; ?>
    <main class = "main-class">
        <div class="grid-box-two-columns">
            <nav class="navbar-datasets">
                <section class="nav-column">
                    <h2>Filters</h2>
                    <form class="search-datasets" action="/WebApp/datasets/php" method="GET" role="search">
                        <input class="s1"
                            type="search"
                            name="q"
                            list="dataset-list"
                            placeholder="Search datasets..."
                            autocomplete="off"
                        >
                        <datalist id="dataset-list">
                            <?php foreach ($allDatasets as $all): ?>
                                <option value="<?= htmlspecialchars($all['dataset_name'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </form>
                </section>
            </nav>

            <div class="datasets-list">
                <div class = "header">     
                    <h2>Browse Datasets</h2>
                <div class ="sort-buttons">
                    <button type="button" class="dropdown-btn">Sort by</button>
                        <div class="dropdown-menu">
                            <ul>
                                <a href="/WebApp/datasets/php">This</a>
                            </ul>
                <?php foreach ($allDatasets as $data): ?>
                    <div><?= htmlspecialchars($data['dataset_name'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endforeach; ?>
            </div>
        </div>
