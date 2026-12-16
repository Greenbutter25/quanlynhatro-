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

:: 1. Tim PHP + MySQL + Apache tren may (ho tro XAMPP, Laragon, WampServer, PHP doc lap)
set "PHP_EXE="
set "MYSQLD="
set "MYINI="
set "HTTPD="
set "HTTPD_CONF="
set "DOC_ROOT="

:: 1a. Neu may dang chay san Apache (httpd.exe), hoi thang Windows duong dan that cua httpd.exe do!
for /f "usebackq delims=" %%H in (`powershell -NoProfile -Command "$p = Get-Process httpd -ErrorAction SilentlyContinue | Select-Object -First 1; if ($p -and $p.Path) { $p.Path }"`) do (
    if exist "%%~H" set "HTTPD=%%~H"
)

:: Neu tim duoc httpd.exe dang chay -> suy ra thu muc Apache & doc thang DocumentRoot that trong httpd.conf
if defined HTTPD (
    for %%A in ("!HTTPD!\..\..") do set "ACTIVE_APACHE_DIR=%%~fA"
    if exist "!ACTIVE_APACHE_DIR!\conf\httpd.conf" (
        set "HTTPD_CONF=!ACTIVE_APACHE_DIR!\conf\httpd.conf"
    )
)

:: 1b. Quet cac bo cai pho bien (XAMPP, Laragon, WAMP) tren o C, D, E
for %%D in ("C:\xampp" "D:\xampp" "E:\xampp" "C:\Program Files\xampp") do (
    if not defined PHP_EXE if exist "%%~D\php\php.exe" (
        set "XAMPP_DIR=%%~D"
        set "PHP_EXE=%%~D\php\php.exe"
        if not defined MYSQLD if exist "%%~D\mysql\bin\mysqld.exe" (
            set "MYSQLD=%%~D\mysql\bin\mysqld.exe"
            set "MYINI=%%~D\mysql\bin\my.ini"
        )
        if not defined HTTPD if exist "%%~D\apache\bin\httpd.exe" (
            set "HTTPD=%%~D\apache\bin\httpd.exe"
            set "HTTPD_CONF=%%~D\apache\conf\httpd.conf"
        )
        if not defined DOC_ROOT if exist "%%~D\htdocs" set "DOC_ROOT=%%~D\htdocs"
    )
)

:: Quet them Laragon / WampServer neu may khong dung XAMPP
if not defined PHP_EXE (
    for /f "usebackq delims=" %%P in (`powershell -NoProfile -Command "$paths = @('C:\laragon\bin\php\*\php.exe','D:\laragon\bin\php\*\php.exe','C:\wamp64\bin\php\php*\php.exe','C:\wamp\bin\php\php*\php.exe'); foreach ($g in $paths) { $f = Get-Item $g -ErrorAction SilentlyContinue | Sort-Object FullName -Descending | Select-Object -First 1; if ($f) { $f.FullName; break } }"`) do (
        if exist "%%~P" set "PHP_EXE=%%~P"
    )
)
if not defined PHP_EXE (
    for /f "delims=" %%P in ('where php 2^>nul') do if not defined PHP_EXE set "PHP_EXE=%%P"
)

if not defined PHP_EXE (
    echo [LOI] Khong tim thay PHP tren may nay ^(XAMPP / Laragon / WAMP^)!
    pause
    exit /b 1
)
echo [1/4] Su dung PHP tai: !PHP_EXE!

:: Doc chinh xac DocumentRoot va Port tu httpd.conf cua Apache dang chay (neu co)
set "APACHE_PORT=80"
if defined HTTPD_CONF if exist "!HTTPD_CONF!" (
    for /f "usebackq delims=" %%R in (`powershell -NoProfile -Command "$c = Get-Content -LiteralPath '!HTTPD_CONF!' -ErrorAction SilentlyContinue; $m = $c | Select-String -Pattern '^\s*DocumentRoot\s+\"?([^\"#]+)\"?' | Select-Object -First 1; if ($m) { $m.Matches[0].Groups[1].Value.Trim().Replace('/','\') }"`) do (
        if exist "%%~R" set "DOC_ROOT=%%~R"
    )
    for /f "usebackq delims=" %%L in (`powershell -NoProfile -Command "$c = Get-Content -LiteralPath '!HTTPD_CONF!' -ErrorAction SilentlyContinue; $m = $c | Select-String -Pattern '^\s*Listen\s+(?:[0-9.]+:)?([0-9]+)' | Select-Object -First 1; if ($m) { $m.Matches[0].Groups[1].Value }"`) do (
        set "APACHE_PORT=%%~L"
    )
)
if not defined DOC_ROOT (
    for %%W in ("C:\laragon\www" "D:\laragon\www" "C:\wamp64\www" "C:\wamp\www" "C:\xampp\htdocs" "D:\xampp\htdocs") do (
        if not defined DOC_ROOT if exist "%%~W" set "DOC_ROOT=%%~W"
    )
)

