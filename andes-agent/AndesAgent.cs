using System;
using System.Collections.Generic;
using System.IO;
using System.Linq;
using System.Management;
using System.Net;
using System.Net.NetworkInformation;
using System.Net.Sockets;
using System.Runtime.InteropServices;
using System.Text;
using System.Text.RegularExpressions;
using System.Threading;
using System.Web.Script.Serialization;
using Microsoft.Win32;

namespace AndesAgent
{
    internal static class Program
    {
        private const string DefaultServerUrl = "http://192.168.99.134:8000";
        private const string DefaultToken     = "andes_secret_agent_token_2026";

        [STAThread]
        private static int Main(string[] args)
        {
            string serverUrl = DefaultServerUrl;
            string token     = DefaultToken;
            bool silent      = false;
            bool dryRun      = false;
            bool noWait      = false;

            foreach (string arg in args)
            {
                if (arg.Equals("--silent", StringComparison.OrdinalIgnoreCase) || arg.Equals("-s", StringComparison.OrdinalIgnoreCase))
                    silent = true;
                else if (arg.Equals("--dry-run", StringComparison.OrdinalIgnoreCase) || arg.Equals("-d", StringComparison.OrdinalIgnoreCase))
                    dryRun = true;
                else if (arg.Equals("--no-wait", StringComparison.OrdinalIgnoreCase))
                    noWait = true;
                else if (arg.StartsWith("--server=", StringComparison.OrdinalIgnoreCase))
                    serverUrl = arg.Substring("--server=".Length).Trim();
                else if (arg.StartsWith("--token=", StringComparison.OrdinalIgnoreCase))
                    token = arg.Substring("--token=".Length).Trim();
            }

            if (!silent)
            {
                try
                {
                    Console.Title = "Andes-Agent Portable | Inventario TI";
                    Console.OutputEncoding = Encoding.UTF8;
                }
                catch { }

                PrintBanner(serverUrl);
            }

            // 1. Recolectar hardware, red, SO y software del equipo local
            Log(silent, "Recolectando especificaciones del equipo local...", ConsoleColor.Cyan);
            Dictionary<string, object> payload = CollectLocalMachineData(serverUrl);

            if (!silent)
            {
                Console.WriteLine();
                PrintSummary(payload);
                Console.WriteLine();
            }

            if (dryRun)
            {
                Log(silent, "[DRY-RUN] JSON generado (no enviado al servidor):", ConsoleColor.Yellow);
                if (!silent)
                {
                    JavaScriptSerializer ser = new JavaScriptSerializer();
                    Console.WriteLine(ser.Serialize(payload));
                }
                WaitExit(silent, noWait, false);
                return 0;
            }

            // 2. Enviar telemetria al servidor AndesPC
            ServicePointManager.SecurityProtocol = (SecurityProtocolType)3072 | SecurityProtocolType.Tls;
            ServicePointManager.Expect100Continue = false;

            string activeUrl = ResolveReachableServerUrl(serverUrl.TrimEnd('/'), token, silent);
            if (string.IsNullOrEmpty(activeUrl))
            {
                Log(silent, "[ERROR] No se pudo conectar con el servidor en " + serverUrl, ConsoleColor.Red);
                Log(silent, "Verifique que el equipo este en red y que el servidor AndesPC este activo.", ConsoleColor.DarkYellow);
                WaitExit(silent, noWait, true);
                return 1;
            }

            try
            {
                Log(silent, "Enviando datos a " + activeUrl + "...", ConsoleColor.Cyan);
                JavaScriptSerializer serializer = new JavaScriptSerializer();
                serializer.MaxJsonLength = 4 * 1024 * 1024;
                string jsonBody = serializer.Serialize(payload);

                string responseText = HttpPostJson(activeUrl + "/api/v1/agent/sync", jsonBody, token, 15000);
                Dictionary<string, object> res = serializer.Deserialize<Dictionary<string, object>>(responseText);

                bool success = res != null && res.ContainsKey("success") && Convert.ToBoolean(res["success"]);
                if (success)
                {
                    string action = res.ContainsKey("action") ? Convert.ToString(res["action"]) : "updated";
                    string msg    = res.ContainsKey("message") ? Convert.ToString(res["message"]) : "Sincronizado";
                    string tag    = action == "created" ? "CREADO" : "ACTUALIZADO";

                    Log(silent, string.Format("[OK: {0}] {1}", tag, msg), ConsoleColor.Green);
                    WaitExit(silent, noWait, false);
                    return 0;
                }
                else
                {
                    string msg = (res != null && res.ContainsKey("message")) ? Convert.ToString(res["message"]) : "Respuesta inesperada del servidor.";
                    Log(silent, "[ALERTA] " + msg, ConsoleColor.Yellow);
                    WaitExit(silent, noWait, true);
                    return 1;
                }
            }
            catch (WebException wex)
            {
                string detail = ReadWebExceptionBody(wex);
                string serverMsg = ExtractJsonMessage(detail);
                Log(silent, "[ERROR] Fallo al sincronizar: " + (!string.IsNullOrEmpty(serverMsg) ? serverMsg : wex.Message), ConsoleColor.Red);
                if (!string.IsNullOrEmpty(detail) && string.IsNullOrEmpty(serverMsg))
                    Log(silent, "Detalle: " + detail, ConsoleColor.DarkGray);
                WaitExit(silent, noWait, true);
                return 1;
            }
            catch (Exception ex)
            {
                Log(silent, "[ERROR] " + ex.Message, ConsoleColor.Red);
                WaitExit(silent, noWait, true);
                return 1;
            }
        }

