<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test P.1</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
    
    <?php require "../src/views/parts/header.php" ?>
    
    <main class="container flex-grow-1 py-4">
        <h1 class="mb-4">Test P.1 - Home</h1>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Subir Imagen</h5>
                        <p class="card-text">Sube una nueva imagen con descripción</p>
                        <a href="index.php?r=uploadImage" class="btn btn-dark">Ir a Subir</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Ver Imágenes</h5>
                        <p class="card-text">Ve todas las imágenes subidas</p>
                        <a href="index.php?r=viewImages" class="btn btn-dark">Ver Galería</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php require "../src/views/parts/footer.php" ?>
    
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
