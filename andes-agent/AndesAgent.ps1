<#
.SYNOPSIS
    Andes-Agent: Agente recolector de hardware, telemetria y escaneo de red para AndesPC.
.DESCRIPTION
    1. Modo Local: Recolecta especificaciones completas de la maquina local.
    2. Modo Red (-ScanNetwork): Escanea toda la subred local, identifica computadoras y
       dispositivos conectados, y los envia ordenadamente en cola (queue) hacia el servidor AndesPC.
.EXAMPLE
    .\AndesAgent.ps1 -ScanNetwork
#>

[CmdletBinding()]
param (
    [string]$ServerUrl   = "http://192.168.99.134:8000",
    [string]$Token       = "andes_secret_agent_token_2026",
    [switch]$ScanNetwork = $false,
    [string]$Subnet      = "",
    [switch]$Silent      = $false,
    [switch]$DryRun      = $false
)

function Write-AgentLog {
    param ([string]$Message, [string]$Level = "INFO")
    if ($Silent) { return }

    $color = switch ($Level) {
        "SUCCESS" { "Green" }
        "WARN"    { "Yellow" }
        "ERROR"   { "Red" }
        "TITLE"   { "Cyan" }
        "QUEUE"   { "Magenta" }
        default   { "White" }
    }
    Write-Host "[$Level] $Message" -ForegroundColor $color
}

