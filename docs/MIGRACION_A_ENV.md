# 📝 Documentación de Migración a Variables de Entorno

## 🎯 Resumen de Cambios

**Fecha:** 2024-11-25
**Versión:** 2.5.0
**Tipo de cambio:** Refactoring de configuración (de archivos hardcoded a variables de entorno)

---

## ✅ ¿Qué se Hizo?

### 1. **Instalación de vlucas/phpdotenv**
- ✅ Instalada librería profesional para leer archivos .env
- ✅ Agregada al `composer.json` en la raíz del proyecto
- ✅ Generado `composer.lock` con versiones exactas

### 2. **Centralización de Configuración**
- ✅ Eliminados 3 archivos `config.php` duplicados
- ✅ Ahora existe UN SOLO archivo: `hms/include/config.php`
- ✅ Los otros 2 (`admin/include/config.php` y `doctor/include/config.php`) solo redirigen al principal

**Antes:**
```
hms/include/config.php        ← Credenciales hardcoded
hms/admin/include/config.php  ← DUPLICADO (mismas credenciales)
hms/doctor/include/config.php ← DUPLICADO (mismas credenciales)
```

**Después:**
```
hms/include/config.php         ← Lee de .env
hms/admin/include/config.php   ← require_once '../../include/config.php'
hms/doctor/include/config.php  ← require_once '../../include/config.php'
```

### 3. **Migración a Variables de Entorno**

#### Archivos Migrados:
- ✅ `config.php` → Lee de .env
- ✅ `recaptcha-config.php` → Lee de .env
- ✅ `credentials.json` → Ahora usa .env (OAuth de Google)

#### Archivos Creados:
- ✅ `.env` - Archivo con credenciales reales (NO en Git)
- ✅ `.env.example` - Plantilla con valores de ejemplo (SÍ en Git)
- ✅ `env-loader.php` - Helper para cargar y usar variables de entorno
- ✅ `credentials.json.example` - Plantilla para OAuth de Google

### 4. **Actualización del .gitignore**
- ✅ Agregadas reglas para NO versionar archivos sensibles
- ✅ Protección de: .env, credentials.json, *.backup, vendor/, uploads/
- ✅ Permitidos: .env.example, *.example, esquemas SQL, migraciones

### 5. **Documentación para el Equipo**
- ✅ Creado `SETUP_DESARROLLO.md` con guía completa paso a paso
- ✅ Incluye: instalación, configuración, problemas comunes, flujo de trabajo

---

## 📊 Comparación Antes vs Después

| Aspecto | Antes | Después |
|---------|-------|---------|
| **Archivos config.php** | 3 duplicados | 1 centralizado |
| **Credenciales** | Hardcoded en PHP | En .env (no versionado) |
| **Seguridad** | ⚠️ Credenciales en Git | ✅ Credenciales protegidas |
| **Colaboración** | ❌ Conflictos constantes | ✅ Sin conflictos |
| **Mantenimiento** | ❌ Cambiar 3 archivos | ✅ Cambiar solo .env |
| **Profesionalismo** | ⭐⭐ Básico | ⭐⭐⭐⭐⭐ Profesional |

---

## 🎓 ¿Qué Aprendiste?

### 1. Variables de Entorno (.env)
**Concepto:** Archivo donde cada desarrollador guarda SUS configuraciones locales.

```env
# .env (NO se versiona en Git)
DB_USER=root
DB_PASS=mi_password_personal
```

**Ventaja:** Cada persona tiene diferentes credenciales sin conflictos.

### 2. Composer
**Concepto:** Gestor de dependencias para PHP (como npm para JavaScript).

```bash
composer install  # Instala librerías del proyecto
```

### 3. vlucas/phpdotenv
**Concepto:** Librería que lee archivos .env y los convierte en variables de PHP.

```php
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$dbUser = $_ENV['DB_USER'];  // Lee de .env
```

### 4. Funciones Helper
**Concepto:** Funciones auxiliares para facilitar el uso de variables.

```php
env('DB_USER', 'default');  // Obtener variable con valor por defecto
isDebugMode();              // Verificar si estamos en modo debug
isProduction();             // Verificar si estamos en producción
```

---

## 🚀 Flujo de Trabajo para el Equipo

### Desarrollador Nuevo
```bash
# 1. Clonar proyecto
git clone <url>

# 2. Instalar dependencias
cd ClinicaDental
composer install

# 3. Configurar .env
cp .env.example .env
nano .env  # Editar con TUS credenciales

# 4. Importar BD
# (usar phpMyAdmin o comando mysql)

# 5. ¡Listo!
```

### Desarrollador Existente (Después de este Cambio)
```bash
# 1. Actualizar código
git pull origin main

# 2. Instalar nuevas dependencias
composer install

# 3. Verificar .env
# Si hay nuevas variables en .env.example, agregarlas a tu .env

# 4. ¡Listo!
```

