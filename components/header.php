<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataHub ML</title>
    <link rel="stylesheet" href="/WebApp/assets/style.css?v=4">
</head>

<body>

    <!-- HEADER -->
    <header class="header-bar">

        <!-- LOGO AND BRAND -->
        <div class="navbar-start-gap1">
            <a href='/WebApp/index.php'>
                <img
                    src="/WebApp/assets/artificial-intelligence-svgrepo-com.svg"
                    class="img1"
                    alt="DataHub ML logo"
                >
            <script src="/WebApp/assets/js/logo.js"></script>
            </a>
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
        <script async src="/WebApp/assets/js/buttons.js"></script>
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