# -------------------------------------------------------------
# FUNCION: Recolectar informacion profunda de la maquina local
# -------------------------------------------------------------
function Get-LocalMachineData {
    # [System.Net.Dns]::GetHostName() obtiene el nombre completo (>15 caracteres), a diferencia de $env:COMPUTERNAME (NetBIOS limitado a 15)
    $hostname = try { [System.Net.Dns]::GetHostName() } catch { $env:COMPUTERNAME }
    if ([string]::IsNullOrWhiteSpace($hostname)) { $hostname = $env:COMPUTERNAME }
    $loggedUser = [System.Environment]::UserName

    $cs = Get-CimInstance Win32_ComputerSystem -ErrorAction SilentlyContinue
    $manufacturer = if ($cs.Manufacturer) { $cs.Manufacturer.Trim() } else { "GENERICO" }
    $model = if ($cs.Model) { $cs.Model.Trim() } else { "ESTANDAR" }
    $totalRamGb = [Math]::Round(($cs.TotalPhysicalMemory / 1GB), 0)

    $bios = Get-CimInstance Win32_Bios -ErrorAction SilentlyContinue
    $serialNumber = if ($bios.SerialNumber) { $bios.SerialNumber.Trim() } else { "" }

    $cpu = Get-CimInstance Win32_Processor -ErrorAction SilentlyContinue | Select-Object -First 1
    $processor = if ($cpu.Name) { $cpu.Name.Trim() -replace '\s+', ' ' } else { "Desconocido" }

    $diskDrives = Get-CimInstance Win32_DiskDrive -ErrorAction SilentlyContinue
    $totalDiskBytes = 0
    foreach ($d in $diskDrives) {
        if ($d.Size) { $totalDiskBytes += [double]$d.Size }
    }
    $storageGb = if ($totalDiskBytes -gt 0) { [Math]::Round(($totalDiskBytes / 1GB), 0) } else { 256 }

    $storageType = "SSD"
    try {
        $physDisks = Get-PhysicalDisk -ErrorAction SilentlyContinue
        if ($physDisks) {
            $types = $physDisks.MediaType
            if ($types -contains "SSD") { $storageType = "SSD" }
            elseif ($types -contains "HDD") { $storageType = "HDD" }
        }
    } catch {
        $storageType = "SSD"
    }

    $os = Get-CimInstance Win32_OperatingSystem -ErrorAction SilentlyContinue
    $osCaption = if ($os.Caption) { $os.Caption.Trim() } else { "Windows" }

    $osName = "Windows"
    $osEdition = "Pro"
    if ($osCaption -match "Windows 11") { $osName = "Windows 11" }
    elseif ($osCaption -match "Windows 10") { $osName = "Windows 10" }
    elseif ($osCaption -match "Windows 8") { $osName = "Windows 8" }
    elseif ($osCaption -match "Windows 7") { $osName = "Windows 7" }
    else { $osName = $osCaption }

    if ($osCaption -match "Pro") { $osEdition = "Pro" }
    elseif ($osCaption -match "Home") { $osEdition = "Home" }
    elseif ($osCaption -match "Enterprise") { $osEdition = "Enterprise" }

    $osVersion = ""
    try {
        $displayVersion = (Get-ItemProperty "HKLM:\SOFTWARE\Microsoft\Windows NT\CurrentVersion" -ErrorAction SilentlyContinue).DisplayVersion
        $osVersion = if ($displayVersion) { $displayVersion } else { $os.Version }
    } catch {
        $osVersion = $os.Version
    }

    # Red local principal
    $route = Get-NetRoute -DestinationPrefix '0.0.0.0/0' -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($route) {
        $net = Get-CimInstance Win32_NetworkAdapterConfiguration -Filter "InterfaceIndex=$($route.InterfaceIndex)" -ErrorAction SilentlyContinue | Select-Object -First 1
    } else {
        $net = Get-CimInstance Win32_NetworkAdapterConfiguration -Filter "IPEnabled=True" -ErrorAction SilentlyContinue |
               Where-Object { $_.DefaultIPGateway -ne $null } | Select-Object -First 1
    }

    $ipAddress = ""
    $macAddress = ""
    if ($net) {
        $ipv4 = $net.IPAddress | Where-Object { $_ -match '^\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}$' } | Select-Object -First 1
        $ipAddress = if ($ipv4) { $ipv4 } else { "" }
        $macAddress = if ($net.MACAddress) { $net.MACAddress } else { "" }
    }

    $battery = Get-CimInstance Win32_Battery -ErrorAction SilentlyContinue
    $chassisType = if ($battery) { "Laptop" } else { "Desktop" }

    $antivirusList = @()
    try {
        $avProducts = Get-CimInstance -Namespace root\SecurityCenter2 -ClassName AntiVirusProduct -ErrorAction SilentlyContinue
        foreach ($av in $avProducts) {
            if ($av.displayName) { $antivirusList += $av.displayName }
        }
    } catch {}
    $antivirus = if ($antivirusList.Count -gt 0) { $antivirusList -join ", " } else { "Windows Defender" }

    $printers = @()
    try {
        $installedPrinters = Get-CimInstance Win32_Printer -ErrorAction SilentlyContinue
        foreach ($p in $installedPrinters) {
            if ($p.Name -notmatch "OneNote|PDF|XPS|Fax|Microsoft Print") {
                $printers += @{
                    name       = $p.Name
                    port       = $p.PortName
                    is_default = [bool]$p.Default
                }
            }
        }
    } catch {}

    $installedSoftwareList = @()
    try {
        $uninstallKeys = @(
            "HKLM:\Software\Microsoft\Windows\CurrentVersion\Uninstall\*",
            "HKLM:\Software\Wow6432Node\Microsoft\Windows\CurrentVersion\Uninstall\*"
        )
        $apps = Get-ItemProperty $uninstallKeys -ErrorAction SilentlyContinue |
                Where-Object { $_.DisplayName -and $_.SystemComponent -ne 1 } |
                Select-Object -ExpandProperty DisplayName -Unique |
                Sort-Object

        $keyApps = $apps | Where-Object {
            $_ -match "Office|Word|Excel|Chrome|Firefox|AnyDesk|TeamViewer|Acrobat|Kaspersky|ESET|Java|WinRAR|7-Zip"
        } | Select-Object -First 12

        $installedSoftwareList = if ($keyApps) { $keyApps } else { $apps | Select-Object -First 10 }
    } catch {}

    return @{
        hostname           = $hostname
        serial_number      = $serialNumber
        mac_address        = $macAddress
        ip_address         = $ipAddress
        manufacturer       = $manufacturer
        model              = $model
        processor          = $processor
        ram_gb             = $totalRamGb
        storage_gb         = $storageGb
        storage_type       = $storageType
        os_name            = $osName
        os_edition         = $osEdition
        os_version         = $osVersion
        antivirus          = $antivirus
        chassis_type       = $chassisType
        logged_user        = $loggedUser
        installed_software = ($installedSoftwareList -join ", ")
        printers           = $printers
        origen             = "Local"
    }
}

