@echo off
color 0A
title Sistem Notaris - Server Launcher
cls

echo.
echo  ============================================================
echo   ███████╗██╗███████╗████████╗███████╗███╗   ███╗
echo   ██╔════╝██║██╔════╝╚══██╔══╝██╔════╝████╗ ████║
echo   ███████╗██║███████╗   ██║   █████╗  ██╔████╔██║
echo   ╚════██║██║╚════██║   ██║   ██╔══╝  ██║╚██╔╝██║
echo   ███████║██║███████║   ██║   ███████╗██║ ╚═╝ ██║
echo   ╚══════╝╚═╝╚══════╝   ╚═╝   ╚══════╝╚═╝     ╚═╝
echo  ============================================================
echo        APLIKASI MANAJEMEN NOTARIS  -  Server Launcher
echo  ============================================================
echo.

echo  [1/3] Memeriksa koneksi MySQL (XAMPP)...
C:\xampp\mysql\bin\mysqladmin.exe -u root ping >nul 2>&1
if %errorlevel% neq 0 (
    color 0C
    echo.
    echo  ============================================================
    echo   [!] ERROR: MySQL tidak aktif!
    echo  ============================================================
    echo.
    echo   MySQL belum berjalan. Silakan ikuti langkah berikut:
    echo     1. Buka XAMPP Control Panel
    echo     2. Klik tombol [Start] di baris MySQL
    echo     3. Tunggu hingga status MySQL menjadi hijau
    echo     4. Jalankan kembali file ini
    echo.
    echo  ============================================================
    pause
    exit /b 1
)
echo        Status : MySQL aktif [OK]
echo.

echo  [2/3] Memulai Server Backend (PHP)...
start "SERVER BACKEND (JANGAN DITUTUP)" cmd /k "php -S 127.0.0.1:8000 -t public"
echo        Status : OK
echo.

echo  [3/3] Memulai Server Frontend (Vite)...
start "SERVER FRONTEND (JANGAN DITUTUP)" cmd /k "npm run dev"
echo        Status : OK
echo.

echo  ============================================================
echo   [✓] Kedua server telah berhasil diluncurkan!
echo  ============================================================
echo.
echo   URL Aplikasi : http://127.0.0.1:8000
echo.
echo  ============================================================
echo   [!] PENTING: Jangan tutup kedua jendela server yang baru
echo       terbuka selama Anda masih menggunakan aplikasi web!
echo  ============================================================
echo.
pause