        private static void PrintBanner(string serverUrl)
        {
            Console.WriteLine();
            Console.ForegroundColor = ConsoleColor.Cyan;
            Console.WriteLine("==========================================================");
            Console.ForegroundColor = ConsoleColor.Yellow;
            Console.WriteLine("      ANDES-AGENT PORTABLE | SINCRONIZACION UNICA TI      ");
            Console.ForegroundColor = ConsoleColor.Cyan;
            Console.WriteLine("==========================================================");
            Console.ResetColor();
            Console.WriteLine("  Servidor : " + serverUrl);
            Console.WriteLine("  Modo     : Equipo Local (Ejecucion Unica / Sin Instalacion)");
            Console.WriteLine();
        }

        private static void PrintSummary(Dictionary<string, object> data)
        {
            Console.ForegroundColor = ConsoleColor.DarkGray;
            Console.WriteLine("  --- Resumen Detectado ---");
            Console.ResetColor();
            Console.WriteLine("  Hostname   : " + data["hostname"]);
            Console.WriteLine("  Serie      : " + (string.IsNullOrEmpty((string)data["serial_number"]) ? "N/A" : data["serial_number"]));
            Console.WriteLine("  Equipo     : " + data["manufacturer"] + " " + data["model"] + " (" + data["chassis_type"] + ")");
            Console.WriteLine("  Hardware   : " + data["processor"] + " | " + data["ram_gb"] + "GB RAM | " + data["storage_gb"] + "GB " + data["storage_type"]);
            Console.WriteLine("  Sistema    : " + data["os_name"] + " " + data["os_edition"] + " (" + data["os_version"] + ")");
            Console.WriteLine("  Red        : IP " + data["ip_address"] + " | MAC " + data["mac_address"]);
            Console.WriteLine("  Antivirus  : " + data["antivirus"]);
            Console.WriteLine("  Usuario    : " + data["logged_user"]);
        }

        private static void Log(bool silent, string message, ConsoleColor color)
        {
            if (silent) return;
            Console.ForegroundColor = color;
            Console.WriteLine(message);
            Console.ResetColor();
        }

        private static void WaitExit(bool silent, bool noWait, bool isError)
        {
            if (silent || noWait) return;
            Console.WriteLine();
            if (isError)
            {
                Console.ForegroundColor = ConsoleColor.Gray;
                Console.WriteLine("Presione cualquier tecla para cerrar...");
                Console.ResetColor();
                try { Console.ReadKey(true); } catch { }
            }
            else
            {
                Console.ForegroundColor = ConsoleColor.Gray;
                Console.WriteLine("Cerrando automaticamente en 4 segundos (presione una tecla para salir ya)...");
                Console.ResetColor();
                for (int i = 0; i < 40; i++)
                {
                    try
                    {
                        if (Console.KeyAvailable)
                        {
                            Console.ReadKey(true);
                            break;
                        }
                    }
                    catch { break; }
                    Thread.Sleep(100);
                }
            }
        }

