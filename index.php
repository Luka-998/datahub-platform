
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
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataHub ML</title>
    <link rel="stylesheet" href="/WebApp/assets/style.css?v=2 ">
</head>

<body>

    <!-- HEADER -->
    <header class="header-bar">

        <!-- LOGO AND BRAND -->
        <div class="navbar-start-gap1">
            <img
                src="/WebApp/assets/artificial-intelligence-svgrepo-com.svg"
                class="img1"
                alt="DataHub ML logo"
            >

            <div class="brand-text">
                <h1>DataHub ML</h1>
                <p>Browse Machine Learning Datasets</p>
            </div>
        </div>

        <!-- NAVIGATION -->
        <nav class="center-bar">
            <ul class="menu-horizontal">

                <li class="menu-horizontal-hover">
                    <a href="/WebApp/datasets.php" class="a1">
                        Datasets
                    </a>
                </li>

                <li class="menu-horizontal-hover">
                    <a href="/WebApp/login.php" class="a1">
                        Contribute a dataset
                    </a>
                </li>

                <li class="menu-horizontal-hover">
                    <a href="/WebApp/about.php" class="a1">
                        About me
                    </a>
                </li>

            </ul>
        </nav>

        <!-- SEARCH -->
        <div class="navbar-end-gap1">

            <form
                class="search-form"
                action="/WebApp/index.php"
                method="GET"
                role="search"
            >
                <input
                    class="s1"
                    type="search"
                    name="q"
                    list="dataset-list"
                    placeholder="Search datasets..."
                    autocomplete="off"
                >

                <datalist id="dataset-list">
                    <?php foreach ($allDatasets as $all): ?>
                        <option value="<?=htmlspecialchars($all['dataset_name'],ENT_QUOTES,"UTF-8")?>">
                    <?php endforeach; ?>
                </datalist>

                <button class="btn1" type="submit">
                    Go
                </button>
            </form>

        </div>

    </header>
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
