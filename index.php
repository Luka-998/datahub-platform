
<?php
    include_once __DIR__ . '/config/db.php';

    // Dataset names for search suggestions
    $sql = "SELECT dataset_name FROM dataset ORDER BY dataset_name ASC";
    $stmt = $databaseConnection->query($sql);
    $datasets = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Total number of datasets
    $sql1 = "SELECT COUNT(*) FROM dataset";
    $stmt1 = $databaseConnection->query($sql1);
    $count = $stmt1->fetchColumn();

    // popular datasets
    $sql2 = " SELECT
                    dataset.dataset_name,
                    dataset.num_features,
                    dataset.num_instances,
                    dataset.description,
                    download.dataset_id,
                    image.image_path,
                    type.type_name,
                    COUNT(*) as total
              FROM dataset
              INNER JOIN download ON dataset.dataset_id = download.dataset_id
              INNER JOIN image on dataset.image_id = image.image_id
              INNER JOIN dataset_type ON dataset.dataset_id = dataset_type.dataset_id
              INNER JOIN type ON dataset_type.type_id = type.type_id
              GROUP BY dataset_name
              HAVING total > 1
            
              ORDER BY total desc
              LIMIT 5";

            
    $stmtn2 = $databaseConnection ->query($sql2);
    $info = $stmtn2->fetchAll(PDO::FETCH_ASSOC);


    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataHub ML</title>
    <link rel="stylesheet" href="/WebApp/assets/style.css?v=2">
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
                    <a href="/WebApp/search.php" class="a1">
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
                    <?php foreach ($datasets as $data): ?>
                        <option value="<?= htmlspecialchars($data, ENT_QUOTES, 'UTF-8') ?>">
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
                    <b><?= (int) $count ?></b>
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
                        <article class="dataset-card">
                            <?php foreach ($info as $inf): ?>
                                <?= htmlspecialchars($inf['dataset_name']);?>
                            <!-- DATASET IMAGE -->
                            <div class="dataset-card-avatar">
                                <img
                                    class="dataset-card-image"
                                    src=<?= htmlspecialchars($inf['image_path']);?>
                                    alt=""

                                >
                            </div>

                            <!-- DATASET INFORMATION -->
                            <div class="dataset-card-content">

                                <h3 class="dataset-card-name">
                                    <?php htmlspecialchars($inf['dataset_name']);?>
                                </h3>

                                <p class="dataset-card-description">
                                    <?= htmlspecialchars($inf['description']);?>
                                </p>

                                <!-- DATASET METADATA -->
                                <div class="dataset-card-meta">
                                
                                    <span class="dataset-card-type">
                                        <img
                                            src= "/WebApp/assets/search-svgrepo-com.svg"
                                            class="dataset-card-type-icon"
                                            alt=""
                                            width='35px'
                                            height='35px'
                                        >
                                        <?= htmlspecialchars($inf['type_name']);?>
                                        
                                    </span>

                                    <span class="dataset-card-instances">
                                        <img 
                                            src="/WebApp/assets/rows-svgrepo-com.svg"
                                            class = "dataset-card-type-icon"
                                            width='75px'
                                            height='75px'
                                        >
                                        <?= htmlspecialchars($inf['num_instances']) . " instances";?>
                                    </span>

                                    <span class="dataset-card-features">
                                        <img 
                                            src = "/WebApp/assets/columns-svgrepo-com.svg"
                                            class = "dataset-card-type-icon"
                                            width='75px'
                                            height='75px'
                                        >
                                        <?= htmlspecialchars($inf['num_features']) . " features";?>
                                    </span>

                                </div>

                            </div>
                        <?php endforeach; ?>
                        </article>
                        
                        <!-- END DATASET CARD -->
                    </div>

                </section>

                <!-- NEW DATASETS -->
                <section class="dataset-section added-column">

                    <h2 class="desc">New Datasets</h2>
                    <div class="divider"></div>

                    <div class="dataset-list flex-column">

                        

                    </div>

                </section>

            </div>

        </div>

    </main>

</body>
</html>
