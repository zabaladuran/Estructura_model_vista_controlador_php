# mi_web Project

## Descripción
Este proyecto es una aplicación web simple que permite a los usuarios enviar mensajes a través de un formulario de contacto. La aplicación está estructurada en un patrón MVC (Modelo-Vista-Controlador) y utiliza PHP para la lógica del servidor.

## Estructura del Proyecto
El proyecto tiene la siguiente estructura de archivos:

```
mi_web/
├── index.php                  # Punto de entrada de la aplicación
├── controller/                # Controladores de la aplicación
│   ├── HomeController.php     # Controlador para la vista principal
│   └── ContactController.php   # Controlador para el formulario de contacto
├── model/                     # Modelos de datos
│   ├── Database.php           # Manejo de la conexión a la base de datos
│   └── Message.php            # Representación de un mensaje
├── view/                      # Vistas de la aplicación
│   ├── home.view.php          # Vista principal
│   ├── contact.view.php       # Vista del formulario de contacto
│   ├── layout/                # Archivos de diseño
│   │   ├── header.php         # Encabezado común
│   │   └── footer.php         # Pie de página común
│   ├── css/                   # Archivos CSS
│   │   └── style.css          # Estilos de la aplicación
│   ├── js/                    # Archivos JavaScript
│   │   └── app.js             # Funcionalidad del lado del cliente
│   └── img/                   # Imágenes de la aplicación
│       └── logo.png           # Logo de la aplicación
├── config/                    # Configuración de la aplicación
│   └── config.php             # Credenciales de la base de datos
└── database.sql               # Script SQL para crear la base de datos
```

## Instalación
1. Clona el repositorio en tu máquina local.
2. Importa el archivo `database.sql` en tu gestor de base de datos para crear las tablas necesarias.
3. Configura las credenciales de la base de datos en `config/config.php`.
4. Abre `index.php` en tu navegador para acceder a la aplicación.

## Uso
- La página principal se puede acceder a través de la ruta raíz.
- El formulario de contacto se puede acceder desde la página principal y permite a los usuarios enviar mensajes.

## Contribuciones
Las contribuciones son bienvenidas. Si deseas contribuir, por favor abre un issue o envía un pull request.

## Licencia
Este proyecto está bajo la Licencia MIT.