        // ------------------------------------------------------------------
        // RECOLECCION OPTIMIZADA DE DATOS LOCALES
        // ------------------------------------------------------------------
        private static Dictionary<string, object> CollectLocalMachineData(string serverUrl)
        {
            string csDnsHost = "";
            string csUser = "";
            string manufacturer = "GENERICO";
            string model = "ESTANDAR";
            double totalRamBytes = 0;

            foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT DNSHostName, UserName, Manufacturer, Model, TotalPhysicalMemory FROM Win32_ComputerSystem"))
            {
                csDnsHost = SafeStr(mo["DNSHostName"]);
                csUser = SafeStr(mo["UserName"]);
                string mfg = SafeStr(mo["Manufacturer"]);
                string mdl = SafeStr(mo["Model"]);
                if (!string.IsNullOrEmpty(mfg)) manufacturer = mfg;
                if (!string.IsNullOrEmpty(mdl)) model = mdl;
                totalRamBytes = SafeDouble(mo["TotalPhysicalMemory"]);
                break;
            }

            if (totalRamBytes <= 0)
                totalRamBytes = GetPhysicalMemoryBytesFallback();

            // Respaldo rapido de fabricante/modelo desde Registro si WMI fallo
            if (manufacturer == "GENERICO" || model == "ESTANDAR")
            {
                string regMfg = ReadRegistryStr("HARDWARE\\DESCRIPTION\\System\\BIOS", "SystemManufacturer");
                string regMdl = ReadRegistryStr("HARDWARE\\DESCRIPTION\\System\\BIOS", "SystemProductName");
                if (manufacturer == "GENERICO" && !string.IsNullOrEmpty(regMfg)) manufacturer = regMfg;
                if (model == "ESTANDAR" && !string.IsNullOrEmpty(regMdl)) model = regMdl;
            }

            string hostname = ResolveFullHostname(csDnsHost);
            int ramGb = totalRamBytes > 0 ? (int)Math.Round(totalRamBytes / 1073741824.0, 0) : 8;

            string serialNumber = "";
            foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT SerialNumber FROM Win32_BIOS"))
            {
                serialNumber = SafeStr(mo["SerialNumber"]);
                break;
            }

            string processor = "Desconocido";
            foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT Name FROM Win32_Processor"))
            {
                string cpuName = SafeStr(mo["Name"]);
                if (!string.IsNullOrEmpty(cpuName))
                {
                    processor = Regex.Replace(cpuName, "\\s+", " ").Trim();
                    break;
                }
            }
            if (processor == "Desconocido")
            {
                string regCpu = ReadRegistryStr("HARDWARE\\DESCRIPTION\\System\\CentralProcessor\\0", "ProcessorNameString");
                if (!string.IsNullOrEmpty(regCpu))
                    processor = Regex.Replace(regCpu, "\\s+", " ").Trim();
            }

            // Almacenamiento interno (excluye memorias USB / discos extraibles)
            int storageGb = 256;
            string storageType = DetectStorage(out storageGb);

            // Sistema Operativo
            string osCaption = "";
            string osRawVersion = "";
            int osBuild = 0;
            foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT Caption, Version, BuildNumber FROM Win32_OperatingSystem"))
            {
                string cap = SafeStr(mo["Caption"]);
                if (!string.IsNullOrEmpty(cap)) osCaption = cap;
                osRawVersion = SafeStr(mo["Version"]);
                int.TryParse(SafeStr(mo["BuildNumber"]), out osBuild);
                break;
            }
            if (string.IsNullOrEmpty(osCaption))
                osCaption = ReadRegistryStr("SOFTWARE\\Microsoft\\Windows NT\\CurrentVersion", "ProductName");
            if (osBuild == 0)
                int.TryParse(ReadRegistryStr("SOFTWARE\\Microsoft\\Windows NT\\CurrentVersion", "CurrentBuildNumber"), out osBuild);
            if (string.IsNullOrEmpty(osCaption))
                osCaption = "Windows";

            string osName = ParseOsName(osCaption, osBuild);
            string osEdition = ParseOsEdition(osCaption);
            string osVersion = ReadOsDisplayVersion(osRawVersion);

            // Red local principal (IPv4 + MAC)
            string ipAddress = "";
            string macAddress = "";
            DetectPrimaryNetwork(serverUrl, out ipAddress, out macAddress);

            // Tipo de chasis (All in One / Mini / Laptop / Desktop)
            string chassisType = DetectChassisType(model, hostname);

            // Antivirus
            string antivirus = DetectAntivirus();

            // Impresoras fisicas instaladas
            List<Dictionary<string, object>> printers = DetectPrinters();

            // Software clave instalado
            string installedSoftware = DetectInstalledSoftware();

            string loggedUser = Environment.UserName ?? "";
            if (!string.IsNullOrEmpty(csUser))
            {
                string[] uParts = csUser.Split('\\');
                loggedUser = uParts[uParts.Length - 1].Trim();
            }

            return new Dictionary<string, object>
            {
                { "hostname", hostname },
                { "serial_number", serialNumber },
                { "mac_address", macAddress },
                { "ip_address", ipAddress },
                { "manufacturer", manufacturer },
                { "model", model },
                { "processor", processor },
                { "ram_gb", ramGb },
                { "storage_gb", storageGb },
                { "storage_type", storageType },
                { "os_name", osName },
                { "os_edition", osEdition },
                { "os_version", osVersion },
                { "antivirus", antivirus },
                { "chassis_type", chassisType },
                { "logged_user", loggedUser },
                { "installed_software", installedSoftware },
                { "printers", printers },
                { "origen", "Portable-Exe" }
            };
        }

