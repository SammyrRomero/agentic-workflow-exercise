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

    $check = Get-Command $tool -ErrorAction SilentlyContinue

    if ($check) {
        $output = & $tool "--version" 2>&1
        $firstLine = $output[0]

        if ($firstLine -match '([\d]+\.[\d]+\.[\d]+)') {
            $version = $matches[1]
        } else {
            $version = $firstLine
        }

        Write-Output "[PASS] $tool is available. Version: $version"
        $passed++
    } else {
        Write-Output "[FAIL] $tool is not available."
        $failed++

        if ($tool -eq "npm") {
            Write-Output "Setting ExecutionPolicy to RemoteSigned..."
            Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
        }

        if ($Install) {
            Write-Output "Installing $tool..."
            switch ($tool) {
                "node" { winget install --id OpenJS.NodeJS --accept-package-agreements }
                "npm" { winget install --id OpenJS.NodeJS --accept-package-agreements }
                "php" { winget install --id PHP.PHP --accept-package-agreements }
                "python" { winget install --id Python.Python.3.13 --accept-package-agreements }
                "uv" { powershell -NoProfile -Command "irm https://astral.sh/uv/install.ps1 | iex" }
                "composer" {
                    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
                    php composer-setup.php
                    Remove-Item composer-setup.php
                }
            }
            if ($?) { Write-Output "$tool installed successfully." }
        }
    }
}

Write-Output "=========================================="
Write-Output "    Check complete. Passed: $passed, Failed: $failed"
Write-Output "=========================================="
