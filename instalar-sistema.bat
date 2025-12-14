@echo off
chcp 65001 >nul
color 0E
echo.
echo ═══════════════════════════════════════════════════════════
echo    🚀 INSTALACIÓN RÁPIDA - HMS v2.5.0
echo ═══════════════════════════════════════════════════════════
echo.
echo Este script instalará todo lo necesario para el sistema
echo.
pause

echo.
echo [PASO 1/4] Creando base de datos hms_v2...
mysql -u root -P 3307 -h localhost -e "CREATE DATABASE IF NOT EXISTS hms_v2"
if %errorlevel% equ 0 (
    echo ✓ Base de datos creada
) else (
    echo ✗ Error al crear base de datos
    echo   Verifica que MySQL esté ejecutándose en XAMPP
    pause
    exit /b 1
)

echo.
echo [PASO 2/4] Importando esquema (esto puede tardar 1-2 minutos)...
mysql -u root -P 3307 -h localhost hms_v2 < "database\hms_v2.sql"
if %errorlevel% equ 0 (
    echo ✓ Esquema importado exitosamente
) else (
    echo ✗ Error al importar esquema
    pause
    exit /b 1
)

echo.
echo [PASO 3/4] Verificando tablas...
for /f %%i in ('mysql -u root -P 3307 -h localhost hms_v2 -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='hms_v2'" -s -N') do set TABLES_COUNT=%%i
echo ✓ Tablas creadas: %TABLES_COUNT%

echo.
echo [PASO 4/4] Verificando usuarios...
for /f %%i in ('mysql -u root -P 3307 -h localhost hms_v2 -e "SELECT COUNT(*) FROM users" -s -N') do set USERS_COUNT=%%i
echo ✓ Usuarios importados: %USERS_COUNT%

echo.
echo ═══════════════════════════════════════════════════════════
echo    ✅ INSTALACIÓN COMPLETADA
echo ═══════════════════════════════════════════════════════════
echo.
echo 📊 RESUMEN:
echo    - Base de datos: hms_v2
echo    - Puerto MySQL: 3307
echo    - Tablas: %TABLES_COUNT%
echo    - Usuarios: %USERS_COUNT%
echo.
echo 🔧 SIGUIENTE PASO:
echo    Instala los Stored Procedures abriendo en tu navegador:
echo    http://localhost/fina%%20seguridad%%20clinica/ClinicaDental/database/instalar-sp.php
echo.
echo 🚀 ACCESO AL SISTEMA:
echo    http://localhost/fina%%20seguridad%%20clinica/ClinicaDental/hms/login.php
echo.
echo 👤 CREDENCIALES DE PRUEBA:
echo    Admin:    admin@test.com / admin
echo    Doctor:   doctor@test.com / doctor
echo    Paciente: patient@test.com / patient
echo.
pause