        private static string ResolveFullHostname(string csDnsHost)
        {
            List<string> candidates = new List<string>();
            if (!string.IsNullOrEmpty(csDnsHost)) candidates.Add(csDnsHost);
            candidates.Add(ReadRegistryStr("SYSTEM\\CurrentControlSet\\Services\\Tcpip\\Parameters", "Hostname"));
            candidates.Add(ReadRegistryStr("SYSTEM\\CurrentControlSet\\Services\\Tcpip\\Parameters", "NV Hostname"));
            try { candidates.Add(Dns.GetHostName()); } catch { }
            candidates.Add(Environment.MachineName);

            foreach (string raw in candidates)
            {
                if (!string.IsNullOrEmpty(raw))
                {
                    string clean = raw.Split('.')[0].Trim();
                    if (!string.IsNullOrEmpty(clean))
                        return clean;
                }
            }
            return "EQUIPO-LOCAL";
        }

        private static string DetectStorage(out int totalGb)
        {
            double internalBytes = 0;
            bool hasNvme = false;
            bool hasSsd = false;
            bool hasHdd = false;

            // 1. Consulta moderna Storage WMI (Win 8/10/11) excluyendo BusType 7 (USB)
            foreach (ManagementObject mo in QueryWmi("root\\Microsoft\\Windows\\Storage", "SELECT Size, MediaType, BusType, FriendlyName FROM MSFT_PhysicalDisk"))
            {
                int busType = SafeInt(mo["BusType"]);
                if (busType == 7) continue; // Ignorar USB

                double sz = SafeDouble(mo["Size"]);
                if (sz > 0) internalBytes += sz;

                int mediaType = SafeInt(mo["MediaType"]);
                string fname = SafeStr(mo["FriendlyName"]).ToUpperInvariant();

                if (busType == 17 || fname.Contains("NVME")) hasNvme = true;
                else if (mediaType == 4 || fname.Contains("SSD")) hasSsd = true;
                else if (mediaType == 3) hasHdd = true;
            }

            // 2. Respaldo clasico Win32_DiskDrive si Storage WMI no estuvo disponible
            if (internalBytes <= 0)
            {
                foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT Size, InterfaceType, MediaType, Model FROM Win32_DiskDrive"))
                {
                    string iface = SafeStr(mo["InterfaceType"]).ToUpperInvariant();
                    string mtype = SafeStr(mo["MediaType"]).ToUpperInvariant();
                    string mdl   = SafeStr(mo["Model"]).ToUpperInvariant();

                    if (iface == "USB" || mtype.Contains("REMOVABLE") || mtype.Contains("EXTERNAL"))
                        continue;

                    double sz = SafeDouble(mo["Size"]);
                    if (sz > 0) internalBytes += sz;

                    if (mdl.Contains("NVME")) hasNvme = true;
                    else if (mdl.Contains("SSD") || mtype.Contains("SOLID")) hasSsd = true;
                }
            }

            // Fabricantes miden discos en GB decimales (10^9 bytes => 256GB, 512GB, 1000GB)
            totalGb = internalBytes > 0 ? (int)Math.Round(internalBytes / 1000000000.0, 0) : 256;

            if (hasNvme) return "NVMe";
            if (hasSsd)  return "SSD";
            if (hasHdd)  return "HDD";
            return "SSD";
        }