# -------------------------------------------------------------
# FUNCION: Escaneo rapido de puertos TCP para identificar tipo de dispositivo
# -------------------------------------------------------------
function Test-TcpPortsFast {
    param ([string]$Ip, [int[]]$Ports = @(135, 445, 3389, 5985, 80, 443, 9100, 515, 631))
    $openPorts = @()
    $tasks = @()
    foreach ($p in $Ports) {
        $client = New-Object System.Net.Sockets.TcpClient
        $task = $client.ConnectAsync($Ip, $p)
        $tasks += [PSCustomObject]@{ Port = $p; Client = $client; Task = $task }
    }
    $allTasks = [System.Threading.Tasks.Task]::WhenAll($tasks.Task)
    $null = $allTasks.Wait(350)
    foreach ($t in $tasks) {
        if ($t.Client.Connected) {
            $openPorts += $t.Port
        }
        try { $t.Client.Close(); $t.Client.Dispose() } catch {}
    }
    return $openPorts
}

# -------------------------------------------------------------
# FUNCION: Intentar recolectar datos remotos (Fuerza Bruta Multi-Protocolo)
# -------------------------------------------------------------
function Get-RemoteMachineData {
    param ([string]$Ip, [string]$Mac, [string]$DnsHost)

    $hostLabel = if ($DnsHost -and $DnsHost -ne "Sin DNS") { $DnsHost } else { "HOST-$($Ip.Replace('.', '-'))" }
    $netbiosName = ""
    $workgroup = ""

    # 1. NetBIOS (nbtstat -A) para obtener nombre real de PC Windows aunque falle DNS
    try {
        $nbt = nbtstat -A $Ip 2>$null
        foreach ($line in $nbt) {
            if ($line -match '^\s*([A-Za-z0-9\-_]+)\s+<00>\s+UNIQUE') {
                $netbiosName = $matches[1].Trim()
                break
            }
            if ($line -match '^\s*([A-Za-z0-9\-_]+)\s+<00>\s+GROUP' -and -not $workgroup) {
                $workgroup = $matches[1].Trim()
            }
        }
        if ($netbiosName) { $hostLabel = $netbiosName }
    } catch {}

    # 2. Escaneo rapido de puertos TCP para clasificar dispositivo
    $openPorts = Test-TcpPortsFast -Ip $Ip
    $isWindows = ($openPorts -contains 135) -or ($openPorts -contains 445) -or ($openPorts -contains 3389) -or ($openPorts -contains 5985)
    $isPrinter = ($openPorts -contains 9100) -or ($openPorts -contains 515) -or ($openPorts -contains 631)

    # 3. Fuerza Bruta WMI/CIM: WSMan -> DCOM -> Legacy WMI
    $remoteData = $null
    $session = $null
    $protocols = @()
    if ($openPorts -contains 5985) { $protocols += "WSMan" }
    if ($openPorts -contains 135)  { $protocols += "Dcom" }

    foreach ($proto in $protocols) {
        try {
            $opt = New-CimSessionOption -Protocol $proto
            $session = New-CimSession -ComputerName $Ip -SessionOption $opt -OperationTimeoutSec 2 -ErrorAction Stop
            $cs = Get-CimInstance -CimSession $session Win32_ComputerSystem -ErrorAction Stop
            $bios = Get-CimInstance -CimSession $session Win32_Bios -ErrorAction SilentlyContinue
            $cpu = Get-CimInstance -CimSession $session Win32_Processor -ErrorAction SilentlyContinue | Select-Object -First 1
            $os = Get-CimInstance -CimSession $session Win32_OperatingSystem -ErrorAction SilentlyContinue
            $disks = Get-CimInstance -CimSession $session Win32_DiskDrive -ErrorAction SilentlyContinue
            $totalDisk = 0
            foreach ($d in $disks) { if ($d.Size) { $totalDisk += [double]$d.Size } }

            $remoteData = @{
                hostname      = if ($cs.Name) { $cs.Name.Trim() } else { $hostLabel }
                serial_number = if ($bios.SerialNumber) { $bios.SerialNumber.Trim() } else { "" }
                mac_address   = $Mac
                ip_address    = $Ip
                manufacturer  = if ($cs.Manufacturer) { $cs.Manufacturer.Trim() } else { "GENERICO" }
                model         = if ($cs.Model) { $cs.Model.Trim() } else { "ESTANDAR" }
                processor     = if ($cpu.Name) { $cpu.Name.Trim() -replace '\s+', ' ' } else { "Desconocido" }
                ram_gb        = [Math]::Round(($cs.TotalPhysicalMemory / 1GB), 0)
                storage_gb    = if ($totalDisk -gt 0) { [Math]::Round(($totalDisk / 1GB), 0) } else { 256 }
                storage_type  = "SSD"
                os_name       = if ($os.Caption) { $os.Caption.Trim() } else { "Windows" }
                os_edition    = "Pro"
                os_version    = if ($os.Version) { $os.Version } else { "" }
                antivirus     = "Windows Defender"
                chassis_type  = "Desktop"
                logged_user   = if ($cs.UserName) { $cs.UserName } else { "" }
                origen        = "Remoto-$proto"
            }
            Remove-CimSession $session -ErrorAction SilentlyContinue
            break
        } catch {
            if ($session) { Remove-CimSession $session -ErrorAction SilentlyContinue }
        }
    }

    # 4. Fallback: WMI clasico (Get-WmiObject) si CIM fallo pero RPC (135) esta abierto
    if (-not $remoteData -and ($openPorts -contains 135)) {
        try {
            $cs = Get-WmiObject -Class Win32_ComputerSystem -ComputerName $Ip -ErrorAction Stop
            $bios = Get-WmiObject -Class Win32_BIOS -ComputerName $Ip -ErrorAction SilentlyContinue
            $cpu = Get-WmiObject -Class Win32_Processor -ComputerName $Ip -ErrorAction SilentlyContinue | Select-Object -First 1
            $os = Get-WmiObject -Class Win32_OperatingSystem -ComputerName $Ip -ErrorAction SilentlyContinue

            $remoteData = @{
                hostname      = if ($cs.Name) { $cs.Name.Trim() } else { $hostLabel }
                serial_number = if ($bios.SerialNumber) { $bios.SerialNumber.Trim() } else { "" }
                mac_address   = $Mac
                ip_address    = $Ip
                manufacturer  = if ($cs.Manufacturer) { $cs.Manufacturer.Trim() } else { "GENERICO" }
                model         = if ($cs.Model) { $cs.Model.Trim() } else { "ESTANDAR" }
                processor     = if ($cpu.Name) { $cpu.Name.Trim() -replace '\s+', ' ' } else { "Desconocido" }
                ram_gb        = [Math]::Round(($cs.TotalPhysicalMemory / 1GB), 0)
                storage_gb    = 256
                storage_type  = "SSD"
                os_name       = if ($os.Caption) { $os.Caption.Trim() } else { "Windows" }
                os_edition    = "Pro"
                os_version    = if ($os.Version) { $os.Version } else { "" }
                antivirus     = "Windows Defender"
                chassis_type  = "Desktop"
                logged_user   = if ($cs.UserName) { $cs.UserName } else { "" }
                origen        = "Remoto-WMI"
            }
        } catch {}
    }

    # 5. Fallback final: Clasificacion inteligente por puertos abiertos y NetBIOS
    if (-not $remoteData) {
        $modeloDetectado = if ($isWindows) { "PC WINDOWS (RED LAN)" }
                           elseif ($isPrinter) { "IMPRESORA DE RED" }
                           elseif (($openPorts -contains 80) -or ($openPorts -contains 443)) { "EQUIPO RED / ROUTER" }
                           else { "EQUIPO RED LAN" }

        $remoteData = @{
            hostname      = $hostLabel
            serial_number = ""
            mac_address   = $Mac
            ip_address    = $Ip
            manufacturer  = "GENERICO"
            model         = $modeloDetectado
            processor     = "Desconocido"
            ram_gb        = 8
            storage_gb    = 256
            storage_type  = "SSD"
            os_name       = if ($isWindows) { "Windows" } else { "Red / Embedded" }
            os_edition    = if ($workgroup) { $workgroup } else { "LAN" }
            os_version    = if ($openPorts.Count -gt 0) { "Puertos: $($openPorts -join ',')" } else { "Red" }
            antivirus     = "Windows Defender"
            chassis_type  = "Desktop"
            logged_user   = ""
            origen        = "Red-ARP"
        }
    }

    return $remoteData
}

