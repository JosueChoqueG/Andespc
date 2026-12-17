<#
.SYNOPSIS
    Andes-Agent Portable: Recolecta datos del equipo local y los envia al servidor AndesPC.
.DESCRIPTION
    Ejecucion unica por computadora sin requerir instalacion.
#>

[CmdletBinding()]
param (
    [string]$ServerUrl = "http://192.168.99.134:8000",
    [string]$Token     = "andes_secret_agent_token_2026",
    [switch]$Silent    = $false,
    [switch]$DryRun    = $false,
    [switch]$NoWait    = $false
)

function Write-AgentLog {
    param ([string]$Message, [string]$Level = "INFO")
    if ($Silent) { return }
    $color = switch ($Level) {
        "SUCCESS" { "Green" }
        "WARN"    { "Yellow" }
        "ERROR"   { "Red" }
        "TITLE"   { "Cyan" }
        default   { "White" }
    }
    Write-Host $Message -ForegroundColor $color
}

function Get-FullLocalHostname {
    param ($ComputerSystem)
    $regTcp = Get-ItemProperty "HKLM:\SYSTEM\CurrentControlSet\Services\Tcpip\Parameters" -ErrorAction SilentlyContinue
    $dnsName = try { [System.Net.Dns]::GetHostName() } catch { "" }
    $candidates = @(
        $(if ($ComputerSystem -and $ComputerSystem.DNSHostName) { $ComputerSystem.DNSHostName }),
        $(if ($regTcp) { $regTcp.Hostname }),
        $(if ($regTcp) { $regTcp.'NV Hostname' }),
        $dnsName,
        $env:COMPUTERNAME
    )
    foreach ($c in $candidates) {
        if (-not [string]::IsNullOrWhiteSpace($c)) {
            return ($c.Trim() -split '\.')[0].Trim()
        }
    }
    return $env:COMPUTERNAME
}

