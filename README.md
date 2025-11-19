# Test Framework P.1

Framework de prueba mínimo con PHP, MySQL, Docker y subida de archivos.

## Características

- ✅ PHP 8.2 con Apache
- ✅ MariaDB con datos de prueba
- ✅ Sistema de cookies
- ✅ Subida de imágenes
- ✅ Event listeners en JavaScript
- ✅ Bootstrap 5
- ✅ Patrón MVC simple

## Estructura

```
TESTP.1/
├── db/                     # Scripts SQL
├── public/                 # Carpeta pública
│   ├── index.php          # Entry point
│   ├── css/               # Estilos
│   ├── js/                # JavaScript
│   └── uploads/           # Archivos subidos
└── src/
    ├── config.php         # Configuración
    ├── Container.php      # DI Container
    ├── controllers/       # Controladores
    ├── Models/            # Modelos
    ├── views/             # Vistas
    └── Emeset/            # Framework mínimo
```

## Instalación

1. Construir y levantar containers:
```bash
docker-compose up -d --build
```

2. Acceder a la aplicación:
- Web: http://localhost:8081
- MySQL: localhost:3307

## Funcionalidades de prueba

- **Cookies**: Contador de visitas persistente
- **Upload**: Subida de imágenes con preview
- **JavaScript**: Event listeners para interactividad
- **Database**: CRUD básico de items

## Credenciales

- MySQL User: test_user
- MySQL Password: test123
- Database: db_test