        private static string ParseOsName(string caption, int build)
        {
            if (caption.IndexOf("Windows 11", StringComparison.OrdinalIgnoreCase) >= 0 || (build >= 22000 && caption.IndexOf("Server", StringComparison.OrdinalIgnoreCase) < 0))
                return "Windows 11";
            if (caption.IndexOf("Windows 10", StringComparison.OrdinalIgnoreCase) >= 0) return "Windows 10";
            if (caption.IndexOf("Windows 8.1", StringComparison.OrdinalIgnoreCase) >= 0) return "Windows 8.1";
            if (caption.IndexOf("Windows 8", StringComparison.OrdinalIgnoreCase) >= 0) return "Windows 8";
            if (caption.IndexOf("Windows 7", StringComparison.OrdinalIgnoreCase) >= 0) return "Windows 7";
            if (caption.IndexOf("Server", StringComparison.OrdinalIgnoreCase) >= 0) return caption;
            return string.IsNullOrEmpty(caption) ? "Windows" : caption;
        }

        private static string ParseOsEdition(string caption)
        {
            if (caption.IndexOf("Enterprise LTSC", StringComparison.OrdinalIgnoreCase) >= 0) return "Enterprise LTSC";
            if (caption.IndexOf("Enterprise", StringComparison.OrdinalIgnoreCase) >= 0) return "Enterprise";
            if (caption.IndexOf("Education", StringComparison.OrdinalIgnoreCase) >= 0) return "Education";
            if (caption.IndexOf("Single Language", StringComparison.OrdinalIgnoreCase) >= 0) return "Single Language";
            if (caption.IndexOf("Pro", StringComparison.OrdinalIgnoreCase) >= 0) return "Pro";
            if (caption.IndexOf("Home", StringComparison.OrdinalIgnoreCase) >= 0) return "Home";
            return "Pro";
        }

        private static string ReadOsDisplayVersion(string fallbackVersion)
        {
            string dv = ReadRegistryStr("SOFTWARE\\Microsoft\\Windows NT\\CurrentVersion", "DisplayVersion");
            if (!string.IsNullOrEmpty(dv)) return dv;
            string rid = ReadRegistryStr("SOFTWARE\\Microsoft\\Windows NT\\CurrentVersion", "ReleaseId");
            if (!string.IsNullOrEmpty(rid)) return rid;
            return fallbackVersion;
        }

        private static string GetRouteLocalIp(string serverUrl)
        {
            try
            {
                Uri uri = new Uri(serverUrl);
                using (Socket socket = new Socket(AddressFamily.InterNetwork, SocketType.Dgram, ProtocolType.Udp))
                {
                    socket.Connect(uri.Host, uri.Port > 0 ? uri.Port : 80);
                    IPEndPoint ep = socket.LocalEndPoint as IPEndPoint;
                    if (ep != null && !IPAddress.IsLoopback(ep.Address))
                        return ep.Address.ToString();
                }
            }
            catch { }
            return "";
        }