function Get-LocalMachineData {
    $cs = Get-CimInstance Win32_ComputerSystem -Property DNSHostName, Manufacturer, Model, TotalPhysicalMemory -ErrorAction SilentlyContinue
    $hostname = Get-FullLocalHostname -ComputerSystem $cs
    $manufacturer = if ($cs -and $cs.Manufacturer) { $cs.Manufacturer.Trim() } else { "GENERICO" }
    $model = if ($cs -and $cs.Model) { $cs.Model.Trim() } else { "ESTANDAR" }
    $ramGb = 8
    try {
        $memSticks = Get-CimInstance Win32_PhysicalMemory -Property Capacity -ErrorAction SilentlyContinue
        $totalBytes = ($memSticks | Measure-Object -Property Capacity -Sum).Sum
        if ($totalBytes -gt 0) {
            $ramGb = [int][Math]::Round(($totalBytes / 1GB), 0)
        } elseif ($cs -and $cs.TotalPhysicalMemory) {
            $ramGb = [int][Math]::Ceiling($cs.TotalPhysicalMemory / 1GB)
        }
    } catch {
        if ($cs -and $cs.TotalPhysicalMemory) { $ramGb = [int][Math]::Ceiling($cs.TotalPhysicalMemory / 1GB) }
    }

    $bios = Get-CimInstance Win32_Bios -Property SerialNumber -ErrorAction SilentlyContinue
    $serialNumber = if ($bios -and $bios.SerialNumber) { $bios.SerialNumber.Trim() } else { "" }

    $cpu = Get-CimInstance Win32_Processor -Property Name -ErrorAction SilentlyContinue | Select-Object -First 1
    $processor = if ($cpu -and $cpu.Name) { $cpu.Name.Trim() -replace '\s+', ' ' } else { "Desconocido" }

    # Almacenamiento interno (excluye USB / extraibles)
    $internalBytes = 0.0
    $storageType = "SSD"
    try {
        $physDisks = Get-PhysicalDisk -ErrorAction SilentlyContinue | Where-Object { $_.BusType -ne 'USB' }
        if ($physDisks) {
            foreach ($pd in $physDisks) {
                if ($pd.Size) { $internalBytes += [double]$pd.Size }
            }
            if ($physDisks.BusType -contains 'NVMe' -or ($physDisks.FriendlyName -join ' ') -match 'NVMe') { $storageType = "NVMe" }
            elseif ($physDisks.MediaType -contains 'SSD') { $storageType = "SSD" }
            elseif ($physDisks.MediaType -contains 'HDD') { $storageType = "HDD" }
        }
    } catch {}

    if ($internalBytes -le 0) {
        $disks = Get-CimInstance Win32_DiskDrive -Property Size, InterfaceType, MediaType, Model -ErrorAction SilentlyContinue |
                 Where-Object { $_.InterfaceType -ne 'USB' -and $_.MediaType -notmatch 'Removable|External' }
        foreach ($d in $disks) {
            if ($d.Size) { $internalBytes += [double]$d.Size }
        }
        $modelsJoined = ($disks.Model -join ' ')
        if ($modelsJoined -match 'NVMe') { $storageType = "NVMe" }
    }
    $storageGb = if ($internalBytes -gt 0) { [int][Math]::Round(($internalBytes / 1000000000.0), 0) } else { 256 }

    # Sistema Operativo
    $os = Get-CimInstance Win32_OperatingSystem -Property Caption, Version, BuildNumber -ErrorAction SilentlyContinue
    $osCaption = if ($os -and $os.Caption) { $os.Caption.Trim() } else { "Windows" }
    $osBuild = if ($os -and $os.BuildNumber) { [int]$os.BuildNumber } else { 0 }

    $osName = if ($osCaption -match "Windows 11" -or ($osBuild -ge 22000 -and $osCaption -notmatch "Server")) { "Windows 11" }
              elseif ($osCaption -match "Windows 10") { "Windows 10" }
              elseif ($osCaption -match "Windows 8\.1") { "Windows 8.1" }
              elseif ($osCaption -match "Windows 8") { "Windows 8" }
              elseif ($osCaption -match "Windows 7") { "Windows 7" }
              else { $osCaption }

    $osEdition = if ($osCaption -match "Enterprise LTSC") { "Enterprise LTSC" }
                 elseif ($osCaption -match "Enterprise") { "Enterprise" }
                 elseif ($osCaption -match "Education") { "Education" }
                 elseif ($osCaption -match "Single Language") { "Single Language" }
                 elseif ($osCaption -match "Home") { "Home" }
                 else { "Pro" }

    $ntVer = Get-ItemProperty "HKLM:\SOFTWARE\Microsoft\Windows NT\CurrentVersion" -ErrorAction SilentlyContinue
    $osVersion = if ($ntVer -and $ntVer.DisplayVersion) { $ntVer.DisplayVersion }
                 elseif ($ntVer -and $ntVer.ReleaseId) { $ntVer.ReleaseId }
                 elseif ($os -and $os.Version) { $os.Version }
                 else { "" }

    # Red local principal (evitando adaptadores virtuales)
    $ipAddress = ""
    $macAddress = ""
    $route = Get-NetRoute -DestinationPrefix '0.0.0.0/0' -ErrorAction SilentlyContinue | Sort-Object RouteMetric | Select-Object -First 1
    if ($route) {
        $net = Get-CimInstance Win32_NetworkAdapterConfiguration -Filter "InterfaceIndex=$($route.InterfaceIndex)" -ErrorAction SilentlyContinue | Select-Object -First 1
    } else {
        $net = Get-CimInstance Win32_NetworkAdapterConfiguration -Filter "IPEnabled=True" -ErrorAction SilentlyContinue |
               Where-Object { $_.DefaultIPGateway -ne $null -and $_.Description -notmatch 'Virtual|VMware|VBox|Hyper-V|TAP|ZeroTier' } | Select-Object -First 1
    }
    if ($net) {
        $ipv4 = $net.IPAddress | Where-Object { $_ -match '^\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}$' -and $_ -notmatch '^169\.254\.' } | Select-Object -First 1
        if ($ipv4) { $ipAddress = $ipv4 }
        if ($net.MACAddress) { $macAddress = $net.MACAddress }
    }

    # Chasis (All in One / Mini / Laptop / Desktop)
    $combinedModel = "$model $hostname"
    $chassisType = "Desktop"
    if ($combinedModel -match 'All[- ]?in[- ]?One|\bAIO\b|ProOne|EliteOne|IdeaCentre') {
        $chassisType = "All in One"
    } elseif ($combinedModel -match '\bMini\b|\bTiny\b|\bMicro\b|\bNUC\b') {
        $chassisType = "Mini"
    } else {
        $enc = Get-CimInstance Win32_SystemEnclosure -Property ChassisTypes -ErrorAction SilentlyContinue | Select-Object -First 1
        if ($enc -and $enc.ChassisTypes -contains 13) { $chassisType = "All in One" }
        elseif ($enc -and ($enc.ChassisTypes -contains 35 -or $enc.ChassisTypes -contains 36)) { $chassisType = "Mini" }
        elseif ((Get-CimInstance Win32_Battery -Property DeviceID -ErrorAction SilentlyContinue) -or ($enc -and ($enc.ChassisTypes | Where-Object { $_ -in 8,9,10,14,31,32 }))) {
            $chassisType = "Laptop"
        }
    }

    # Antivirus
    $avNames = @(Get-CimInstance -Namespace root\SecurityCenter2 -ClassName AntiVirusProduct -ErrorAction SilentlyContinue |
                 Where-Object { $_.displayName } | Select-Object -ExpandProperty displayName -Unique)
    $antivirus = if ($avNames.Count -gt 0) { $avNames -join ", " } else { "Windows Defender" }

    # Impresoras fisicas
    $printers = @(Get-CimInstance Win32_Printer -Property Name, PortName, Default -ErrorAction SilentlyContinue |
                  Where-Object { $_.Name -and $_.Name -notmatch "OneNote|PDF|XPS|Fax|Microsoft Print|WebEx" } |
                  ForEach-Object { @{ name = $_.Name; port = $_.PortName; is_default = [bool]$_.Default } })

    # Software clave
    $installedSoftware = ""
    try {
        $apps = Get-ItemProperty @(
            "HKLM:\Software\Microsoft\Windows\CurrentVersion\Uninstall\*",
            "HKLM:\Software\Wow6432Node\Microsoft\Windows\CurrentVersion\Uninstall\*"
        ) -ErrorAction SilentlyContinue |
        Where-Object { $_.DisplayName -and $_.SystemComponent -ne 1 } |
        Select-Object -ExpandProperty DisplayName -Unique |
        Sort-Object

        $keyApps = $apps | Where-Object {
            $_ -match "Office|Word|Excel|LibreOffice|Chrome|Firefox|AnyDesk|TeamViewer|Acrobat|PDF24|Kaspersky|ESET|Java|WinRAR|7-Zip|Zoom|Financial"
        } | Select-Object -First 15

        $installedSoftware = ((if ($keyApps) { $keyApps } else { $apps | Select-Object -First 10 }) -join ", ")
    } catch {}

    return @{
        hostname           = $hostname
        serial_number      = $serialNumber
        mac_address        = $macAddress
        ip_address         = $ipAddress
        manufacturer       = $manufacturer
        model              = $model
        processor          = $processor
        ram_gb             = $ramGb
        storage_gb         = $storageGb
        storage_type       = $storageType
        os_name            = $osName
        os_edition         = $osEdition
        os_version         = $osVersion
        antivirus          = $antivirus
        chassis_type       = $chassisType
        logged_user        = [System.Environment]::UserName
        installed_software = $installedSoftware
        printers           = $printers
        origen             = "Portable-PS"
    }
}

