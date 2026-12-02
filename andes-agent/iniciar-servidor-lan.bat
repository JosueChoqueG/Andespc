@echo off
chcp 65001 >nul
title AndesPC - Servidor LAN (192.168.99.134:8000)
echo ==========================================================
echo     INICIANDO SERVIDOR ANDESPC PARA TODA LA RED LOCAL
echo ==========================================================
echo.
echo  Escuchando en: http://192.168.99.134:8000
echo  (No cierres esta ventana mientras uses el agente)
echo.
cd /d "%~dp0.."
php artisan serve --host=0.0.0.0 --port=8000
pause
