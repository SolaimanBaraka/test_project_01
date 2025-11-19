<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Imagen</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
    
    <?php require "../src/views/parts/header.php" ?>
    
    <main class="container flex-grow-1 py-4">
        <h1 class="mb-4">Subir Imagen</h1>
        
        <?php if (isset($message) && $message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form action="index.php?r=uploadImage" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" rows="3" class="form-control"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Imagen</label>
                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif" required>
                    </div>
                    
                    <button type="submit" class="btn btn-dark">Subir Imagen</button>
                </form>
            </div>
        </div>
    </main>
    
    <?php require "../src/views/parts/footer.php" ?>
    
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
