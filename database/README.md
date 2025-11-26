# 🗄️ Database - Hospital Management System

## 📁 Archivos Principales

### Base de Datos Completa
- **`hms_v2.sql`** (221 KB) - Base de datos completa del sistema
  - 26 tablas (autenticación, RBAC, seguridad, operacional)
  - 6 vistas SQL optimizadas
  - Datos iniciales de roles y permisos
  - Índices y claves foráneas
  - Configuración UTF-8 MB4

### Instalador de Stored Procedures
- **`instalar-sp.php`** - Instalador automático de stored procedures
  - Instala los 9 stored procedures del sistema
  - Interfaz web simple
  - Validación de instalación exitosa

### Stored Procedures
- **`stored-procedures/`** - Código fuente de todos los SPs
  - `EJECUTAR_TODOS_LOS_SP.sql` - Script maestro (ejecuta todos)
  - `01_assign_role_to_user.sql` - Asignar rol a usuario
  - `02_revoke_role_from_user.sql` - Revocar rol de usuario
  - `03_user_has_permission.sql` - Verificar permisos
  - `04_get_user_permissions.sql` - Obtener permisos de usuario
  - `05_cleanup_old_security_data.sql` - Limpieza de datos antiguos
  - `06_create_user_with_audit.sql` - Crear usuario con auditoría
  - `07_update_user_with_history.sql` - Actualizar usuario con historial
  - `08_search_users.sql` - Búsqueda avanzada de usuarios
  - `09_get_user_statistics.sql` - Estadísticas de usuarios

---

## 🚀 Instalación Rápida

### Paso 1: Crear e Importar Base de Datos

**Opción A: phpMyAdmin** (Más Fácil)
1. Abrir `http://localhost/phpmyadmin`
2. Crear base de datos `hms_v2`
3. Ir a pestaña "Importar"
4. Seleccionar archivo `hms_v2.sql`
5. Click en "Continuar"
6. Esperar 1-2 minutos

**Opción B: Línea de Comandos** (Más Rápido)
```bash
# Crear base de datos
mysql -u root -p -e "CREATE DATABASE hms_v2"

# Importar esquema completo
mysql -u root -p hms_v2 < hms_v2.sql
```

### Paso 2: Instalar Stored Procedures

**Opción A: Instalador Automático** (Recomendado)
```
http://localhost/hospital/database/instalar-sp.php
```
Debe mostrar: ✅ INSTALACIÓN EXITOSA

**Opción B: Manualmente desde phpMyAdmin**
1. Copiar contenido de `stored-procedures/EJECUTAR_TODOS_LOS_SP.sql`
2. Pegar en phpMyAdmin → pestaña SQL
3. Ejecutar

### Paso 3: Verificar Instalación

```sql
-- Verificar tablas creadas (debe mostrar 26)
SHOW TABLES;

-- Verificar stored procedures (debe mostrar 9)
SHOW PROCEDURE STATUS WHERE Db = 'hms_v2';

-- Verificar vistas creadas (debe mostrar 6)
SHOW FULL TABLES WHERE Table_type = 'VIEW';
```

---

## 📊 Estructura de la Base de Datos

### Tablas por Categoría

#### Autenticación (4 tablas)
- `users` - Usuarios del sistema
- `user_sessions` - Sesiones activas
- `login_attempts` - Intentos de login (bloqueos)
- `password_history` - Historial de contraseñas

#### RBAC - Control de Acceso (4 tablas)
- `roles` - Roles del sistema (7 roles)
- `permissions` - Permisos disponibles (58+ permisos)
- `role_permissions` - Relación roles-permisos
- `user_roles` - Asignación de roles a usuarios

#### Seguridad y Auditoría (5 tablas)
- `user_change_history` - Historial de cambios de usuarios
- `audit_role_changes` - Auditoría de cambios en roles
- `security_logs` - Logs de eventos de seguridad
- `user_logs` - Logs de login/logout
- `system_settings` - Configuración del sistema

#### Operacional (6 tablas principales)
- `doctors` - Información de doctores
- `doctorspecilization` - Especialidades médicas
- `appointment` - Citas médicas
- `patients` - Pacientes registrados
- `tblmedicalhistory` - Historiales médicos
- `tblcontactus` - Mensajes de contacto

#### Otras (7 tablas)
- `admin`, `userlog`, `tblpage`, `tblpatient`, `adminlog`, `doctor_profile`, `patient_info`

### Vistas SQL (6)
- `user_effective_permissions` - Permisos efectivos por usuario
- `user_roles_view` - Vista de roles asignados
- `access_matrix_view` - Matriz de accesos
- `role_hierarchy_view` - Jerarquía de roles
- `user_permissions_summary` - Resumen de permisos
- `security_overview` - Vista general de seguridad

### Stored Procedures (9)
Ver carpeta `stored-procedures/` para documentación detallada de cada SP.

---

## ⚠️ Consideraciones Importantes

### Tabla Faltante: `remember_me_tokens`

La tabla `remember_me_tokens` es utilizada por `SessionManager.php` para la funcionalidad "Recordarme" pero **NO está incluida** en `hms_v2.sql`.

Si deseas usar esta funcionalidad, crea la tabla manualmente:

```sql
CREATE TABLE `remember_me_tokens` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `selector` VARCHAR(64) NOT NULL UNIQUE,
    `token` VARCHAR(64) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `user_agent` VARCHAR(255),
    `ip_address` VARCHAR(45),
    `last_used` DATETIME,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_selector` (`selector`),
    INDEX `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Asignar Roles Iniciales

Después de importar la base de datos, asigna roles a usuarios:

```sql
-- Ver usuarios disponibles
SELECT id, email, full_name FROM users LIMIT 5;

-- Asignar rol Super Admin al usuario ID 1
CALL assign_role_to_user(1, 1, 1, NULL);
```

**Parámetros:**
- Parámetro 1: `user_id` (ID del usuario)
- Parámetro 2: `role_id` (1 = Super Admin, 2 = Admin, 3 = Doctor, 4 = Patient)
- Parámetro 3: `assigned_by` (ID del admin que asigna)
- Parámetro 4: `expires_at` (NULL = sin expiración)

---

## 📁 Carpeta `_archive`

Contiene archivos históricos y obsoletos que fueron movidos para mantener limpia la estructura:
- Scripts de migración antiguos
- Documentación temporal
- Versiones anteriores de instaladores
- Archivos de reparación y fixes históricos

**Nota:** Esta carpeta NO es necesaria para la instalación del sistema.

---

## 🔧 Problemas Comunes

### Error: "Table doesn't exist"
**Causa:** No importaste `hms_v2.sql`
**Solución:** Importar el archivo completo desde phpMyAdmin o línea de comandos

### Error: "Procedure does not exist"
**Causa:** No instalaste los stored procedures
**Solución:** Ejecutar `instalar-sp.php` o importar `EJECUTAR_TODOS_LOS_SP.sql`

### Error: "Access denied for user"
**Causa:** Credenciales incorrectas en `.env`
**Solución:** Verificar variables `DB_USER` y `DB_PASS` en archivo `.env`

---

## 📚 Documentación Adicional

Para instrucciones completas de instalación, consulta:
- **`../README.md`** - Documentación principal del proyecto
- **`../SETUP_DESARROLLO.md`** - Guía paso a paso para desarrolladores
- **`../ANALISIS_PROYECTO_SIS321.md`** - Análisis técnico completo

---

**Versión de BD:** 2.5.0
**Última actualización:** 2024-11-25