if (-not $Silent) {
    Write-Host ""
    Write-Host "==========================================================" -ForegroundColor Cyan
    Write-Host "      ANDES-AGENT PORTABLE | SINCRONIZACION UNICA TI      " -ForegroundColor Yellow
    Write-Host "==========================================================" -ForegroundColor Cyan
    Write-Host "  Servidor : $ServerUrl" -ForegroundColor White
    Write-Host "  Modo     : Equipo Local (Sin Instalacion)" -ForegroundColor White
    Write-Host ""
}

Write-AgentLog "Recolectando especificaciones del equipo local..." "TITLE"
$data = Get-LocalMachineData

if (-not $Silent) {
    Write-Host "  Hostname   : $($data.hostname)"
    Write-Host "  Serie      : $(if ($data.serial_number) { $data.serial_number } else { 'N/A' })"
    Write-Host "  Equipo     : $($data.manufacturer) $($data.model) ($($data.chassis_type))"
    Write-Host "  Hardware   : $($data.processor) | $($data.ram_gb)GB RAM | $($data.storage_gb)GB $($data.storage_type)"
    Write-Host "  Sistema    : $($data.os_name) $($data.os_edition) ($($data.os_version))"
    Write-Host "  Red        : IP $($data.ip_address) | MAC $($data.mac_address)"
    Write-Host ""
}