        private static void DetectPrimaryNetwork(string serverUrl, out string ipOut, out string macOut)
        {
            ipOut = "";
            macOut = "";

            string[] virtualMarkers = { "virtual", "vmware", "vbox", "vethernet", "hyper-v", "tap-", "wintun", "zerotier", "hamachi", "radmin", "bluetooth", "npcap" };
            string routeIp = GetRouteLocalIp(serverUrl);

            try
            {
                List<NetworkInterface> candidates = NetworkInterface.GetAllNetworkInterfaces()
                    .Where(n => n.OperationalStatus == OperationalStatus.Up
                             && n.NetworkInterfaceType != NetworkInterfaceType.Loopback
                             && n.NetworkInterfaceType != NetworkInterfaceType.Tunnel)
                    .ToList();

                int bestScore = -1;

                foreach (NetworkInterface nic in candidates)
                {
                    IPInterfaceProperties props = nic.GetIPProperties();
                    UnicastIPAddressInformation ipv4 = props.UnicastAddresses
                        .FirstOrDefault(u => u.Address.AddressFamily == AddressFamily.InterNetwork && !IPAddress.IsLoopback(u.Address) && !u.Address.ToString().StartsWith("169.254."));

                    if (ipv4 == null) continue;

                    string desc = ((nic.Description ?? "") + " " + (nic.Name ?? "")).ToLowerInvariant();
                    bool isVirtual = virtualMarkers.Any(m => desc.Contains(m));
                    bool hasGateway = props.GatewayAddresses.Any(g => g.Address.AddressFamily == AddressFamily.InterNetwork && g.Address.ToString() != "0.0.0.0");
                    bool matchesRoute = !string.IsNullOrEmpty(routeIp) && ipv4.Address.ToString() == routeIp;

                    int score = 0;
                    if (matchesRoute) score += 50;
                    if (!isVirtual) score += 10;
                    if (hasGateway) score += 5;
                    if (nic.NetworkInterfaceType == NetworkInterfaceType.Ethernet) score += 2;

                    if (score > bestScore)
                    {
                        bestScore = score;
                        ipOut = ipv4.Address.ToString();
                        byte[] bytes = nic.GetPhysicalAddress().GetAddressBytes();
                        macOut = bytes.Length == 6 ? string.Join(":", bytes.Select(b => b.ToString("X2")).ToArray()) : "";
                    }
                }
            }
            catch { }
        }

        private static string DetectChassisType(string model, string hostname)
        {
            string combined = ((model ?? "") + " " + (hostname ?? "")).ToUpperInvariant();
            if (Regex.IsMatch(combined, "ALL[- ]?IN[- ]?ONE|\\bAIO\\b|PROONE|ELITEONE|IDEACENTRE"))
                return "All in One";
            if (Regex.IsMatch(combined, "\\bMINI\\b|\\bTINY\\b|\\bMICRO\\b|\\bNUC\\b|PRODESK.*MINI|ELITEDESK.*MINI|THINKCENTRE.*TINY"))
                return "Mini";

            foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT ChassisTypes FROM Win32_SystemEnclosure"))
            {
                ushort[] types = mo["ChassisTypes"] as ushort[];
                if (types != null)
                {
                    foreach (ushort t in types)
                    {
                        if (t == 13) return "All in One";
                        if (t == 35 || t == 36) return "Mini";
                        if (t == 8 || t == 9 || t == 10 || t == 14 || t == 31 || t == 32) return "Laptop";
                    }
                }
            }

            foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT DeviceID FROM Win32_Battery"))
            {
                return "Laptop";
            }

            return "Desktop";
        }

        private static string DetectAntivirus()
        {
            HashSet<string> list = new HashSet<string>(StringComparer.OrdinalIgnoreCase);
            foreach (ManagementObject mo in QueryWmi("root\\SecurityCenter2", "SELECT displayName FROM AntiVirusProduct"))
            {
                string name = SafeStr(mo["displayName"]);
                if (!string.IsNullOrEmpty(name)) list.Add(name);
            }
            return list.Count > 0 ? string.Join(", ", list.ToArray()) : "Windows Defender";
        }

