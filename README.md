# Historial de Notas de Jugador

![Laravel](https://img.shields.io/badge/Laravel-12.55.1-FF2D20?style=flat-square&logo=laravel)
![Livewire](https://img.shields.io/badge/Livewire-3.7.11-FB70A9?style=flat-square&logo=livewire)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php)

## Descripción

Módulo profesional de gestión de historial de notas para jugadores. Permite a usuarios autorizados crear, visualizar y filtrar notas detalladas sobre el desempeño y observaciones de jugadores, con búsqueda avanzada, paginación y persistencia de datos en tiempo real.

## 🎯 Características Principales

### Gestión de Notas
- ✅ **Crear notas** con validación completa (máx. 1000 caracteres)
- ✅ **Visualizar historial** de notas por jugador
- ✅ **Búsqueda avanzada** por autor, contenido y fecha
- ✅ **Filtrado por período** (Hoy, Últimos 7 días, Este mes, Todos)
- ✅ **Paginación flexible** (5, 10, 25, 50 registros)
- ✅ **Ordenamiento** por autor y fecha
- ✅ **Auto-refresh** de tabla sin recarga de página

### Control de Acceso
- ✅ **Sistema de permisos** granular
- ✅ **Control de roles** (Admin, Usuario Regular)
- ✅ **Validación de permisos** en tiempo real
- ✅ **Protección de rutas** con middleware

### Interfaz de Usuario
- ✅ **Diseño responsivo** (Tailwind CSS)
- ✅ **Modo claro** optimizado para legibilidad
- ✅ **Notificaciones en tiempo real** (toast)
- ✅ **Formulario intuitivo** con validación visual
- ✅ **Tabla interactiva** con Rappasoft Laravel Livewire Tables

### Testing
- ✅ **16 tests** automatizados con 46 assertions
- ✅ Cobertura de **renderizado**, **permisos**, **validación** y **relaciones**
- ✅ **100% de tests pasando**

## 🛠️ Stack Tecnológico

### Backend
- **Framework**: Laravel 12.55.1
- **ORM**: Eloquent
- **Componentes**: Livewire 3.7.11
- **Base de Datos**: MySQL 8.0
- **Patrón**: Repository Pattern

### Frontend
- **CSS Framework**: Tailwind CSS 3.x
- **Iconos**: Blade Heroicons 2.7.0
- **Tablas Interactivas**: Rappasoft Laravel Livewire Tables 3.7.3
- **Validación**: Real-time con Livewire

### DevOps & Testing
- **Testing**: PHPUnit + Pest
- **Build Tool**: Vite
- **Package Manager**: Composer + npm

## 📋 Requisitos

- PHP 8.3 o superior
- Laravel 12.x
- MySQL 8.0
- Node.js 18.x
- Composer

## 🚀 Instalación

### 1. Clonar el repositorio
```bash
git clone <repository-url>
cd HistorialJugadores
```

### 2. Instalar dependencias
```bash
composer install
npm install
```

### 3. Configurar ambiente
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar base de datos
```bash
# Actualizar .env con credenciales MySQL
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=historial_jugadores
DB_USERNAME=root
DB_PASSWORD=root
```

### 5. Ejecutar migraciones y seeders
```bash
php artisan migrate
php artisan db:seed --class=DemoDataSeeder
```

### 6. Compilar assets
```bash
npm run build
```

### 7. Iniciar servidor
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Acceder a: `http://127.0.0.1:8000`

## 👥 Usuarios de Prueba

### Administrador
```
Email:    admin@example.com
Password: password
Permisos: Crear y gestionar notas de jugadores
```

### Usuario Regular
```
Email:    user@example.com
Password: password
Permisos: Ninguno (solo lectura en futuras versiones)
```

## 📁 Estructura del Proyecto

### Migraciones
```
database/migrations/
├── 2026_03_25_000001_create_players_table.php
├── 2026_03_25_000002_create_player_notes_table.php
└── 2026_03_25_000003_create_permissions_table.php
```

### Modelos
```
app/Models/
├── Player.php               (con relación hasMany PlayerNote)
├── PlayerNote.php           (con relaciones belongsTo)
├── Permission.php           (sistema de permisos)
└── User.php                 (con método hasPermission)
```

### Repositorio
```
app/Repositories/
├── Contracts/
│   ├── PlayerRepositoryInterface.php
│   └── PlayerNoteRepositoryInterface.php
├── PlayerRepository.php
├── PlayerNoteRepository.php
└── RepositoryServiceProvider.php
```

### Componentes Livewire
```
app/Livewire/
├── PlayerNotesHistory.php   (formulario y lógica)
└── PlayerNotesTable.php     (tabla interactiva)
```

### Vistas
```
resources/views/
├── livewire/
│   ├── player-notes-history.blade.php
│   └── player-notes-table.blade.php
├── players/
│   ├── index.blade.php
│   └── notes.blade.php
└── layouts/app.blade.php
```

## 🧪 Testing

### Ejecutar todos los tests
```bash
php artisan test
```

### Ejecutar tests específicos
```bash
php artisan test --filter=PlayerNoteTest
```

### Con reporte de cobertura
```bash
php artisan test --coverage
```

**Estado Actual**: ✅ 16 tests pasando (46 assertions)

## 📊 Funcionalidades Detalladas

### Crear Nota
- Validación de contenido (requerido, 1-1000 caracteres)
- Control de permisos en tiempo real
- Contador de caracteres dinámico
- Auto-guardado con feedback visual
- Reset automático del formulario

### Visualizar Historial
- Tabla responsiva con datos reales
- Información del autor (nombre + email)
- Fecha de creación con formato humanizado
- Vista previa del contenido (máx 100 caracteres)

### Búsqueda
- Por nombre de autor
- Por email del autor
- Por contenido de la nota
- Búsqueda en tiempo real con debounce

### Filtrado
- Todos los periodos
- Hoy
- Últimos 7 días
- Este mes
- Ordenamiento ascendente/descendente

### Paginación
- Selector dinámico de registros (5, 10, 25, 50)
- Información de registros mostrados
- Navegación intuitiva
- Persistencia en URL

## 🔐 Sistema de Permisos

### Permisos Disponibles
- `create-player-notes` - Crear notas de jugadores

### Asignación de Permisos
```php
$user->permissions()->attach($permission);
$user->hasPermission('create-player-notes'); // true/false
```

## 🔄 Relaciones de Base de Datos

### Players ↔ PlayerNotes
```
Players (1) ──── (N) PlayerNotes
  id             player_id → FK
  name           author_id → FK (Users)
  email          content
  ...            created_at
```

### Users ↔ Permissions
```
Users (N) ──── (N) Permissions (Many-to-Many)
  id                  permission_id
  name                slug
  email               ...
  ...
```

## 📝 API Endpoints

### Rutas Disponibles
```
GET  /players                    - Listar jugadores
GET  /players/{id}/notes         - Historial de notas (con tabla)
POST /players/{id}/notes         - Crear nota (Livewire action)
```

## 🛡️ Seguridad

- ✅ CSRF Protection
- ✅ SQL Injection Prevention (Eloquent)
- ✅ XSS Protection (Blade escaping)
- ✅ Permission-based access control
- ✅ Request validation
- ✅ Hashed passwords


**Desarrollado por Yhordan Miller**

**Última actualización**: 25 de marzo de 2026