# -------------------------------------------------------------
# INICIO DE EJECUCION
# -------------------------------------------------------------
if (-not $Silent) {
    Write-Host ""
    Write-Host "==========================================================" -ForegroundColor Cyan
    Write-Host "       ANDES-AGENT: ESCANEO DE RED Y COLA DE INVENTARIO   " -ForegroundColor Yellow
    Write-Host "==========================================================" -ForegroundColor Cyan
    Write-Host "  - Servidor: $ServerUrl" -ForegroundColor White
    Write-Host "  - Modo: $(if ($ScanNetwork) { 'Escaneo de Red Completa (Cola)' } else { 'Equipo Local' })" -ForegroundColor White
    Write-Host ""
}

# Cola de transmision (In-memory Queue)
$transmissionQueue = [System.Collections.Generic.Queue[psobject]]::new()

# Obtener datos de la maquina local
$localData = Get-LocalMachineData
$localIp = $localData.ip_address

if (-not $ScanNetwork) {
    # MODO 1: Solo maquina local
    Write-AgentLog "Recolectando especificaciones de este equipo ($($localData.hostname))..." "INFO"
    $transmissionQueue.Enqueue($localData)
} else {
    # MODO 2: Escaneo de toda la subred local
    $subnetTarget = $Subnet
    if (-not $subnetTarget) {
        if ($localIp) {
            $parts = $localIp.Split('.')
            $subnetTarget = "$($parts[0]).$($parts[1]).$($parts[2])"
        } else {
            $subnetTarget = "192.168.99"
        }
    }

    Write-AgentLog "Iniciando barrido paralelo en la subred $subnetTarget.1 - $subnetTarget.254..." "TITLE"

    # Ping sweep paralelo ultrarrapido (400ms timeout)
    $tasks = @()
    foreach ($i in 1..254) {
        $targetIp = "$subnetTarget.$i"
        $task = [System.Net.NetworkInformation.Ping]::new().SendPingAsync($targetIp, 350)
        $tasks += [PSCustomObject]@{
            Ip   = $targetIp
            Task = $task
        }
    }

    [System.Threading.Tasks.Task]::WaitAll($tasks.Task)

    $activeIps = @()
    foreach ($t in $tasks) {
        if ($t.Task.Result.Status -eq [System.Net.NetworkInformation.IPStatus]::Success) {
            $activeIps += $t.Ip
        }
    }

    Write-AgentLog "Dispositivos activos encontrados en la red: $($activeIps.Count)" "SUCCESS"
    Write-Host ""

    # Identificar cada equipo activo y agregarlo a la cola
    foreach ($ip in $activeIps) {
        if ($ip -eq $localIp) {
            Write-AgentLog " [COLA] $ip -> Equipo Local ($($localData.hostname))" "QUEUE"
            $transmissionQueue.Enqueue($localData)
            continue
        }

        # Resolver Hostname por DNS inverso
        $dnsHost = "Sin DNS"
        try {
            $dnsHost = ([System.Net.Dns]::GetHostEntry($ip)).HostName
        } catch {}

        # Resolver MAC por tabla ARP / Vecinos
        $mac = ""
        $neighbor = Get-NetNeighbor -IPAddress $ip -ErrorAction SilentlyContinue | Select-Object -First 1
        if ($neighbor -and $neighbor.LinkLayerAddress) {
            $mac = $neighbor.LinkLayerAddress.ToUpper() -replace '-', ':'
        } else {
            $arp = arp -a $ip 2>$null | Select-String "([0-9a-f]{2}[:-]){5}[0-9a-f]{2}" | Select-Object -First 1
            if ($arp -match "([0-9a-fA-F]{2}[:-]){5}[0-9a-fA-F]{2}") {
                $mac = $matches[0].ToUpper() -replace '-', ':'
            }
        }

        Write-AgentLog " [COLA] Encolando $ip | MAC: $(if ($mac) { $mac } else { 'N/A' }) | Host: $dnsHost" "QUEUE"
        $remoteItem = Get-RemoteMachineData -Ip $ip -Mac $mac -DnsHost $dnsHost
        $transmissionQueue.Enqueue($remoteItem)
    }
}

