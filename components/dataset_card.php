<article class='dataset-card'>
    <img class='dataset-card-image' src='/WebApp/assets/chip-ai-svgrepo-com.svg' alt='image'>
    <div class='dataset-card-content'>
        <h3><?=htmlspecialchars($dataset['dataset_name'])?></h3>
        <p><?=htmlspecialchars($dataset['description'])?></p>


        <div class='dataset-card-meta'>
            <span><?= $dataset['num_instances']!== null 
                    ? (int) $dataset['num_instances'] . ' instances' : 'instances n/a'?></span>
            <span><?= if ($dataset['num_instances']!== null) ? (int) $dataset['num_instances'] . ' instances' : 'instances n/a'?></span>
        </div>
    </div>
</article> 