### Hacer Cambios
```bash
# 1. Hacer tus cambios en el código

# 2. Agregar archivos específicos
git add hms/admin/dashboard.php

# 3. Commit
git commit -m "Descripción del cambio"

# 4. Push
git push origin main
```

**⚠️ NUNCA:**
```bash
git add .          # ❌ Puede agregar .env por error
git add -A         # ❌ Puede agregar archivos sensibles
```

---

## 🔒 Archivos Protegidos (NO en Git)

Estos archivos están en `.gitignore` y NO se versionan:

| Archivo/Carpeta | ¿Por qué NO versionar? |
|----------------|----------------------|
| `.env` | Contiene TUS credenciales personales |
| `vendor/` | Se regenera con `composer install` |
| `node_modules/` | Se regenera con `npm install` |
| `credentials.json` | Credenciales OAuth de Google |
| `*.backup` | Archivos temporales de backup |
| `uploads/` | Datos de usuarios (producción) |
| `*.log` | Logs temporales |
| `sessions/` | Sesiones PHP activas |

---

## 📁 Archivos Importantes Creados

### Archivos de Configuración:
```
.env                           ← Tus credenciales (NO en Git)
.env.example                   ← Plantilla (SÍ en Git)
hms/include/env-loader.php     ← Helper para leer .env
composer.json                  ← Dependencias del proyecto
composer.lock                  ← Versiones exactas (SÍ en Git)
```

### Archivos de Documentación:
```
SETUP_DESARROLLO.md            ← Guía para nuevos desarrolladores
MIGRACION_A_ENV.md             ← Este archivo (documentación de cambios)
```

### Archivos Actualizados:
```
.gitignore                     ← Reglas actualizadas
hms/include/config.php         ← Ahora lee de .env
hms/include/recaptcha-config.php ← Ahora lee de .env
hms/admin/include/config.php   ← Redirige al principal
hms/doctor/include/config.php  ← Redirige al principal
```

---

## 🧪 Verificación

Para verificar que todo funciona:

```bash
# Test 1: Verificar que las variables se cargan
php -r "
require_once 'hms/include/env-loader.php';
echo 'DB_NAME: ' . env('DB_NAME') . '\n';
echo '✅ Variables de entorno funcionando\n';
"

# Test 2: Verificar que config.php funciona
php -r "
require_once 'hms/include/config.php';
echo '✅ Configuración cargada\n';
"

# Test 3: Abrir en navegador
# http://localhost/ClinicaDental/hms/
```

---

## ⚠️ Problemas Conocidos y Soluciones

### Problema 1: "Access denied for user 'root'@'localhost'"
**Solución:** Edita tu archivo `.env` con las credenciales correctas de MySQL.

### Problema 2: ".env file not found"
**Solución:** `cp .env.example .env` y edita con tus credenciales.

### Problema 3: "vendor/autoload.php not found"
**Solución:** `composer install` para instalar dependencias.

### Problema 4: "La app no funciona después de git pull"
**Solución:** Verifica que tu `.env` tenga todas las variables de `.env.example`.

---

## 📚 Archivos Backup (Por si Acaso)

Se crearon backups de los archivos originales:

```
hms/include/config.php.backup
hms/admin/include/config.php.backup
hms/doctor/include/config.php.backup
hms/include/recaptcha-config.php.backup
```

**Nota:** Estos archivos están en `.gitignore` y pueden eliminarse después de verificar que todo funciona.

---

## 🎯 Próximos Pasos (Opcional - Futuro)

Mejoras que se pueden hacer más adelante:

- [ ] Agregar más variables de entorno (SMTP para emails, etc.)
- [ ] Implementar entornos múltiples (.env.development, .env.production)
- [ ] Agregar validación de variables requeridas al inicio
- [ ] Implementar caché de configuración en producción
- [ ] Migrar más configuraciones hardcoded a .env

---

## 👥 Equipo de Desarrollo

**Importante:** Todos los miembros del equipo deben:
1. ✅ Leer `SETUP_DESARROLLO.md`
2. ✅ Actualizar su código con `git pull`
3. ✅ Ejecutar `composer install`
4. ✅ Crear su archivo `.env` desde `.env.example`
5. ✅ Verificar que la aplicación funciona

---

## 📞 Soporte

Si tienes dudas o problemas:
1. Revisa `SETUP_DESARROLLO.md`
2. Compara tu `.env` con `.env.example`
3. Verifica los logs de error de Apache/PHP
4. Consulta con el equipo

---

**Última actualización:** 2024-11-25
**Autor:** Sistema automatizado de migración
**Versión del proyecto:** 2.5.0
