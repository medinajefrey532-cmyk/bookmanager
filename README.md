# Sistema de Gestión de Librería "BookManager" 📚

**Autor:** Jefrey Encarnación  
**Matrícula:** 100687695  

Proyecto Final Individual desarrollado en **PHP 8.x** orientado estrictamente a objetos (POO), con **MySQL (PDO con sentencias preparadas)** y estilizado con una plantilla moderna tipo Dashboard en **Bootstrap 5**, conectado al esquema oficial de 11 tablas (`dblibreria`).

---

## 🚀 Características Principales

1. **Arquitectura POO y Seguridad:**
   - Separación estricta de responsabilidades: `models/`, `views/`, `includes/`, `config/`.
   - Propiedades privadas, encapsulamiento mediante *getters/setters*, y constructor con inyección de dependencia PDO.
   - **Cero inyecciones SQL**: 100% de las consultas utilizan sentencias preparadas (`$stmt->prepare()` y `$stmt->execute()`).

2. **Módulo CRUD de Tiendas (`Semana 1`):**
   - **Crear**: Formulario con validaciones (campos obligatorios y prevención de IDs duplicados).
   - **Leer**: Listado en tabla responsiva con insignias y ubicación de sucursales.
   - **Actualizar**: Edición de nombre, dirección, ciudad, provincia y código postal con datos precargados.
   - **Eliminar**: Pantalla de confirmación detallada con ejecución segura por método `POST`.

3. **Módulo CRUD de Títulos / Libros (`Semana 2`):**
   - **Crear y Editar**: Selección dinámica de editorial mediante un elemento `<select>` cargado desde el modelo con la tabla `publicadores`.
   - **Validaciones**: Verificación de precios y montos no negativos, regalías y campos requeridos.
   - **Relación con Base de Datos**: Integración de claves foráneas entre `titulos` y `publicadores`.

4. **Dashboard Unificado:**
   - Tarjetas de indicadores clave (KPIs): Total de Libros, Tiendas Activas, Ventas Acumuladas y Precio Promedio.
   - Tablas resumen de títulos recientes y sucursales.
   - Barra lateral (*Sidebar*) responsiva con menú retráctil en dispositivos móviles.

---

## 📂 Estructura del Proyecto

```text
bookmanager/
├── assets/
│   └── css/
│       └── style.css            # Estilos personalizados del dashboard
├── config/
│   └── database.php             # Clase de conexión PDO (Local y Remoto)
├── database/
│   └── dblibreria.sql           # Script de creación y datos de prueba
├── includes/
│   ├── header.php               # Menú lateral (Sidebar) y encabezado Bootstrap
│   └── footer.php               # Scripts JS, modal acerca de y pie de página
├── models/
│   ├── Tienda.php               # Modelo POO con métodos CRUD para tiendas
│   ├── Titulo.php               # Modelo POO con métodos CRUD para libros y editoriales
│   └── Publicador.php           # Modelo POO para la tabla de editoriales
├── views/
│   ├── tiendas/
│   │   ├── index.php            # Listado de tiendas
│   │   ├── crear.php            # Formulario de nueva tienda
│   │   ├── editar.php           # Formulario de edición
│   │   └── eliminar.php         # Confirmación y eliminación
│   └── titulos/
│       ├── index.php            # Catálogo de libros
│       ├── crear.php            # Formulario de nuevo libro (<select> dinámico)
│       ├── editar.php           # Formulario de edición de libro
│       └── eliminar.php         # Confirmación y eliminación
├── index.php                    # Dashboard principal
└── README.md
```

---

## 🛠️ Instalación y Configuración Local

1. **Copiar el proyecto:**
   - Coloca la carpeta `bookmanager` dentro de tu directorio web local (por ejemplo `C:\xampp\htdocs\` si usas XAMPP).

2. **Importar la Base de Datos:**
   - Abre **phpMyAdmin** en tu navegador (`http://localhost/phpmyadmin`).
   - Crea una base de datos llamada `dblibreria` (o importa directamente el archivo `database/dblibreria.sql`).
   - Ve a la pestaña **Importar**, selecciona el archivo `database/dblibreria.sql` y presiona **Continuar**.

3. **Ejecutar el proyecto:**
   - Abre tu navegador web y entra a:  
     `http://localhost/bookmanager/index.php`

---

## 🌐 Publicación en InfinityFree (`Semana 3`)

1. Regístrate en [infinityfree.net](https://www.infinityfree.net/) y crea una cuenta con un subdominio gratuito (ej. `tu-libreria.rf.gd`).
2. Entra a **MySQL Databases** en el panel de control y crea tu base de datos remota.
3. Abre **phpMyAdmin** desde InfinityFree e importa el archivo `dblibreria.sql`.
4. Abre `config/database.php` y actualiza las credenciales con los datos que te entregó InfinityFree:
   ```php
   private string $host = "sqlXXX.infinityfree.com";
   private string $db_name = "epiz_XXXXXXXX_dblibreria";
   private string $username = "epiz_XXXXXXXX";
   private string $password = "tu_contraseña_remota";
   ```
5. En el **Online File Manager** de InfinityFree, abre la carpeta `htdocs` y sube los archivos de `bookmanager`.
6. ¡Listo! Abre la URL pública de tu subdominio para verificar el funcionamiento.
