@echo off
title Ecommerce System

echo Starting XAMPP...
start "XAMPP" "E:\Xmap\xampp_start.exe"

echo Waiting for XAMPP...
timeout /t 10 /nobreak > nul

echo Starting Laravel...
start "Laravel Backend" /D "D:\1_Ecommece\Ecommec modern\Backend" cmd /k "php artisan serve --host=127.0.0.1 --port=8000"

echo Starting React...
start "React Frontend" /D "D:\1_Ecommece\Ecommec modern\Frontend" cmd /k "npm run dev -- --host 127.0.0.1"

echo Waiting for Laravel and React...
timeout /t 12 /nobreak > nul

echo Opening Ecommerce System...
start "Ecommerce System" "http://localhost:5173"

exit
