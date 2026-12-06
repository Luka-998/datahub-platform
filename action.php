<!DOCTYPE html>
<html>
    <head>
        <title>PHP Test</title>
        <link rel="stylesheet" href="assets/style.css">

    </head>
    <body>
        <div class="reply"> 
            <p>Hi <?php echo htmlspecialchars($_POST['name']); ?></p>
        </div>
    </body>
</html>