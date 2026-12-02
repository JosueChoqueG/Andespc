@echo off
chcp 65001 >nul
title Andes-Agent Portable - Inventario TI
"%~dp0agente-alpaca.exe"
exit /b %errorlevel%
