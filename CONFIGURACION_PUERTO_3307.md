# ✅ CONFIGURACIÓN COMPLETADA - Puerto 3307

## 📋 Resumen de Cambios

Se ha configurado todo el proyecto para usar:
- **Puerto MySQL:** `3307` (en lugar de 3306)
- **Base de datos:** `hms_v2`
- **Servidor:** `localhost:3307`

---

## 📁 Archivos Actualizados

### 1. **`.env`** ✅ CREADO
```env
DB_SERVER=localhost:3307
DB_USER=root
DB_PASS=
DB_NAME=hms_v2
```

### 2. **`.env.example`** ✅ ACTUALIZADO
```env
DB_SERVER=localhost:3307
```

### 3. **`hms/admin/include/dbcontroller.php`** ✅ ACTUALIZADO
```php
$DB_host = "localhost:3307";
$DB_name = "hms_v2";
```

### 4. **`database/instalar-sp.php`** ✅ ACTUALIZADO
```php
$host = 'localhost:3307';
$database = 'hms_v2';
```

---

## ✅ Archivos que YA Usan Variables de Entorno

Estos archivos **NO necesitan cambios** porque leen desde `.env`:

1. ✅ `hms/include/config.php` - Lee `DB_SERVER` desde `.env`
2. ✅ `hms/admin/include/config.php` - Incluye el config principal
3. ✅ `hms/doctor/include/config.php` - Incluye el config principal
4. ✅ Todos los scripts en `hms/*.php` - Usan `include/config.php`
5. ✅ Todos los scripts en `tests/*.php` - Usan `include/config.php`
6. ✅ Todos los scripts de migración - Usan `include/config.php`

---

## 🔍 Verificación de la Configuración

### Opción 1: Script de Verificación (Recomendado)
Abre en tu navegador:
```
http://localhost/fina%20seguridad%20clinica/ClinicaDental/hms/verificar-conexion.php
```

Este script verifica:
- ✓ Existencia del archivo `.env`
- ✓ Carga de configuración
- ✓ Conexión a MySQL en puerto 3307
- ✓ Existencia de la base de datos `hms_v2`
- ✓ Tablas presentes
- ✓ Usuarios de prueba
- ✓ Stored Procedures

### Opción 2: Línea de Comandos
```bash
# Verificar que MySQL está en puerto 3307
netstat -ano | Select-String "3307"

# Conectar manualmente
mysql -u root -P 3307 -h localhost

# Verificar base de datos
USE hms_v2;
SHOW TABLES;
SELECT COUNT(*) FROM users;
```

---

## 🚀 Siguiente Paso: Importar Base de Datos

Si aún no has importado la base de datos, hazlo ahora:

### Opción A: phpMyAdmin
1. Abre: `http://localhost/phpmyadmin`
2. Crear base de datos: `hms_v2`
3. Importar: `ClinicaDental/database/hms_v2.sql`

### Opción B: Línea de Comandos
```bash
# Crear base de datos
mysql -u root -P 3307 -h localhost -e "CREATE DATABASE IF NOT EXISTS hms_v2"

# Importar esquema
mysql -u root -P 3307 -h localhost hms_v2 < "c:\xampp\htdocs\fina seguridad clinica\ClinicaDental\database\hms_v2.sql"

# Instalar stored procedures
# Abre en navegador: http://localhost/fina%20seguridad%20clinica/ClinicaDental/database/instalar-sp.php
```

---

## 🔗 URLs de Acceso

### Sistema Principal
```
http://localhost/fina%20seguridad%20clinica/ClinicaDental/hms/login.php
```

### Verificación de Conexión
```
http://localhost/fina%20seguridad%20clinica/ClinicaDental/hms/verificar-conexion.php
```

### Instalador de Stored Procedures
```
http://localhost/fina%20seguridad%20clinica/ClinicaDental/database/instalar-sp.php
```

---

## 👥 Credenciales de Prueba

