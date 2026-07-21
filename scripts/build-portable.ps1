param(
    [string]$PhpVersion = "",
    [string]$Arch = "x64",
    [string]$BackendPath = "",
    [string]$OutputFile = "",
    [string]$CacheDir = ""
)

$ScriptRoot = Split-Path -Parent $PSCommandPath
$RepoRoot = Split-Path -Parent $ScriptRoot
$DefaultBackend = Join-Path $RepoRoot "apps\backend"

# --- Resolve paths ---
if (-not $BackendPath) { $BackendPath = $DefaultBackend }
if (-not $OutputFile) { $OutputFile = Join-Path $RepoRoot "PSCAMMS-Portable.exe" }
if (-not $CacheDir) { $CacheDir = Join-Path $RepoRoot ".cache" }
$BuildDir = Join-Path $RepoRoot ".build-tmp"
$ZipPath = Join-Path $BuildDir "pscamms.zip"

# --- Helper: find latest PHP 8.2 NTS version from php.net ---
function Get-LatestPhpVersion {
    Write-Host "      Checking for latest PHP 8.2 NTS version..." -NoNewline
    try {
        $ProgressPreference = 'SilentlyContinue'
        $page = Invoke-WebRequest -Uri "https://windows.php.net/downloads/releases/" -UseBasicParsing -TimeoutSec 10
        $pattern = 'php-8\.2\.(\d+)-nts-Win32-vs16-x64\.zip'
        $matches = [regex]::Matches($page.Content, $pattern)
        if ($matches.Count -gt 0) {
            $versions = @()
            foreach ($m in $matches) { $versions += [int]$m.Groups[1].Value }
            $versions = $versions | Sort-Object -Descending
            $result = "8.2.$($versions[0])"
            Write-Host " $result"
            return $result
        }
    } catch {
        # Fall through to fallback
    }
    Write-Host " fallback: 8.2.32"
    return "8.2.32"
}

# --- Determine PHP version ---
if (-not $PhpVersion) {
    $PhpVersion = Get-LatestPhpVersion
}

$Vs = "vs16"
if ($PhpVersion -match "^8\.[4-9]") { $Vs = "vs17" }

$PhpZipUrl = "https://windows.php.net/downloads/releases/php-$PhpVersion-nts-Win32-$Vs-$Arch.zip"
$PhpZipFile = Join-Path $CacheDir "php-$PhpVersion-nts-Win32-$Vs-$Arch.zip"
$PhpExtractDir = Join-Path $BuildDir "php"

# --- Check prerequisites ---
Write-Host "`n=== PSCA Member Management System - Portable Build ==="
Write-Host ""

if (-not (Test-Path $BackendPath)) {
    Write-Error "Backend path not found: $BackendPath"
    exit 1
}
if (-not (Test-Path (Join-Path $BackendPath "artisan"))) {
    Write-Error "Not a valid Laravel backend (artisan not found): $BackendPath"
    exit 1
}
$cscPaths = @(
    "C:\Windows\Microsoft.NET\Framework\v4.0.30319\csc.exe",
    "C:\Windows\Microsoft.NET\Framework64\v4.0.30319\csc.exe",
    "C:\Windows\Microsoft.NET\Framework\v3.5\csc.exe",
    "C:\Windows\Microsoft.NET\Framework64\v3.5\csc.exe"
)
$csc = ($cscPaths | Where-Object { Test-Path $_ } | Select-Object -First 1)
if (-not $csc) {
    Write-Error "C# compiler (csc.exe) not found. Build requires .NET Framework."
    exit 1
}
Write-Host "      Using C# compiler: $csc"

# --- Clean build directory ---
if (Test-Path $BuildDir) { Remove-Item -Recurse -Force $BuildDir }
New-Item -ItemType Directory -Path $BuildDir -Force | Out-Null
New-Item -ItemType Directory -Path $CacheDir -Force | Out-Null

# --- Step 1: Download portable PHP ---
if (-not (Test-Path $PhpZipFile)) {
    Write-Host "[1/5] Downloading portable PHP $PhpVersion ($Arch)..."
    try {
        $ProgressPreference = 'SilentlyContinue'
        Invoke-WebRequest -Uri $PhpZipUrl -OutFile $PhpZipFile -ErrorAction Stop
        $ProgressPreference = 'Continue'
        Write-Host "      Downloaded to: $PhpZipFile ($([math]::Round((Get-Item $PhpZipFile).Length / 1MB, 1)) MB)"
    } catch {
        Write-Error "Failed to download PHP from: $PhpZipUrl"
        Write-Error "Download it manually and place at: $PhpZipFile"
        Write-Error "Then re-run this script."
        Remove-Item -Recurse -Force $BuildDir -ErrorAction SilentlyContinue
        exit 1
    }
} else {
    Write-Host "[1/5] Using cached PHP: $PhpZipFile"
}

# --- Step 2: Extract PHP ---
Write-Host "[2/5] Extracting PHP runtime..."
try {
    Expand-Archive -Path $PhpZipFile -DestinationPath $PhpExtractDir -Force
} catch {
    Write-Error "Failed to extract PHP archive. The file may be corrupted."
    Write-Error "Delete '$PhpZipFile' and re-run to download again."
    Remove-Item -Recurse -Force $BuildDir -ErrorAction SilentlyContinue
    exit 1
}

# Copy custom php.ini alongside php.exe
Copy-Item (Join-Path $ScriptRoot "src\portable-php.ini") (Join-Path $PhpExtractDir "php.ini") -Force

Write-Host "      PHP extracted and configured"

