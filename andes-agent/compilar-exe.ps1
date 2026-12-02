<#
.SYNOPSIS
    Compilador optimizado de Andes-Agent a ejecutable (.EXE) con logo incrustado.
#>

[CmdletBinding()]
param (
    [string]$NombreExe = "agente-alpaca.exe",
    [string]$Icono     = "agente-alpaca.ico",
    [string]$Modo      = "Silencioso",
    [string]$ServerUrl = "http://192.168.99.134:8000",
    [string]$Token     = "andes_secret_agent_token_2026",
    [switch]$ModoRed   = $false
)

$scriptDir = $PSScriptRoot
$psScriptPath = Join-Path $scriptDir "AndesAgent.ps1"
$icoPath = if ([System.IO.Path]::IsPathRooted($Icono)) { $Icono } else { Join-Path $scriptDir $Icono }
$outputExe = Join-Path $scriptDir $NombreExe

if (-not (Test-Path $psScriptPath)) {
    Write-Host "[ERROR] No se encontro el archivo AndesAgent.ps1 en $scriptDir" -ForegroundColor Red
    exit 1
}

if (-not (Test-Path $icoPath)) {
    Write-Host "[ALERTA] No se encontro el icono $Icono. Se compilara sin icono." -ForegroundColor Yellow
    $icoOption = ""
} else {
    $icoOption = "/win32icon:`"$icoPath`""
}

# 1. Leer el script de PowerShell e inyectar el servidor y token configurados
$rawScript = [System.IO.File]::ReadAllText($psScriptPath, [System.Text.Encoding]::UTF8)
$rawScript = $rawScript -replace '\[string\]\$ServerUrl\s*=\s*"[^"]*"', "[string]`$ServerUrl = `"$ServerUrl`""
$rawScript = $rawScript -replace '\[string\]\$Token\s*=\s*"[^"]*"', "[string]`$Token = `"$Token`""
if ($ModoRed) {
    $rawScript = $rawScript -replace '\[switch\]\$ScanNetwork\s*=\s*\$false', "[switch]`$ScanNetwork = `$true"
}

# Codificar en Base64 UTF-16LE para pasar a powershell.exe -EncodedCommand
$bytes = [System.Text.Encoding]::Unicode.GetBytes($rawScript)
$base64Script = [Convert]::ToBase64String($bytes)

# 2. Localizar el compilador csc.exe nativo de Windows (.NET Framework)
$cscPath = "C:\Windows\Microsoft.NET\Framework64\v4.0.30319\csc.exe"
if (-not (Test-Path $cscPath)) {
    $cscPath = "C:\Windows\Microsoft.NET\Framework\v4.0.30319\csc.exe"
}
if (-not (Test-Path $cscPath)) {
    Write-Host "[ERROR] No se encontro el compilador csc.exe en el sistema." -ForegroundColor Red
    exit 1
}

# 3. Codigo C# ultra-ligero para ejecucion 100% invisible en segundo plano
$targetType = if ($Modo -eq "Silencioso") { "winexe" } else { "exe" }
$windowStyle = if ($Modo -eq "Silencioso") { "ProcessWindowStyle.Hidden" } else { "ProcessWindowStyle.Normal" }
$createNoWindow = if ($Modo -eq "Silencioso") { "true" } else { "false" }

$csharpSource = @"
using System;
using System.Diagnostics;

namespace AndesAgent
{
    static class Program
    {
        [STAThread]
        static void Main()
        {
            try
            {
                ProcessStartInfo psi = new ProcessStartInfo();
                psi.FileName = "powershell.exe";
                psi.Arguments = "-NoProfile -ExecutionPolicy Bypass -EncodedCommand $base64Script";
                psi.WindowStyle = $windowStyle;
                psi.CreateNoWindow = $createNoWindow;
                psi.UseShellExecute = false;

                Process p = Process.Start(psi);
                if (p != null)
                {
                    p.WaitForExit();
                }
            }
            catch {}
        }
    }
}
"@

$tempCs = Join-Path $scriptDir "_build_temp.cs"
[System.IO.File]::WriteAllText($tempCs, $csharpSource, [System.Text.Encoding]::UTF8)

# 4. Compilar directamente con csc.exe
$argsList = @(
    "/target:$targetType",
    "/out:`"$outputExe`"",
    "/optimize+",
    "/nologo"
)
if ($icoOption) {
    $argsList += $icoOption
}
$argsList += "`"$tempCs`""

$psi = New-Object System.Diagnostics.ProcessStartInfo
$psi.FileName = $cscPath
$psi.Arguments = $argsList -join " "
$psi.RedirectStandardOutput = $true
$psi.RedirectStandardError = $true
$psi.UseShellExecute = $false
$psi.CreateNoWindow = $true

$proc = [System.Diagnostics.Process]::Start($psi)
$outText = $proc.StandardOutput.ReadToEnd()
$errText = $proc.StandardError.ReadToEnd()
$proc.WaitForExit()

# Limpiar archivo temporal de compilacion
if (Test-Path $tempCs) {
    Remove-Item $tempCs -Force
}

# 5. Resultado
if ($proc.ExitCode -eq 0 -and (Test-Path $outputExe)) {
    $sizeKb = [Math]::Round(((Get-Item $outputExe).Length / 1KB), 1)
    Write-Host "==========================================================" -ForegroundColor Green
    Write-Host "[EXITO] Agente compilado exitosamente con su logo!" -ForegroundColor Green
    Write-Host "  - Archivo : $outputExe" -ForegroundColor White
    Write-Host "  - Tamano  : $sizeKb KB" -ForegroundColor White
    Write-Host "  - Logo    : $(if ($icoOption) { $Icono } else { 'Ninguno' })" -ForegroundColor White
    Write-Host "  - Modo    : $Modo (Invisible, sin ventana negra)" -ForegroundColor White
    Write-Host "==========================================================" -ForegroundColor Green
} else {
    Write-Host "[ERROR] Fallo la compilacion:" -ForegroundColor Red
    if ($outText) { Write-Host $outText -ForegroundColor Yellow }
    if ($errText) { Write-Host $errText -ForegroundColor Red }
    exit 1
}
