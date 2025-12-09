# RRSS-Comunidades (Libro de Novedades)

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)
![Inertia.js](https://img.shields.io/badge/Inertia.js-1.x-9553E9?style=for-the-badge&logo=inertia&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)

**Sistema de gestión de comunicaciones internas y comunidades**

[Características](#características-principales) • [Instalación](#instalación) • [Arquitectura](#arquitectura) • [API](#api-rest) • [Desarrollo](#desarrollo)

</div>

---

## 📌 Nota sobre este Repositorio

> **Re-master para la comunidad**: Este proyecto es un re-master del código original desarrollado internamente para una empresa. Por motivos de privacidad y confidencialidad, se han eliminado los módulos específicos de la empresa y se ha adaptado para uso de la comunidad de código abierto.
>
> El código ha sido limpiado, documentado y preparado para que cualquier persona pueda utilizarlo, modificarlo y contribuir al proyecto.

---

## Descripción General

**Libro de Novedades** es una plataforma corporativa de gestión de comunicaciones diseñada para organizaciones que necesitan centralizar, organizar y distribuir información entre sus equipos. Construido con arquitectura moderna, el sistema permite la creación de comunidades segmentadas, gestión de anuncios, sistema de reacciones, comentarios con menciones, y notificaciones en tiempo real.

### Casos de Uso

- Comunicaciones departamentales en empresas medianas/grandes
- Anuncios y actualizaciones corporativas
- Gestión de múltiples equipos o sucursales
- Sistema de boletines internos
- Plataforma de comunicación institucional

---

## Características Principales

### Sistema de Comunidades
- **Gestión Multi-tenant**: Comunidades independientes con administración descentralizada
- **Control de Acceso**: Sistema de permisos basado en roles (RBAC)
- **Jerarquía de Usuarios**: Propietarios, administradores y miembros
- **Slug URLs**: URLs amigables para cada comunidad

### Gestión de Noticias/Anuncios
- **Editor de Contenido**: Creación de anuncios con título, contenido y imágenes
- **Estados de Publicación**: Sistema de borradores y publicación controlada
- **Soft Deletes**: Eliminación lógica con capacidad de recuperación
- **Filtrado Avanzado**: Por comunidad, estado, autor y fechas
- **Versionado Automático**: Tracking de cambios con timestamps

### Sistema de Interacción Social
- **Reacciones con Emojis**: Sistema completo de reacciones (👍 👏 ❤️ 😊 🎉)
- **Comentarios Threaded**: Sistema de comentarios con soporte de menciones
- **Menciones de Usuarios**: Autocompletado con @username
- **Contador de Interacciones**: Métricas en tiempo real

### Notificaciones y Alertas
- **Sistema de Colas**: Notificaciones asíncronas con Laravel Queue
- **Múltiples Canales**: Base de datos, email, broadcast
- **Notificaciones Contextuales**:
  - Nueva noticia publicada en comunidades suscritas
  - Menciones en comentarios
  - Reacciones a publicaciones propias
- **Centro de Notificaciones**: Panel centralizado con marca de leído/no leído

### Dashboard Administrativo
- **Analytics en Tiempo Real**: Métricas de comunidades y contenido
- **Gráficos Interactivos**: Chart.js para visualización de datos
- **Exportación de Datos**: Exportar métricas a Excel (XLSX)
- **Gestión de Usuarios**: CRUD completo con asignación de roles
- **Gestión de Roles**: Sistema de permisos personalizable

### API REST
- **Sanctum Authentication**: API tokens seguros
- **Endpoints RESTful**: Arquitectura estándar REST
- **Documentación OpenAPI**: Swagger/OpenAPI ready
- **Rate Limiting**: Protección contra abuso
- **CORS Configurado**: Listo para aplicaciones externas

---

## Stack Tecnológico

### Backend
```
PHP 8.2+                    - Lenguaje base con tipado estricto
Laravel 11.x                - Framework principal
Laravel Jetstream 5.x       - Autenticación y gestión de usuarios
Laravel Sanctum 4.x         - Autenticación API con tokens
Inertia.js 1.x             - SSR híbrido (server-driven SPA)
```

### Frontend
```
Vue.js 3.5+                 - Framework reactivo con Composition API
Vite 6.x                    - Build tool ultra-rápido
TailwindCSS 3.4+           - Utility-first CSS framework
Headless UI                 - Componentes accesibles sin estilos
Heroicons 2.x              - Iconos SVG optimizados
Radix Vue                   - Componentes primitivos accesibles
Chart.js 4.x               - Visualización de datos
date-fns 4.x               - Manipulación de fechas
SheetJS (xlsx)             - Exportación Excel
```

### Infraestructura
```
MySQL/MariaDB              - Base de datos relacional
Queue System               - Procesamiento asíncrono
Cache System               - Caching de consultas
Vite HMR                   - Hot Module Replacement
Concurrently               - Gestión de procesos de desarrollo
```

### Herramientas de Desarrollo
```
Pest PHP 3.x               - Testing framework moderno
Laravel Pint               - Code styling (PSR-12)
Laravel Pail               - Log viewer en tiempo real
Composer 2.x               - Gestión de dependencias PHP
npm/pnpm                   - Gestión de dependencias JS
```

---

## Arquitectura

### Patrón de Diseño

El proyecto sigue los principios de **Clean Architecture** y **Domain-Driven Design (DDD)**:

```
┌─────────────────────────────────────────────────┐
│              Capa de Presentación               │
│     (Inertia.js + Vue.js Components)           │
├─────────────────────────────────────────────────┤
│              Capa de Aplicación                 │
│        (Controllers + Actions + Jobs)           │
├─────────────────────────────────────────────────┤
│              Capa de Dominio                    │
│     (Models + Policies + Business Logic)        │
├─────────────────────────────────────────────────┤
│            Capa de Infraestructura              │
│   (Database + Queue + Cache + Notifications)    │
└─────────────────────────────────────────────────┘
```

### Estructura del Proyecto

```
app/
├── Actions/                 # Acciones de negocio (Jetstream)
│   └── Fortify/            # Acciones de autenticación
├── Console/
│   └── Commands/           # Comandos Artisan personalizados
├── Http/
│   ├── Controllers/        # Controladores web
│   │   └── Api/           # Controladores API REST
│   └── Middleware/         # Middlewares personalizados
├── Jobs/                   # Jobs para colas (notificaciones)
├── Models/                 # Modelos Eloquent (Entidades)
├── Notifications/          # Notificaciones personalizadas
├── Policies/              # Políticas de autorización
└── Providers/             # Service Providers

database/
├── factories/             # Factories para testing
├── migrations/            # Migraciones de BD
└── seeders/              # Seeders de datos iniciales

resources/
├── js/
│   ├── Components/        # Componentes Vue reutilizables
│   ├── Layouts/          # Layouts de aplicación
│   └── Pages/            # Páginas Inertia.js
├── css/                  # Estilos globales
└── views/                # Vistas Blade (mínimas)

routes/
├── web.php               # Rutas web con Inertia
├── api.php               # Rutas API REST
└── console.php           # Rutas de comandos

tests/
├── Feature/              # Tests de integración
└── Unit/                 # Tests unitarios
```

### Modelos de Datos

```
User (usuarios)
├── hasMany → News (autor de noticias)
├── hasMany → Comments (autor de comentarios)
├── hasMany → NewsReactions (reacciones)
├── belongsToMany → Community (miembros)
└── hasOne → Role (rol del sistema)

Community (comunidades)
├── belongsTo → User (propietario)
├── belongsToMany → User (miembros con pivot is_admin)
└── hasMany → News (noticias de la comunidad)

News (noticias/anuncios)
├── belongsTo → User (autor)
├── belongsTo → Community (comunidad)
├── hasMany → Comment (comentarios)
├── hasMany → NewsReaction (reacciones)
└── SoftDeletes (eliminación lógica)

Comment (comentarios)
├── belongsTo → User (autor)
├── belongsTo → News (noticia)
└── hasManyThrough → User (menciones)

NewsReaction (reacciones)
├── belongsTo → User (usuario que reaccionó)
└── belongsTo → News (noticia)

Role (roles)
├── hasMany → User (usuarios con este rol)
└── sistema: admin, moderator, user
```

---

## Requisitos del Sistema

### Requisitos Mínimos
- **PHP**: 8.2 o superior
- **Composer**: 2.x
- **Node.js**: 18.x o superior
- **npm/pnpm**: última versión
- **MySQL**: 8.0+ o MariaDB 10.6+
- **Extensiones PHP requeridas**:
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML
  - GD o Imagick (procesamiento de imágenes)

### Requisitos Recomendados
- **Servidor**: Apache 2.4+ con mod_rewrite o Nginx 1.20+
- **RAM**: Mínimo 512MB, recomendado 2GB+
- **Redis**: Para colas y cache en producción
- **Supervisor**: Para gestión de workers de colas
- **SSL**: Certificado para HTTPS en producción

---

## Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/davidbadelllab/RRSS-Comunidades.git
cd RRSS-Comunidades
```

### 2. Instalar Dependencias

```bash
# Dependencias PHP
composer install

# Dependencias JavaScript
npm install
# o con pnpm (más rápido)
pnpm install
```

### 3. Configuración del Entorno

```bash
# Copiar archivo de configuración
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```

### 4. Configurar Base de Datos

Editar `.env` con tus credenciales:

```env
APP_NAME="Libro de Novedades"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=librodenovedades
DB_USERNAME=root
DB_PASSWORD=tu_password

QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
```

### 5. Ejecutar Migraciones

```bash
# Crear estructura de base de datos
php artisan migrate

# Con datos de prueba (opcional)
php artisan migrate --seed
```

### 6. Configurar Storage

```bash
# Crear enlace simbólico para archivos públicos
php artisan storage:link
```

### 7. Compilar Assets

```bash
# Desarrollo con HMR
npm run dev

# Producción (optimizado)
npm run build
```

---

## Desarrollo

### Levantar el Entorno de Desarrollo

```bash
# Opción 1: Comando integrado (recomendado)
composer dev
# Inicia simultáneamente:
# - Servidor PHP (puerto 8000)
# - Queue worker (notificaciones)
# - Laravel Pail (logs en tiempo real)
# - Vite dev server (HMR)

# Opción 2: Manual
# Terminal 1: Servidor PHP
php artisan serve

# Terminal 2: Queue worker
php artisan queue:work

# Terminal 3: Vite dev server
npm run dev
```

Acceder a: `http://localhost:8000`

### Configuración de Roles Inicial

```bash
# Crear roles del sistema
php artisan db:seed --class=RoleSeeder

# Asignar rol admin al primer usuario
php artisan tinker
>>> $user = User::first();
>>> $user->role_id = 1; // 1 = admin
>>> $user->save();
```

### Debugging

```bash
# Ver logs en tiempo real
php artisan pail

# Limpiar cache
php artisan optimize:clear

# Ver rutas registradas
php artisan route:list

# Ver jobs en cola
php artisan queue:work --verbose
```

---

## API REST

### Autenticación

La API utiliza Laravel Sanctum con tokens de acceso personal.

#### Obtener Token

```http
POST /api/login
Content-Type: application/json

{
  "email": "usuario@ejemplo.com",
  "password": "tu_password"
}
```

**Respuesta:**
```json
{
  "token": "1|abcdef123456...",
  "user": {
    "id": 1,
    "name": "Usuario",
    "email": "usuario@ejemplo.com",
    "role": "admin"
  }
}
```

#### Uso del Token

```http
GET /api/news/all
Authorization: Bearer 1|abcdef123456...
Accept: application/json
```

### Endpoints Principales

#### Noticias

```http
# Listar todas las noticias publicadas
GET /api/news/all

# Listar noticias de mi comunidad
GET /api/news

# Crear noticia
POST /api/news
{
  "title": "Título",
  "content": "Contenido",
  "community_id": 1,
  "is_published": true
}

# Reaccionar a noticia
POST /api/news/{id}/react
{
  "emoji_type": "like"
}

# Toggle like rápido
POST /api/news/{id}/toggle-like
```

#### Comentarios

```http
# Listar comentarios de noticia
GET /api/news/{id}/comments

# Crear comentario
POST /api/news/{id}/comments
{
  "content": "Excelente noticia @username",
  "mentions": [{"user_id": 2, "username": "username"}]
}

# Eliminar comentario
DELETE /api/news/{id}/comments/{commentId}
```

#### Comunidades

```http
# Listar comunidades
GET /api/communities

# Crear comunidad
POST /api/communities
{
  "name": "Mi Comunidad",
  "slug": "mi-comunidad",
  "description": "Descripción"
}

# Unirse a comunidad
POST /api/communities/{id}/join

# Salir de comunidad
POST /api/communities/{id}/leave

# Toggle admin a miembro
POST /api/communities/{id}/toggle-admin
{
  "user_id": 2
}
```

#### Dashboard

```http
# Obtener métricas (solo admin)
GET /api/dashboard

# Exportar datos a Excel
POST /api/export-community-data
{
  "community_id": 1,
  "start_date": "2025-01-01",
  "end_date": "2025-12-31"
}
```

### Códigos de Respuesta

```
200 OK                  - Solicitud exitosa
201 Created             - Recurso creado
204 No Content          - Eliminación exitosa
400 Bad Request         - Datos inválidos
401 Unauthorized        - No autenticado
403 Forbidden           - Sin permisos
404 Not Found           - Recurso no encontrado
422 Unprocessable       - Validación fallida
429 Too Many Requests   - Rate limit excedido
500 Server Error        - Error del servidor
```

---

## Testing

### Ejecutar Tests

```bash
# Todos los tests
php artisan test

# Con cobertura
php artisan test --coverage

# Tests específicos
php artisan test --filter=NewsTest

# Tests en paralelo (más rápido)
php artisan test --parallel
```

### Estructura de Tests

```php
// tests/Feature/NewsTest.php
test('usuario puede crear noticia en su comunidad', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();

    $this->actingAs($user)
         ->post("/news", [
             'title' => 'Test',
             'content' => 'Contenido',
             'community_id' => $community->id
         ])
         ->assertRedirect()
         ->assertSessionHas('success');

    $this->assertDatabaseHas('news', ['title' => 'Test']);
});
```

---

## Seguridad

### Políticas de Autorización

El sistema implementa Policies de Laravel para control granular:

```php
// app/Policies/NewsPolicy.php
- viewAny: Ver lista de noticias
- view: Ver noticia específica
- create: Crear noticia (miembros de comunidad)
- update: Editar noticia (solo autor o admins)
- delete: Eliminar noticia (solo autor o admins)
- publish: Publicar noticia (admins de comunidad)
```

### Protecciones Implementadas

- **CSRF Protection**: Tokens en todos los formularios
- **SQL Injection**: Eloquent ORM con prepared statements
- **XSS Protection**: Sanitización automática de Vue.js
- **Mass Assignment**: `$fillable` en todos los modelos
- **Rate Limiting**: Throttling en API y web
- **Password Hashing**: Bcrypt con rounds configurables
- **2FA**: Autenticación de dos factores (Jetstream)
- **Session Security**: Tokens rotados, cookies secure/httponly

### Mejores Prácticas

```bash
# Auditoría de dependencias
composer audit

# Análisis estático
./vendor/bin/phpstan analyse

# Code style
./vendor/bin/pint
```

---

## Optimización y Rendimiento

### Cache

```bash
# Cache de configuración
php artisan config:cache

# Cache de rutas
php artisan route:cache

# Cache de vistas
php artisan view:cache

# Cache de eventos
php artisan event:cache

# Limpiar todo el cache
php artisan optimize:clear
```

### Base de Datos

```php
// Eager loading para N+1 queries
News::with(['author', 'community', 'reactions'])
    ->paginate(20);

// Query caching
Cache::remember('news_' . $communityId, 3600, function () {
    return News::published()->get();
});
```

### Colas

```bash
# Configurar supervisor para workers (producción)
# /etc/supervisor/conf.d/laravel-worker.conf

[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
numprocs=4
user=www-data
```

---

## Deployment (Producción)

### Checklist

```bash
# 1. Optimizaciones
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 2. Configuración
APP_ENV=production
APP_DEBUG=false
QUEUE_CONNECTION=redis
CACHE_STORE=redis
SESSION_DRIVER=redis

# 3. Permisos
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 4. Migraciones
php artisan migrate --force

# 5. Queue worker (supervisor)
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-worker:*
```

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name dominio.com;
    root /path/to/librodenovedades/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## Contribución

### Workflow

1. Fork del proyecto
2. Crear rama feature: `git checkout -b feature/nueva-funcionalidad`
3. Commit cambios: `git commit -am 'feat: añadir nueva funcionalidad'`
4. Push a la rama: `git push origin feature/nueva-funcionalidad`
5. Crear Pull Request

### Convenciones

- **Commits**: [Conventional Commits](https://www.conventionalcommits.org/)
- **Code Style**: PSR-12 (Laravel Pint)
- **Testing**: Cobertura mínima 80%
- **Documentación**: PHPDoc en métodos públicos

---

## Roadmap

### Próximas Características

- [ ] Sistema de etiquetas/tags para noticias
- [ ] Búsqueda full-text con Elasticsearch
- [ ] Notificaciones push (web push)
- [ ] Editor WYSIWYG avanzado (TipTap)
- [ ] Sistema de adjuntos/archivos
- [ ] Múltiples idiomas (i18n)
- [ ] Modo oscuro persistente
- [ ] API GraphQL
- [ ] App móvil (React Native/Flutter)
- [ ] Integración con Slack/Teams

---

## Licencia

Este proyecto está bajo la Licencia MIT. Ver archivo [LICENSE](LICENSE) para más detalles.

---

## Soporte

- **Issues**: [GitHub Issues](https://github.com/davidbadelllab/RRSS-Comunidades/issues)
- **Discusiones**: [GitHub Discussions](https://github.com/davidbadelllab/RRSS-Comunidades/discussions)
- **Contribuir**: Ver [CONTRIBUTING.md](CONTRIBUTING.md)

---

<div align="center">

**Construido con** ❤️ **usando Laravel + Vue.js**

**Re-master por [David Badell](https://github.com/davidbadelllab) para la comunidad**

[⬆ Volver arriba](#rrss-comunidades-libro-de-novedades)

</div>
