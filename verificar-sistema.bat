@echo off
chcp 65001 >nul
color 0A
echo.
echo ═══════════════════════════════════════════════════════════
echo    🔍 VERIFICACIÓN RÁPIDA - HMS Puerto 3307
echo ═══════════════════════════════════════════════════════════
echo.

echo [1/5] Verificando archivo .env...
if exist ".env" (
    echo ✓ Archivo .env encontrado
) else (
    echo ✗ ERROR: Archivo .env no encontrado
    echo   Copia .env.example a .env
    pause
    exit /b 1
)

echo.
echo [2/5] Verificando puerto 3307...
netstat -ano | findstr "3307" >nul
if %errorlevel% equ 0 (
    echo ✓ Puerto 3307 está activo
) else (
    echo ✗ ERROR: Puerto 3307 no está activo
    echo   Verifica que MySQL en XAMPP esté ejecutándose
    pause
    exit /b 1
)

echo.
echo [3/5] Verificando configuración .env...
findstr /C:"DB_SERVER=localhost:3307" .env >nul
if %errorlevel% equ 0 (
    echo ✓ Puerto 3307 configurado en .env
) else (
    echo ⚠ ADVERTENCIA: Revisa DB_SERVER en .env
)

findstr /C:"DB_NAME=hms_v2" .env >nul
if %errorlevel% equ 0 (
    echo ✓ Base de datos hms_v2 configurada en .env
) else (
    echo ⚠ ADVERTENCIA: Revisa DB_NAME en .env
)

echo.
echo [4/5] Verificando base de datos...
mysql -u root -P 3307 -h localhost -e "USE hms_v2; SELECT 1;" 2>nul
if %errorlevel% equ 0 (
    echo ✓ Base de datos hms_v2 accesible
    
    echo.
    echo [5/5] Verificando tablas...
    mysql -u root -P 3307 -h localhost -e "USE hms_v2; SELECT COUNT(*) as total FROM users;" 2>nul
    if %errorlevel% equ 0 (
        echo ✓ Tabla users accesible
        echo.
        echo ═══════════════════════════════════════════════════════════
        echo    ✅ TODO CONFIGURADO CORRECTAMENTE
        echo ═══════════════════════════════════════════════════════════
        echo.
        echo 🚀 Abre en tu navegador:
        echo    http://localhost/fina%%20seguridad%%20clinica/ClinicaDental/hms/verificar-conexion.php
        echo.
        echo 📋 O accede directamente al sistema:
        echo    http://localhost/fina%%20seguridad%%20clinica/ClinicaDental/hms/login.php
        echo.
    ) else (
        echo ⚠ Base de datos existe pero no tiene tablas
        echo   Importa: database\hms_v2.sql
    )
) else (
    echo ✗ Base de datos hms_v2 no existe o no es accesible
    echo.
    echo 📝 SOLUCIÓN:
    echo    1. Crea la base de datos:
    echo       mysql -u root -P 3307 -h localhost -e "CREATE DATABASE hms_v2"
    echo.
    echo    2. Importa el esquema:
    echo       mysql -u root -P 3307 -h localhost hms_v2 ^< database\hms_v2.sql
    echo.
)

echo.
pause
