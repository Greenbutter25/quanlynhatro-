@echo off
chcp 65001 >nul
setlocal EnableDelayedExpansion
title Khoi dong He Thong Quan Ly Nha Tro - B23DCAT013

echo ================================================================
echo   KHOI DONG NHANH: HE THONG QUAN LY NHA TRO (LTW - B23DCAT013)
echo ================================================================
echo.

set "SRC_DIR=%~dp0"
if "%SRC_DIR:~-1%"=="\" set "SRC_DIR=%SRC_DIR:~0,-1%"

:: 1. Tu dong tim thu muc cai dat XAMPP tren may (o C, D, E...)
set "XAMPP_DIR="
for %%D in ("C:\xampp" "D:\xampp" "E:\xampp" "C:\Program Files\xampp") do (
    if not defined XAMPP_DIR (
        if exist "%%~D\php\php.exe" (
            set "XAMPP_DIR=%%~D"
        )
    )
)

if defined XAMPP_DIR (
    echo [1/4] Tim thay XAMPP tai: !XAMPP_DIR!
    set "PHP_EXE=!XAMPP_DIR!\php\php.exe"
    set "HTDOCS=!XAMPP_DIR!\htdocs"
    set "MYSQLD=!XAMPP_DIR!\mysql\bin\mysqld.exe"
    set "MYINI=!XAMPP_DIR!\mysql\bin\my.ini"
    set "HTTPD=!XAMPP_DIR!\apache\bin\httpd.exe"
    set "HTTPD_CONF=!XAMPP_DIR!\apache\conf\httpd.conf"
) else (
    echo [!] Khong tim thay XAMPP tai duong dan mac dinh, thu tim PHP tren he thong...
    where php >nul 2>nul
    if errorlevel 1 (
        echo [LOI] May nay chua cai XAMPP hoac PHP! Vui long kiem tra lai.
        pause
        exit /b 1
    )
    for /f "delims=" %%P in ('where php') do if not defined PHP_EXE set "PHP_EXE=%%P"
)

:: 2. Tu dong bat MySQL neu chua chay
echo [2/4] Kiem tra dich vu MySQL...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>nul | find /I "mysqld.exe" >nul
if errorlevel 1 (
    if defined MYSQLD if exist "!MYSQLD!" (
        echo       - Dang khoi dong MySQL...
        start "" /MIN "!MYSQLD!" --defaults-file="!MYINI!"
        ping -n 4 127.0.0.1 >nul
    ) else (
        echo       - [Luu y] Chua thay mysqld.exe chay, hay dam bao MySQL da duoc Start!
    )
) else (
    echo       - MySQL dang hoat dong!
)

:: 3. Khoi tao CSDL & nap du lieu mau (40 phong, khach thue, hoa don) qua config/database.php
echo [3/4] Kiem tra va tu dong khoi tao CSDL quanlynhatro...
pushd "%SRC_DIR%"
"!PHP_EXE!" -r "require 'config/database.php'; $pdo = Database::getInstance()->getConnection(); $c = $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn(); echo '      - CSDL san sang (' . $c . ' phong tro).' . PHP_EOL;"
set "DB_CHECK_ERR=!errorlevel!"
popd
if not "!DB_CHECK_ERR!"=="0" (
    echo.
    echo [!] Chua ket noi duoc MySQL. Hay mo XAMPP Control Panel bam Start MySQL
    echo     ^(hoac kiem tra DB_PASS trong config\constants.php neu may truong dat mat khau root^).
    pause
    exit /b 1
)

:: 4. Trien khai vao Apache (XAMPP) hoac fallback sang PHP Built-in Server
set "APP_NAME=quanlynhatro"
set "WEB_URL="

if defined HTDOCS (
    :: Kiem tra xem code da nam san trong htdocs chua
    echo "!SRC_DIR!" | find /I "!HTDOCS!\" >nul
    if not errorlevel 1 (
        for %%F in ("!SRC_DIR!") do set "APP_NAME=%%~nxF"
    ) else (
        :: Neu tai/giai nen o Desktop hoac Downloads -> tao Junction hoac Copy vao htdocs\quanlynhatro
        set "TARGET_DIR=!HTDOCS!\!APP_NAME!"
        if not exist "!TARGET_DIR!\index.php" (
            echo       - Dang lien ket ma nguon vao !TARGET_DIR!...
            mklink /J "!TARGET_DIR!" "!SRC_DIR!" >nul 2>nul
            if errorlevel 1 (
                xcopy "!SRC_DIR!" "!TARGET_DIR!\" /E /I /Y /Q >nul
            )
        )
    )

    :: Bat Apache neu chua chay
    tasklist /FI "IMAGENAME eq httpd.exe" 2>nul | find /I "httpd.exe" >nul
    if errorlevel 1 (
        if exist "!HTTPD!" (
            echo       - Dang khoi dong Apache...
            start "" /MIN "!HTTPD!" -d "!XAMPP_DIR!\apache"
            ping -n 3 127.0.0.1 >nul
        )
    )

    :: Lay cong Listen cua Apache (mac dinh 80, phong truong hop may truong doi sang 8080/8081)
    set "APACHE_PORT=80"
    if exist "!HTTPD_CONF!" (
        for /f "tokens=2" %%A in ('findstr /R /C:"^Listen [0-9]" "!HTTPD_CONF!"') do (
            for /f "tokens=1,2 delims=:" %%X in ("%%A") do (
                if "%%Y"=="" (set "APACHE_PORT=%%X") else (set "APACHE_PORT=%%Y")
            )
        )
    )

    tasklist /FI "IMAGENAME eq httpd.exe" 2>nul | find /I "httpd.exe" >nul
    if not errorlevel 1 (
        if "!APACHE_PORT!"=="80" (
            set "WEB_URL=http://localhost/!APP_NAME!/"
        ) else (
            set "WEB_URL=http://localhost:!APACHE_PORT!/!APP_NAME!/"
        )
    )
)

echo [4/4] Mo trinh duyet web...
if defined WEB_URL (
    echo.
    echo ================================================================
    echo   HE THONG DA SAN SANG TAI: !WEB_URL!
    echo   - Tai khoan Chu tro ^(Admin^): admin   / admin123
    echo   - Tai khoan Khach thue:      tenant1 / 123456
    echo ================================================================
    start "" "!WEB_URL!"
    ping -n 4 127.0.0.1 >nul
    exit /b 0
) else (
    :: Du phong tuyet doi: Neu Apache may truong bi trung cong IIS/Skype khong bat duoc,
    :: chay luon PHP Built-in Web Server tai http://localhost:8000
    set "FALLBACK_URL=http://localhost:8000/"
    echo.
    echo ================================================================
    echo   Apache khong bat duoc -> Chay che do PHP Server doc lap!
    echo   HE THONG DA SAN SANG TAI: !FALLBACK_URL!
    echo   - Tai khoan Chu tro ^(Admin^): admin   / admin123
    echo   - Tai khoan Khach thue:      tenant1 / 123456
    echo   ^(Giu cua so nay mo trong khi su dung web; bam Ctrl+C de tat^)
    echo ================================================================
    start "" "!FALLBACK_URL!"
    "!PHP_EXE!" -S localhost:8000 -t "%SRC_DIR%"
)