| Tipo | Email | Contraseña | Rol |
|------|-------|------------|-----|
| **Admin** | `admin@test.com` | `admin` | Super Admin |
| **Doctor** | `doctor@test.com` | `doctor` | Doctor |
| **Paciente** | `patient@test.com` | `patient` | Paciente |

*Nota: Después de importar `hms_v2.sql` habrá 16 usuarios disponibles*

---

## ⚙️ Configuración de XAMPP

### Verificar puerto MySQL en XAMPP

1. Abrir: `C:\xampp\mysql\bin\my.ini`
2. Buscar línea: `port=3307`
3. Si dice `3306`, cambiar a `3307` y reiniciar MySQL

### Reiniciar MySQL
```bash
# Detener
net stop mysql

# Iniciar
net start mysql

# O desde el panel de control de XAMPP
# Click en "Stop" y luego "Start" en MySQL
```

---

## 🐛 Solución de Problemas

### Error: "Can't connect to MySQL server"
```
Solución:
1. Verifica que XAMPP MySQL esté ejecutándose
2. Verifica el puerto en XAMPP Control Panel
3. Verifica que .env tenga: DB_SERVER=localhost:3307
```

### Error: "Unknown database 'hms_v2'"
```
Solución:
1. Crear la base de datos: CREATE DATABASE hms_v2;
2. Importar el archivo: database/hms_v2.sql
```

### Error: "Access denied for user 'root'"
```
Solución:
1. Verifica la contraseña en .env (por defecto vacía en XAMPP)
2. Si tienes contraseña, actualiza DB_PASS en .env
```

### Error: "Table 'hms_v2.users' doesn't exist"
```
Solución:
1. Importar: database/hms_v2.sql
2. Verificar con: SHOW TABLES;
```

---

## 📊 Estado del Sistema

### ✅ Configuración Completada
- [x] Puerto MySQL configurado a 3307
- [x] Base de datos configurada a hms_v2
- [x] Archivo `.env` creado
- [x] Archivo `.env.example` actualizado
- [x] Archivos de configuración actualizados
- [x] Script de verificación creado

### ⏳ Pendiente (si aplica)
- [ ] Importar base de datos `hms_v2.sql`
- [ ] Instalar Stored Procedures
- [ ] Verificar conexión con script de prueba

---

## 📚 Documentación Relacionada

- `README.md` - Documentación completa del proyecto
- `SETUP_DESARROLLO.md` - Guía de instalación detallada
- `docs/MIGRACION_A_ENV.md` - Explicación del sistema de variables de entorno
- `database/README.md` - Documentación de la base de datos

---

## 💡 Notas Importantes

1. **`.env` NO se sube a Git** - Está en `.gitignore` para proteger credenciales
2. **Usa `.env.example` como plantilla** - Para compartir configuración sin exponer datos sensibles
3. **El puerto se especifica en `DB_SERVER`** - Formato: `localhost:3307`
4. **mysqli_connect acepta el puerto en el servidor** - No necesita parámetro adicional
5. **Todos los archivos PHP usan `include/config.php`** - Configuración centralizada

---

## ✅ Verificación Final

Ejecuta este checklist:

```bash
# 1. ¿XAMPP MySQL está corriendo en puerto 3307?
netstat -ano | Select-String "3307"
# Debe mostrar: LISTENING en puerto 3307

# 2. ¿Existe el archivo .env?
Test-Path "c:\xampp\htdocs\fina seguridad clinica\ClinicaDental\.env"
# Debe devolver: True

# 3. ¿Puede conectar a MySQL?
mysql -u root -P 3307 -h localhost -e "SELECT 1"
# Debe devolver: 1

# 4. ¿Existe la base de datos?
mysql -u root -P 3307 -h localhost -e "SHOW DATABASES LIKE 'hms_v2'"
# Debe mostrar: hms_v2
```

Si todos los pasos anteriores funcionan: **¡TODO ESTÁ CONFIGURADO CORRECTAMENTE!** ✅

---

**Fecha de configuración:** 13 de diciembre de 2025  
**Configurado por:** GitHub Copilot  
**Versión del proyecto:** HMS v2.5.0