        private static List<Dictionary<string, object>> DetectPrinters()
        {
            List<Dictionary<string, object>> printers = new List<Dictionary<string, object>>();
            foreach (ManagementObject mo in QueryWmi("root\\CIMV2", "SELECT Name, PortName, Default FROM Win32_Printer"))
            {
                string name = SafeStr(mo["Name"]);
                if (string.IsNullOrEmpty(name) || Regex.IsMatch(name, "OneNote|PDF|XPS|Fax|Microsoft Print|WebEx", RegexOptions.IgnoreCase))
                    continue;

                printers.Add(new Dictionary<string, object>
                {
                    { "name", name },
                    { "port", SafeStr(mo["PortName"]) },
                    { "is_default", mo["Default"] != null && Convert.ToBoolean(mo["Default"]) }
                });
            }
            return printers;
        }

        private static string DetectInstalledSoftware()
        {
            HashSet<string> apps = new HashSet<string>(StringComparer.OrdinalIgnoreCase);
            RegistryView[] views = { RegistryView.Registry64, RegistryView.Registry32 };

            foreach (RegistryView view in views)
            {
                try
                {
                    using (RegistryKey hklm = RegistryKey.OpenBaseKey(RegistryHive.LocalMachine, view))
                    using (RegistryKey uninstall = hklm.OpenSubKey("SOFTWARE\\Microsoft\\Windows\\CurrentVersion\\Uninstall"))
                    {
                        if (uninstall == null) continue;
                        foreach (string subName in uninstall.GetSubKeyNames())
                        {
                            try
                            {
                                using (RegistryKey sub = uninstall.OpenSubKey(subName))
                                {
                                    if (sub == null) continue;
                                    object sys = sub.GetValue("SystemComponent");
                                    if (sys != null && Convert.ToString(sys) == "1") continue;
                                    string display = SafeStr(sub.GetValue("DisplayName"));
                                    if (!string.IsNullOrEmpty(display))
                                        apps.Add(display);
                                }
                            }
                            catch { }
                        }
                    }
                }
                catch { }
            }

            List<string> sorted = apps.OrderBy(a => a).ToList();
            List<string> keyApps = sorted
                .Where(a => Regex.IsMatch(a, "Office|Word|Excel|LibreOffice|Chrome|Firefox|AnyDesk|TeamViewer|Acrobat|PDF24|Kaspersky|ESET|Java|WinRAR|7-Zip|Zoom|Financial", RegexOptions.IgnoreCase))
                .Take(15)
                .ToList();

            List<string> result = keyApps.Count > 0 ? keyApps : sorted.Take(10).ToList();
            return string.Join(", ", result.ToArray());
        }

        // ------------------------------------------------------------------
        // CLIENTE HTTP Y UTILIDADES
        // ------------------------------------------------------------------
        private static string ResolveReachableServerUrl(string configuredUrl, string token, bool silent)
        {
            if (TestPing(configuredUrl, token, 4000))
                return configuredUrl;

            if (configuredUrl.IndexOf("127.0.0.1", StringComparison.OrdinalIgnoreCase) < 0 &&
                configuredUrl.IndexOf("localhost", StringComparison.OrdinalIgnoreCase) < 0)
            {
                string localFallback = Regex.Replace(configuredUrl, "^https?://[^:/]+", "http://127.0.0.1");
                if (TestPing(localFallback, token, 2500))
                {
                    Log(silent, "[AVISO] Servidor remoto no responde en " + configuredUrl + "; usando local " + localFallback, ConsoleColor.Yellow);
                    return localFallback;
                }
            }
            return null;
        }

        private static bool TestPing(string baseUrl, string token, int timeoutMs)
        {
            try
            {
                HttpWebRequest req = (HttpWebRequest)WebRequest.Create(baseUrl + "/api/v1/agent/ping");
                req.Method = "GET";
                req.Timeout = timeoutMs;
                req.ReadWriteTimeout = timeoutMs;
                req.Accept = "application/json";
                req.Headers["X-Andes-Token"] = token;
                using (HttpWebResponse resp = (HttpWebResponse)req.GetResponse())
                {
                    return resp.StatusCode == HttpStatusCode.OK;
                }
            }
            catch
            {
                return false;
            }
        }