if ($DryRun) {
    Write-AgentLog "[DRY-RUN] Datos preparados (no enviados)." "WARN"
    return
}

$headers = @{
    "Content-Type"  = "application/json; charset=utf-8"
    "Accept"        = "application/json"
    "X-Andes-Token" = $Token
}

[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12 -bor [Net.SecurityProtocolType]::Tls

$activeServerUrl = $ServerUrl.TrimEnd('/')
$reachable = $false
try {
    $null = Invoke-RestMethod -Uri "$activeServerUrl/api/v1/agent/ping" -Method Get -Headers $headers -TimeoutSec 4
    $reachable = $true
} catch {
    if ($activeServerUrl -notmatch "127\.0\.0\.1|localhost") {
        try {
            $fallbackUrl = $activeServerUrl -replace "^https?://[^:/]+", "http://127.0.0.1"
            $null = Invoke-RestMethod -Uri "$fallbackUrl/api/v1/agent/ping" -Method Get -Headers $headers -TimeoutSec 3
            Write-AgentLog "[AVISO] Usando servidor local $fallbackUrl" "WARN"
            $activeServerUrl = $fallbackUrl
            $reachable = $true
        } catch {}
    }
}

if (-not $reachable) {
    Write-AgentLog "[ERROR] No se pudo conectar con el servidor en $ServerUrl" "ERROR"
    if (-not $Silent -and -not $NoWait) { Read-Host "Presione Enter para salir" }
    exit 1
}

try {
    $jsonBody = $data | ConvertTo-Json -Depth 4 -Compress
    $response = Invoke-RestMethod -Uri "$activeServerUrl/api/v1/agent/sync" -Method Post -Headers $headers -Body ([System.Text.Encoding]::UTF8.GetBytes($jsonBody)) -TimeoutSec 15

    if ($response.success) {
        $accion = if ($response.action -eq "created") { "CREADO" } else { "ACTUALIZADO" }
        Write-AgentLog "[OK: $accion] $($response.message)" "SUCCESS"
    } else {
        Write-AgentLog "[ALERTA] $($response.message)" "WARN"
    }
} catch {
    Write-AgentLog "[ERROR] Fallo al sincronizar: $($_.Exception.Message)" "ERROR"
    if (-not $Silent -and -not $NoWait) { Read-Host "Presione Enter para salir" }
    exit 1
}

if (-not $Silent -and -not $NoWait) {
    Start-Sleep -Seconds 3
}
