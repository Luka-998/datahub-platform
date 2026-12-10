
<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include_once __DIR__ . '/config/db.php';
    #include __DIR__ . '/components/dataset_card.php';

    // function returns popular datasets
    require_once __DIR__ . '/db_helper/db_popularDatasets.php';
    $popularDatasets = getPopularDatasets($databaseConnection);

    //function returns all datasets for the search bar drop menu
    require_once __DIR__ . '/db_helper/db_allDatasets.php';
    $allDatasets = getDatasets($databaseConnection);

    //function returns dataset total dataset count
    require_once __DIR__ . '/db_helper/db_countDatasets.php';
    $count = getDatasetCount($databaseConnection);
    
    //this func. returns new datasets, that are recently uplodaded
    require_once __DIR__ . '/db_helper/db_newDatasets.php';
    $newDatasets = getNewDatasets($databaseConnection);
?>

<!DOCTYPE html>
<html lang="en">
    <?php include __DIR__ . '/components/header.php'; ?>
    <!-- MAIN CONTENT -->
    <main class="main-class">

        <div class="main-box">

            <!-- WELCOME SECTION -->
            <section class="header1">

                <h2 class="h1">
                    Welcome to the DataHub Machine Learning Repository
                </h2>

                <p class="p1">
                    We currently have
                    <b><?= $count ?></b>
                    datasets as a service to the Machine Learning community.
                </p>

            </section>

            <!-- ACTION BUTTONS -->
            <div class="wrap-buttons">

                <a href="/WebApp/dataset_page.php" class="btn-dataset">
                    VIEW DATASETS
                </a>

                <a href="/WebApp/login.php" class="btn-login">
                    CONTRIBUTE A DATASET
                </a>

            </div>

            <!-- DATASET SECTIONS -->
            <div class="grid-columns">

                <!-- POPULAR DATASETS -->
                <section class="dataset-section popular-column">

                    <h2 class="desc">Popular Datasets</h2>
                    <div class="divider"></div>

                    <div class="dataset-list flex-column">
                        <!-- SINGLE DATASET CARD -->
                        <?php foreach($popularDatasets as $dataset): ?>
                            <?php include __DIR__ . '/components/dataset_card.php';?>
                        <?php endforeach; ?>
                        <p class='plast'>SEE MORE POPULAR DATASETS</p>
                        <!-- END DATASET CARD -->
                    </div>

                </section>

                <!-- NEW DATASETS -->
                <section class="dataset-section added-column">
                    <h2 class="desc">New Datasets</h2>
                    <div class="divider"></div>
                        <div class="dataset-list flex-column">
                            <?php foreach($newDatasets as $dataset): ?>
                                <?php include __DIR__. '/components/dataset_card.php';?>
                            <?php endforeach; ?>
                            <p class='plast'>SEE MORE NEW DATASETS</p>
                        </div>
                    </div>

                </section>


            </div>

        </div>

    </main>

</body>
</html>
