@echo off
chcp 65001 >nul
title Andes-Agent Portable - Inventario TI

if exist "%~dp0agente-alpaca.exe" (
    "%~dp0agente-alpaca.exe" %*
) else (
    powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0AndesAgent.ps1" %*
)
exit /b %errorlevel%
