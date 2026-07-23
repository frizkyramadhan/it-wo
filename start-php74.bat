@echo off
REM Start it-wo on PHP 7.4 (CI3) without switching Laragon global PHP.
set PHP74=C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe
set HOST=127.0.0.1
set PORT=8075
cd /d C:\laragon\www\it-wo
echo.
echo  it-wo  http://%HOST%:%PORT%
echo  PHP: %PHP74%
echo  Press Ctrl+C to stop
echo.
"%PHP74%" -S %HOST%:%PORT% router.php
