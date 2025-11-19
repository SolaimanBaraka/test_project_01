<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Imágenes</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
    
    <?php require "../src/views/parts/header.php" ?>
    
    <main class="container flex-grow-1 py-4">
        <h1 class="mb-4">Imágenes Subidas</h1>
        
        <?php if (empty($items)): ?>
            <p>No hay imágenes subidas</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($items as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <?php if ($item['image']): ?>
                                <img src="images/items/<?= htmlspecialchars($item['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($item['description']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    
    <?php require "../src/views/parts/footer.php" ?>
    
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
