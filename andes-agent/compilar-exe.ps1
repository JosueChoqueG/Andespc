<#
.SYNOPSIS
    Compila AndesAgent.cs en un ejecutable nativo, portable y sin dependencias externas (.EXE).
#>

[CmdletBinding()]
param (
    [string]$NombreExe = "agente-alpaca.exe",
    [string]$Icono     = "agente-alpaca.ico",
    [string]$ServerUrl = "http://192.168.99.134:8000",
    [string]$Token     = "andes_secret_agent_token_2026"
)

$scriptDir = $PSScriptRoot
$csPath    = Join-Path $scriptDir "AndesAgent.cs"
$icoPath   = if ([System.IO.Path]::IsPathRooted($Icono)) { $Icono } else { Join-Path $scriptDir $Icono }
$outputExe = Join-Path $scriptDir $NombreExe

if (-not (Test-Path $csPath)) {
    Write-Host "[ERROR] No se encontro AndesAgent.cs en $scriptDir" -ForegroundColor Red
    exit 1
}

$cscPath = "C:\Windows\Microsoft.NET\Framework64\v4.0.30319\csc.exe"
if (-not (Test-Path $cscPath)) {
    $cscPath = "C:\Windows\Microsoft.NET\Framework\v4.0.30319\csc.exe"
}
if (-not (Test-Path $cscPath)) {
    Write-Host "[ERROR] No se encontro el compilador csc.exe (.NET Framework 4.x)." -ForegroundColor Red
    exit 1
}

$source = [System.IO.File]::ReadAllText($csPath, [System.Text.Encoding]::UTF8)
$source = $source -replace 'DefaultServerUrl\s*=\s*"[^"]*"', "DefaultServerUrl = `"$ServerUrl`""
$source = $source -replace 'DefaultToken\s*=\s*"[^"]*"', "DefaultToken = `"$Token`""

$tempCs = Join-Path $scriptDir "_build_agent_temp.cs"
[System.IO.File]::WriteAllText($tempCs, $source, [System.Text.Encoding]::UTF8)

$argsList = @(
    "/target:exe",
    "/platform:anycpu",
    "/optimize+",
    "/nologo",
    "/reference:System.dll",
    "/reference:System.Core.dll",
    "/reference:System.Management.dll",
    "/reference:System.Web.Extensions.dll",
    "/out:`"$outputExe`""
)

if (Test-Path $icoPath) {
    $argsList += "/win32icon:`"$icoPath`""
} else {
    Write-Host "[ALERTA] No se encontro el icono $Icono; compilando sin icono." -ForegroundColor Yellow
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

if (Test-Path $tempCs) { Remove-Item $tempCs -Force }

if ($proc.ExitCode -eq 0 -and (Test-Path $outputExe)) {
    $sizeKb = [Math]::Round(((Get-Item $outputExe).Length / 1KB), 1)
    Write-Host "==========================================================" -ForegroundColor Green
    Write-Host "[EXITO] Agente nativo compilado correctamente" -ForegroundColor Green
    Write-Host "  - Ejecutable : $outputExe" -ForegroundColor White
    Write-Host "  - Tamano     : $sizeKb KB" -ForegroundColor White
    Write-Host "  - Servidor   : $ServerUrl" -ForegroundColor White
    Write-Host "  - Tipo       : Portable (ejecucion unica sin instalacion)" -ForegroundColor White
    Write-Host "==========================================================" -ForegroundColor Green
} else {
    Write-Host "[ERROR] Fallo la compilacion:" -ForegroundColor Red
    if ($outText) { Write-Host $outText -ForegroundColor Yellow }
    if ($errText) { Write-Host $errText -ForegroundColor Red }
    exit 1
}