Write-Host ""
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "       PROCESANDO COLA DE ENVIO AL SERVIDOR ANDESPC       " -ForegroundColor Yellow
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "Total de equipos en cola: $($transmissionQueue.Count)" -ForegroundColor White
Write-Host ""

if ($DryRun) {
    Write-AgentLog "Modo DryRun: Visualizando elementos de la cola sin enviar..." "WARN"
    while ($transmissionQueue.Count -gt 0) {
        $item = $transmissionQueue.Dequeue()
        Write-Host "  -> IP: $($item.ip_address) | Host: $($item.hostname) | RAM: $($item.ram_gb)GB | CPU: $($item.processor)" -ForegroundColor Gray
    }
    return
}

# -------------------------------------------------------------
# TRANSMISION EN COLA (QUEUE PROCESSING)
# -------------------------------------------------------------
$headers = @{
    "Content-Type"  = "application/json; charset=utf-8"
    "Accept"        = "application/json"
    "X-Andes-Token" = $Token
}

[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12 -bor [Net.SecurityProtocolType]::Tls11 -bor [Net.SecurityProtocolType]::Tls

# Verificar conectividad con el servidor y hacer fallback a 127.0.0.1 si estamos en el mismo servidor
$activeServerUrl = $ServerUrl.TrimEnd('/')
try {
    $null = Invoke-RestMethod -Uri "$activeServerUrl/api/v1/agent/ping" -Method Get -Headers $headers -TimeoutSec 4
} catch {
    if ($activeServerUrl -notmatch "127\.0\.0\.1|localhost") {
        try {
            $fallbackUrl = $activeServerUrl -replace "https?://[^:]+", "http://127.0.0.1"
            $null = Invoke-RestMethod -Uri "$fallbackUrl/api/v1/agent/ping" -Method Get -Headers $headers -TimeoutSec 3
            Write-AgentLog "Servidor remoto no responde en $activeServerUrl; usando servidor local $fallbackUrl" "WARN"
            $activeServerUrl = $fallbackUrl
        } catch {}
    }
}

$endpoint = "$activeServerUrl/api/v1/agent/sync"
$totalItems = $transmissionQueue.Count
$currentIndex = 0
$exitosos = 0
$fallidos = 0

while ($transmissionQueue.Count -gt 0) {
    $currentIndex++
    $device = $transmissionQueue.Dequeue()
    $jsonBody = $device | ConvertTo-Json -Depth 4 -Compress

    $displayHost = if ($device.hostname) { $device.hostname } else { $device.ip_address }
    Write-Host "[$currentIndex/$totalItems] Enviando $displayHost ($($device.ip_address))... " -NoNewline -ForegroundColor White

    try {
        $response = Invoke-RestMethod -Uri $endpoint -Method Post -Headers $headers -Body ([System.Text.Encoding]::UTF8.GetBytes($jsonBody)) -TimeoutSec 12

        if ($response.success) {
            $exitosos++
            $tipoAccion = if ($response.action -eq "created") { "CREADO" } else { "ACTUALIZADO" }
            Write-Host "[OK: $tipoAccion]" -ForegroundColor Green
        } else {
            $fallidos++
            Write-Host "[ALERTA: $($response.message)]" -ForegroundColor Yellow
        }
    } catch {
        $fallidos++
        Write-Host "[ERROR: $($_.Exception.Message)]" -ForegroundColor Red
    }

    # Pequena pausa entre envios para respetar la cola y evitar saturacion
    Start-Sleep -Milliseconds 150
}

Write-Host ""
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "                RESUMEN DE TRANSMISION                    " -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "  - Total Procesados : $totalItems" -ForegroundColor White
Write-Host "  - Sincronizados OK : $exitosos" -ForegroundColor Green
Write-Host "  - Fallidos / Error : $fallidos" -ForegroundColor $(if ($fallidos -gt 0) { "Red" } else { "Gray" })
Write-Host "==========================================================" -ForegroundColor Cyan

if (-not $Silent) {
    Write-Host ""
    Write-Host "Presione Enter para salir..." -ForegroundColor Gray
    Read-Host
}