:: 2. Dam bao MySQL dang chay
echo [2/4] Kiem tra dich vu MySQL...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>nul | find /I "mysqld.exe" >nul
if errorlevel 1 (
    if defined MYSQLD if exist "!MYSQLD!" (
        echo       - Dang khoi dong MySQL...
        start "" /MIN "!MYSQLD!" --defaults-file="!MYINI!"
        ping -n 4 127.0.0.1 >nul
    ) else (
        echo       - [Luu y] Chua thay mysqld.exe chay; neu dung Laragon/WAMP hay bam Start All!
    )
) else (
    echo       - MySQL dang hoat dong!
)

:: 3. Tu dong khoi tao CSDL & nap 40 phong mau
echo [3/4] Kiem tra va tu dong khoi tao CSDL quanlynhatro...
pushd "%SRC_DIR%"
"!PHP_EXE!" -r "require 'config/database.php'; $pdo = Database::getInstance()->getConnection(); $c = $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn(); echo '      - CSDL san sang (' . $c . ' phong tro).' . PHP_EOL;"
set "DB_CHECK_ERR=!errorlevel!"
popd
if not "!DB_CHECK_ERR!"=="0" (
    echo.
    echo [!] Chua ket noi duoc MySQL. Hay mo XAMPP / Laragon / WAMP bam Start MySQL
    echo     ^(hoac kiem tra DB_PASS trong config\constants.php neu may dat mat khau root^).
    pause
    exit /b 1
)

:: 4. Trien khai vao dung DocumentRoot cua Apache & Kiem tra that HTTP 200 truoc khi mo!
set "APP_NAME=quanlynhatro"
set "WEB_URL="

if defined DOC_ROOT (
    echo       - Thu muc Web Root phat hien: !DOC_ROOT!
    echo "!SRC_DIR!\" | find /I "!DOC_ROOT!\" >nul
    if not errorlevel 1 (
        :: Neu code da nam san ben trong DocumentRoot -> lay dung ten thu muc hien tai (ke ca quanlynhatro- hay quanlynhatro--main)
        for %%F in ("!SRC_DIR!") do set "APP_NAME=%%~nxF"
    ) else (
        :: Copy hoac Junction code vao dung DocumentRoot\quanlynhatro
        set "TARGET_DIR=!DOC_ROOT!\!APP_NAME!"
        if not exist "!TARGET_DIR!\index.php" (
            echo       - Dang trien khai ma nguon vao !TARGET_DIR!...
            mklink /J "!TARGET_DIR!" "!SRC_DIR!" >nul 2>nul
            if errorlevel 1 (
                xcopy "!SRC_DIR!" "!TARGET_DIR!\" /E /I /Y /Q >nul
            )
        )
    )

    :: Bat Apache neu chua chay
    tasklist /FI "IMAGENAME eq httpd.exe" 2>nul | find /I "httpd.exe" >nul
    if errorlevel 1 (
        if defined HTTPD if exist "!HTTPD!" (
            echo       - Dang khoi dong Apache...
            for %%A in ("!HTTPD!\..\..") do start "" /MIN "!HTTPD!" -d "%%~fA"
            ping -n 3 127.0.0.1 >nul
        )
    )

    if "!APACHE_PORT!"=="80" (
        set "CANDIDATE_URL=http://localhost/!APP_NAME!/"
    ) else (
        set "CANDIDATE_URL=http://localhost:!APACHE_PORT!/!APP_NAME!/"
    )

    :: KIEM TRA SONG (HTTP PREFLIGHT): Goi thu CANDIDATE_URL xem co tra ve trang web that khong (tranh 404 Not Found!)
    "!PHP_EXE!" -r "$ctx = stream_context_create(['http'=>['ignore_errors'=>true,'timeout'=>3]]); $b = @file_get_contents($argv[1] . 'index.php?page=home', false, $ctx); $h = $http_response_header[0] ?? ''; exit(($b !== false && strpos($h, ' 200 ') !== false) ? 0 : 1);" "!CANDIDATE_URL!"
    if not errorlevel 1 (
        set "WEB_URL=!CANDIDATE_URL!"
    ) else (
        echo       - [!] URL !CANDIDATE_URL! tren Apache khong phan hoi HTTP 200 ^(co the Apache dung VirtualHost khac^).
        echo       - Tu dong chuyen sang PHP Built-in Web Server doc lap de chay 100%% khong loi 404!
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
    :: Che do bat tu: Chay truc tiep PHP Built-in Server tren cong 8000 (hoac 8088 neu 8000 ban)
    set "STANDALONE_PORT=8000"
    netstat -ano | findstr /R /C:":8000 .*LISTENING" >nul 2>nul
    if not errorlevel 1 set "STANDALONE_PORT=8088"
    set "FALLBACK_URL=http://localhost:!STANDALONE_PORT!/"
    echo.
    echo ================================================================
    echo   CHAY TRUC TIEP QUA PHP WEB SERVER ^(KHONG PHU THUOC APACHE^)!
    echo   HE THONG DA SAN SANG TAI: !FALLBACK_URL!
    echo   - Tai khoan Chu tro ^(Admin^): admin   / admin123
    echo   - Tai khoan Khach thue:      tenant1 / 123456
    echo   ^(Giu cua so den nay mo trong khi su dung web; bam Ctrl+C de tat^)
    echo ================================================================
    start "" "!FALLBACK_URL!"
    "!PHP_EXE!" -S localhost:!STANDALONE_PORT! -t "%SRC_DIR%"
)
