<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Música</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
    
    <?php require "../src/views/parts/header.php" ?>
    
    <main class="container flex-grow-1 py-4">
        <h1 class="mb-4">Música Subida</h1>
        
        <?php if (empty($musicList)): ?>
            <p>No hay música subida</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($musicList as $music): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($music['name']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($music['description']) ?></p>
                                <?php if ($music['audio']): ?>
                                    <audio controls class="w-100 audio-player">
                                        <source src="music/items/<?= htmlspecialchars($music['audio']) ?>" type="audio/mpeg">
                                        Tu navegador no soporta el elemento de audio.
                                    </audio>
                                <?php endif; ?>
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
