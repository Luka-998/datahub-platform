<article class='dataset-card'>
    <img class='dataset-card-image' src="<?= htmlspecialchars($dataset['image_path'])?>" alt='image'>
    <div class='dataset-card-content'>
        <h3><?=htmlspecialchars($dataset['dataset_name'])?></h3>
        <div class = 'dataset-card-description'>
        <p><?=htmlspecialchars($dataset['description'])?></p>
        </div>
        <div class='dataset-card-meta'>
            <img class='dataset-card-type-icon' src='/WebApp/assets/search-svgrepo-com.svg'>
            <?=htmlspecialchars($dataset['type_name'])?>
            <img class='dataset-card-type-icon' src='/WebApp/assets/rows-svgrepo-com.svg'>
            <span><?= $dataset['num_instances']!== null 
                ? (int) $dataset['num_instances'] . ' instances' : 'instances n/a'?></span>
            <img class='dataset-card-type-icon' src='/WebApp/assets/columns-svgrepo-com.svg'>
            <span><?= ($dataset['num_features']!== null) ? (int) $dataset['num_features'] . ' features' : 'features n/a'?></span>
        </div>
    </div>
</article> 