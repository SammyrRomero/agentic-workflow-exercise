param(
    [switch]$Install
)

$tools = @("node", "npm", "php", "python", "uv", "composer")
$passed = 0
$failed = 0

Write-Output "=========================================="
Write-Output "    Tool Check Script"
Write-Output "=========================================="

foreach ($tool in $tools) {
    Write-Output "------------------------------------------"
    Write-Output "Checking $tool..."

    $cmd = Get-Command $tool -ErrorAction SilentlyContinue
    if ($cmd) {
        $versionOutput = & $tool --version 2>&1
        $versionLine = ($versionOutput | Select-Object -First 1).ToString().Trim()
        Write-Output "[PASS] $tool is available. Version: $versionLine"
        $passed++
    } else {
        Write-Output "$tool is not available."

        if ($tool -eq "npm") {
            Write-Output "Attempting to set execution policy..."
            Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser -Force
            $cmd = Get-Command $tool -ErrorAction SilentlyContinue
            if ($cmd) {
                $versionOutput = & $tool --version 2>&1
                $versionLine = ($versionOutput | Select-Object -First 1).ToString().Trim()
                Write-Output "[PASS] $tool is available. Version: $versionLine"
                $passed++
                continue
            }
        }

        if ($Install) {
            Write-Output "Installing $tool..."
            switch ($tool) {
                "node" { winget install OpenJS.NodeJS 2>&1 }
                "npm" { winget install OpenJS.NodeJS 2>&1 }
                "php" { winget install PHP.PHP 2>&1 }
                "python" { winget install Python.Python.3 2>&1 }
                "uv" { powershell -c "irm https://astral.sh/uv/install.ps1 | iex" 2>&1 }
                "composer" { winget install Composer.Composer 2>&1 }
            }
            Write-Output "Installation of $tool completed."
        }

        $failed++
    }
}

Write-Output "=========================================="
Write-Output "    Check complete. Passed: $passed, Failed: $failed"
Write-Output "=========================================="