        private static string HttpPostJson(string url, string jsonBody, string token, int timeoutMs)
        {
            byte[] bytes = Encoding.UTF8.GetBytes(jsonBody);
            HttpWebRequest req = (HttpWebRequest)WebRequest.Create(url);
            req.Method = "POST";
            req.Timeout = timeoutMs;
            req.ReadWriteTimeout = timeoutMs;
            req.ContentType = "application/json; charset=utf-8";
            req.Accept = "application/json";
            req.ContentLength = bytes.Length;
            req.Headers["X-Andes-Token"] = token;

            using (Stream stream = req.GetRequestStream())
            {
                stream.Write(bytes, 0, bytes.Length);
            }

            using (HttpWebResponse resp = (HttpWebResponse)req.GetResponse())
            using (StreamReader reader = new StreamReader(resp.GetResponseStream(), Encoding.UTF8))
            {
                return reader.ReadToEnd();
            }
        }

        [StructLayout(LayoutKind.Sequential, CharSet = CharSet.Auto)]
        private class MEMORYSTATUSEX
        {
            public uint dwLength;
            public uint dwMemoryLoad;
            public ulong ullTotalPhys;
            public ulong ullAvailPhys;
            public ulong ullTotalPageFile;
            public ulong ullAvailPageFile;
            public ulong ullTotalVirtual;
            public ulong ullAvailVirtual;
            public ulong ullAvailExtendedVirtual;
            public MEMORYSTATUSEX() { dwLength = (uint)Marshal.SizeOf(typeof(MEMORYSTATUSEX)); }
        }

        [DllImport("kernel32.dll", CharSet = CharSet.Auto, SetLastError = true)]
        [return: MarshalAs(UnmanagedType.Bool)]
        private static extern bool GlobalMemoryStatusEx([In, Out] MEMORYSTATUSEX lpBuffer);

        private static double GetPhysicalMemoryBytesFallback()
        {
            try
            {
                MEMORYSTATUSEX mem = new MEMORYSTATUSEX();
                if (GlobalMemoryStatusEx(mem))
                    return (double)mem.ullTotalPhys;
            }
            catch { }
            return 0;
        }

        private static string ExtractJsonMessage(string json)
        {
            if (string.IsNullOrEmpty(json)) return "";
            try
            {
                JavaScriptSerializer ser = new JavaScriptSerializer();
                Dictionary<string, object> dict = ser.Deserialize<Dictionary<string, object>>(json);
                if (dict != null && dict.ContainsKey("message"))
                    return SafeStr(dict["message"]);
            }
            catch { }
            return "";
        }

        private static string ReadWebExceptionBody(WebException ex)
        {
            try
            {
                if (ex.Response != null)
                {
                    using (StreamReader r = new StreamReader(ex.Response.GetResponseStream(), Encoding.UTF8))
                        return r.ReadToEnd();
                }
            }
            catch { }
            return "";
        }

        private static List<ManagementObject> QueryWmi(string scopePath, string query)
        {
            List<ManagementObject> results = new List<ManagementObject>();
            try
            {
                ManagementScope scope = new ManagementScope(scopePath);
                scope.Connect();
                using (ManagementObjectSearcher searcher = new ManagementObjectSearcher(scope, new ObjectQuery(query)))
                using (ManagementObjectCollection collection = searcher.Get())
                {
                    foreach (ManagementObject mo in collection)
                        results.Add(mo);
                }
            }
            catch { }
            return results;
        }

        private static string ReadRegistryStr(string subKeyPath, string valueName)
        {
            try
            {
                using (RegistryKey key = Registry.LocalMachine.OpenSubKey(subKeyPath))
                {
                    if (key != null) return SafeStr(key.GetValue(valueName));
                }
            }
            catch { }
            return "";
        }

        private static string SafeStr(object val)
        {
            return val == null ? "" : Convert.ToString(val).Trim();
        }

        private static double SafeDouble(object val)
        {
            if (val == null) return 0;
            double d;
            return double.TryParse(Convert.ToString(val), out d) ? d : 0;
        }

        private static int SafeInt(object val)
        {
            if (val == null) return 0;
            int n;
            return int.TryParse(Convert.ToString(val), out n) ? n : 0;
        }
    }
}
