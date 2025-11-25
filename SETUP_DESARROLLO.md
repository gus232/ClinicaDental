# 🚀 Guía de Configuración para Desarrolladores

## 📋 Requisitos Previos

Antes de empezar, asegúrate de tener instalado:

- ✅ **XAMPP** (o WAMP/LAMP) con:
  - PHP 7.4 o superior
  - MySQL 5.7 o MariaDB 10.4+
  - Apache
- ✅ **Git** (para clonar el repositorio)
- ✅ **Composer** (gestor de dependencias PHP) - [Descargar aquí](https://getcomposer.org/download/)
- ✅ **Editor de código** (VSCode, Sublime, PhpStorm, etc.)

---

## 🎯 Instalación Paso a Paso

### 1️⃣ Clonar el Repositorio

```bash
# Clonar el proyecto
git clone <url-del-repositorio>

# Entrar al directorio
cd ClinicaDental
```

---

### 2️⃣ Instalar Dependencias

```bash
# Instalar librerías PHP con Composer
composer install
```

**¿Qué hace esto?**
- Descarga todas las librerías PHP necesarias
- Crea la carpeta `vendor/`
- Instala `vlucas/phpdotenv` (para leer el archivo .env)
- Instala `google/apiclient` (para login con Google)

**Nota:** Si no tienes Composer instalado, descárgalo desde: https://getcomposer.org/download/

---

### 3️⃣ Configurar Variables de Entorno

**Este es el paso MÁS IMPORTANTE** ⚠️

#### A) Copiar el archivo de ejemplo

```bash
# En la raíz del proyecto:
cp .env.example .env
```

#### B) Editar el archivo .env con TUS credenciales

Abre el archivo `.env` con tu editor favorito y actualiza estos valores:

```env
# ===================================
# CONFIGURACIÓN DE BASE DE DATOS
# ===================================
DB_SERVER=localhost        # ← Usualmente 'localhost' o '127.0.0.1'
DB_USER=root               # ← Tu usuario de MySQL
DB_PASS=                   # ← Tu contraseña de MySQL (vacío si no tienes)
DB_NAME=hms_v2             # ← Nombre de tu base de datos

# ===================================
# GOOGLE reCAPTCHA v2
# ===================================
RECAPTCHA_SITE_KEY=tu_clave_de_sitio_aqui
RECAPTCHA_SECRET_KEY=tu_clave_secreta_aqui
```

**Ejemplos según tu configuración:**

| Situación | DB_USER | DB_PASS | DB_NAME |
|-----------|---------|---------|---------|
| **XAMPP por defecto** | `root` | `` (vacío) | `hms_v2` |
| **XAMPP con password** | `root` | `tu_password` | `hms_v2` |
| **Nombre BD diferente** | `root` | `` | `clinica_dental` |
| **Usuario personalizado** | `developer` | `dev123` | `hms_v2` |

---

### 4️⃣ Configurar Base de Datos

#### Opción A: Usar phpMyAdmin (Más Fácil) ✅

1. Abre phpMyAdmin en tu navegador: `http://localhost/phpmyadmin`
2. Crea una nueva base de datos llamada `hms_v2` (o el nombre que pusiste en .env)
3. Selecciona la base de datos
4. Ve a la pestaña **"Importar"**
5. Haz clic en **"Seleccionar archivo"**
6. Navega a: `ClinicaDental/database/hms_v2.sql`
7. Haz clic en **"Continuar"** o **"Importar"**
8. Espera a que termine (puede tardar 1-2 minutos)
9. ¡Listo! ✓

#### Opción B: Línea de Comandos (Más Rápido)

```bash
# 1. Crear la base de datos
mysql -u root -p
CREATE DATABASE hms_v2;
exit

# 2. Importar el esquema
mysql -u root -p hms_v2 < database/hms_v2.sql
```

---

### 5️⃣ Verificar la Instalación

#### A) Comprobar que el servidor está corriendo

1. Abre XAMPP Control Panel
2. Asegúrate que **Apache** y **MySQL** están en verde (Start)

#### B) Abrir el proyecto en el navegador

```
http://localhost/ClinicaDental/hms/
```

**¿Qué deberías ver?**
- ✅ La página de inicio del sistema
- ✅ Formulario de login
- ✅ Sin errores de conexión a BD

**¿Ves un error?** Ve a la sección **"Problemas Comunes"** más abajo 👇

---

### 6️⃣ Probar el Login

Usa una de estas cuentas de prueba:

| Tipo | Email | Contraseña |
|------|-------|------------|
| **Admin** | `admin@test.com` | (según tu BD) |
| **Doctor** | `doctor@test.com` | (según tu BD) |
| **Paciente** | `patient@test.com` | (según tu BD) |

---

## 🔧 Flujo de Trabajo con Git

### Antes de Empezar a Trabajar

```bash
# Siempre actualiza tu código primero
git pull origin main
```

### Después de Hacer Cambios

```bash
# 1. Ver qué cambió
git status

# 2. Agregar archivos específicos (NO uses 'git add .')
git add archivo1.php archivo2.php

# 3. Hacer commit con mensaje descriptivo
git commit -m "Descripción clara de lo que hiciste"

# 4. Subir cambios
git push origin main
```

### ⚠️ IMPORTANTE: ¿Qué NO Debes Hacer?

```bash
# ❌ NUNCA hagas esto:
git add .
git add -A

# ✅ MEJOR haz esto:
git add hms/admin/dashboard.php
git add hms/include/UserManagement.php
```

**¿Por qué?**
- `git add .` puede agregar archivos que NO deberías versionar
- Como tu archivo `.env` con TUS credenciales
- Mejor agregar archivos específicos que modificaste

---

## ⚠️ Problemas Comunes y Soluciones

### 🔴 Error: "Access denied for user 'root'@'localhost'"

**Causa:** Las credenciales de MySQL en tu `.env` son incorrectas.

**Solución:**
1. Abre tu archivo `.env`
2. Verifica que `DB_USER` y `DB_PASS` sean correctos
3. Prueba conectarte a MySQL con esas credenciales:
   ```bash
   mysql -u root -p
   # Si pide password, ponlo en DB_PASS en .env
   # Si NO pide password, deja DB_PASS vacío
   ```

---

### 🔴 Error: "Unknown database 'hms_v2'"

**Causa:** No creaste la base de datos.

**Solución:**
1. Ve al Paso 4 de esta guía
2. Crea la base de datos
3. Importa el archivo `database/hms_v2.sql`

---

### 🔴 Error: ".env file not found"

**Causa:** No copiaste el archivo `.env.example` a `.env`.

**Solución:**
```bash
# En la raíz del proyecto:
cp .env.example .env

# Luego edita el archivo .env con tus credenciales
```

---

### 🔴 Error: "Failed to open stream: vendor/autoload.php"

**Causa:** No instalaste las dependencias con Composer.

**Solución:**
```bash
# En la raíz del proyecto:
composer install
```

---

### 🔴 La aplicación no funciona después de hacer git pull

**Causa posible 1:** Tu compañero subió cambios al `.env` por error.

**Solución:**
```bash
# Verifica si .env está en Git:
git status

# Si aparece .env, restáuralo:
cp .env .env.backup
git checkout .env.example
cp .env.example .env
# Luego edita .env con TUS credenciales
```

**Causa posible 2:** Se agregaron nuevas variables al `.env.example`.

**Solución:**
```bash
# Compara tu .env con .env.example:
diff .env .env.example

# Si falta alguna variable, agrégala manualmente a tu .env
```

---

## 📚 Reglas de Oro del Equipo

### ✅ SÍ Hacer Commit de:

- ✅ Archivos PHP, HTML, CSS, JavaScript (TU CÓDIGO)
- ✅ Archivos `.example` (plantillas)
- ✅ Migraciones de base de datos (`.sql` en `database/migrations/`)
- ✅ Documentación (`.md`)
- ✅ `composer.lock` y `package-lock.json` (para tener mismas versiones)

### ❌ NUNCA Hacer Commit de:

- ❌ `.env` (tiene TUS credenciales personales)
- ❌ `vendor/` (se regenera con `composer install`)
- ❌ `node_modules/` (se regenera con `npm install`)
- ❌ `credentials.json` (credenciales de Google)
- ❌ `*.backup` (archivos de backup)
- ❌ `uploads/` (archivos subidos por usuarios)
- ❌ `*.log` (archivos de log)

**Nota:** El archivo `.gitignore` ya está configurado para ignorar estos archivos automáticamente.

---

## 🤝 Trabajando en Equipo

### Escenario 1: Nuevo Desarrollador se Une al Equipo

```bash
# 1. Clonar repositorio
git clone <url>

# 2. Instalar dependencias
cd ClinicaDental
composer install

# 3. Configurar .env
cp .env.example .env
# Editar .env con SUS credenciales

# 4. Importar base de datos
# (usar phpMyAdmin o línea de comandos)

# 5. Abrir navegador
# http://localhost/ClinicaDental/hms/
```

**Tiempo estimado:** 10-15 minutos ⏱️

---

### Escenario 2: Compañero Actualizó Dependencias

```bash
# Tu compañero hizo:
composer require nueva-libreria

# Tú haces:
git pull origin main
composer install  # ← Esto instala las nuevas dependencias
```

---

### Escenario 3: Cambios en Variables de Entorno

Tu compañero agregó una nueva variable al `.env.example`:

```bash
# 1. Actualiza tu código
git pull origin main

# 2. Compara archivos
diff .env .env.example

# 3. Si ves variables nuevas, agrégalas a tu .env
nano .env  # o usa tu editor favorito
```

---

## 🎓 Conceptos que Debes Entender

### ¿Qué es .env?

Es un archivo que contiene **variables de configuración** específicas para TU computadora.

```
Tu archivo .env (NO en Git):
DB_USER=root
DB_PASS=mipassword123

Archivo de tu compañero (NO en Git):
DB_USER=developer
DB_PASS=otrapassword456
```

**Ventaja:** Cada persona tiene su configuración sin afectar a los demás.

---

### ¿Qué es Composer?

Es un **gestor de dependencias** para PHP (como npm para JavaScript).

```bash
# npm (JavaScript):
npm install express

# Composer (PHP):
composer require vlucas/phpdotenv
```

**¿Qué hace `composer install`?**
- Lee el archivo `composer.json`
- Descarga las librerías necesarias
- Las guarda en `vendor/`

---

### ¿Qué es vendor/?

Es la carpeta donde Composer guarda las **librerías de terceros**.

**Importante:**
- ✅ Está en `.gitignore` (NO se versiona)
- ✅ Se regenera con `composer install`
- ✅ Cada desarrollador tiene su propia carpeta `vendor/`

---

## 📞 ¿Necesitas Ayuda?

Si tienes problemas:

1. **Revisa esta guía** - La mayoría de problemas están aquí
2. **Revisa el archivo `.env`** - 90% de errores están aquí
3. **Consulta a tu equipo** - Alguien ya puede haber tenido el mismo problema
4. **Revisa los logs de error**:
   - XAMPP: `xampp/apache/logs/error.log`
   - PHP: Busca `php_errors.log`

---

## 🎉 ¡Listo!

Si llegaste hasta aquí y todo funciona, ¡felicidades! 🎊

Ahora puedes empezar a trabajar en el proyecto junto con tu equipo.

**Próximos pasos:**
- Familiarízate con la estructura del proyecto
- Revisa la documentación en `README.md`
- Explora el código en `hms/`
- ¡Empieza a desarrollar!

---

## 📖 Documentación Adicional

- **README.md** - Documentación principal del proyecto
- **ANALISIS_PROYECTO_SIS321.md** - Análisis técnico completo
- **database/README.md** - Documentación de base de datos

---

**Última actualización:** 2024-11-25
**Versión:** 2.5.0