# --- Step 3: Copy Laravel application files ---
Write-Host "[3/5] Packaging Laravel application..."
$appTarget = Join-Path $BuildDir "app"
New-Item -ItemType Directory -Path $appTarget -Force | Out-Null

# Use robocopy for fast bulk copy with exclusions
$excludeOpts = @()
foreach ($d in @('.git', 'node_modules', '.idea', '.vscode', '.fleet', '.nova', '.zed')) {
    $excludeOpts += "/XD"
    $excludeOpts += $d
}
foreach ($f in @('.env', '.gitignore', 'database.sqlite')) {
    $excludeOpts += "/XF"
    $excludeOpts += $f
}

$null = robocopy $BackendPath $appTarget /E /NJH /NJS /NP $excludeOpts 2>&1

Write-Host "      Application files copied"

# --- Step 4: Assemble the portable package ---
Write-Host "[4/5] Assembling portable package..."
$portableDir = Join-Path $BuildDir "portable"
New-Item -ItemType Directory -Path $portableDir -Force | Out-Null

# Move PHP into portable/php
$null = Move-Item $PhpExtractDir (Join-Path $portableDir "php") -Force

# Move app files into portable/
Get-ChildItem -Path $appTarget | Move-Item -Destination $portableDir -Force

# Copy launcher.bat
Copy-Item (Join-Path $ScriptRoot "src\launcher.bat") (Join-Path $portableDir "launcher.bat") -Force

Write-Host "      Creating archive (this may take a while)..."
if (Test-Path $ZipPath) { Remove-Item $ZipPath -Force }

$zipItems = Get-ChildItem -Path $portableDir
$null = Compress-Archive -Path $zipItems.FullName -DestinationPath $ZipPath -CompressionLevel Optimal
$zipSize = [math]::Round((Get-Item $ZipPath).Length / 1MB, 1)
Write-Host "      Archive created: $zipSize MB"

# --- Step 5: Write and compile C# launcher ---
Write-Host "[5/5] Compiling launcher executable..."
$csSource = Join-Path $BuildDir "Launcher.cs"

$csharpCode = @'
using System;
using System.IO;
using System.IO.Compression;
using System.Diagnostics;
using System.Reflection;

class Program
{
    static int Main()
    {
        string appDir = Path.Combine(
            Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData),
            "PSCAMMS");

        Console.WriteLine("PSCA Member Management System");

        var assembly = Assembly.GetExecutingAssembly();
        string[] resourceNames = assembly.GetManifestResourceNames();
        string zipName = null;
        foreach (var name in resourceNames)
        {
            if (name.EndsWith(".zip", StringComparison.OrdinalIgnoreCase))
            {
                zipName = name;
                break;
            }
        }

        if (zipName == null)
        {
            Console.Error.WriteLine("ERROR: Application data not found in executable.");
            Console.WriteLine("Press any key to exit...");
            Console.ReadKey();
            return 1;
        }

        string sentinel = Path.Combine(appDir, "launcher.bat");
        if (!File.Exists(sentinel))
        {
            Console.WriteLine("Extracting application files...");
            if (!Directory.Exists(appDir))
                Directory.CreateDirectory(appDir);

            using (var stream = assembly.GetManifestResourceStream(zipName))
            using (var archive = new ZipArchive(stream, ZipArchiveMode.Read))
            {
                int count = 0;
                foreach (var entry in archive.Entries)
                {
                    string destPath = Path.Combine(appDir, entry.FullName);
                    if (string.IsNullOrEmpty(entry.Name))
                    {
                        Directory.CreateDirectory(destPath);
                    }
                    else
                    {
                        Directory.CreateDirectory(Path.GetDirectoryName(destPath));
                        entry.ExtractToFile(destPath, overwrite: true);
                        count++;
                    }
                }
                Console.WriteLine("Extracted {0} files to: {1}", count, appDir);
            }
        }

        Console.WriteLine("Starting application...");
        string launcherPath = Path.Combine(appDir, "launcher.bat");

        if (!File.Exists(launcherPath))
        {
            Console.Error.WriteLine("ERROR: Launcher script not found.");
            Console.WriteLine("Press any key to exit...");
            Console.ReadKey();
            return 1;
        }

        var psi = new ProcessStartInfo
        {
            FileName = "cmd.exe",
            Arguments = "/c \"" + launcherPath + "\"",
            WorkingDirectory = appDir,
            UseShellExecute = false,
        };

        using (var process = new Process { StartInfo = psi })
        {
            process.Start();
            process.WaitForExit();
            return process.ExitCode;
        }
    }
}
'@

Set-Content -Path $csSource -Value $csharpCode

# Compile with embedded ZIP resource
$argsArray = @(
    "/nologo",
    "/target:exe",
    "/reference:System.IO.Compression.dll",
    "/reference:System.IO.Compression.FileSystem.dll",
    "/resource:$ZipPath",
    "/out:$OutputFile",
    $csSource
)

Write-Host "      Compiling..."
$p = Start-Process -FilePath $csc -ArgumentList $argsArray -NoNewWindow -Wait -PassThru
if ($p.ExitCode -ne 0) {
    Write-Error "Compilation failed with exit code $($p.ExitCode)"
    Remove-Item -Recurse -Force $BuildDir -ErrorAction SilentlyContinue
    exit 1
}

# --- Cleanup ---
Remove-Item -Recurse -Force $BuildDir -ErrorAction SilentlyContinue

$fileSize = [math]::Round((Get-Item $OutputFile).Length / 1MB, 1)
Write-Host "`n=== Build Complete ==="
Write-Host "Output: $OutputFile  ($fileSize MB)"
Write-Host "Copy to any Windows PC and double-click to run."
Write-Host "No PHP installation required."
