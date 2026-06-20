param(
    [switch]$Install
)

$tools = @("node", "npm", "php", "python", "uv", "composer")
$passCount = 0
$failCount = 0

Write-Output "=== Tool Check Script ==="
Write-Output ""

foreach ($tool in $tools) {
    Write-Output "Checking $tool..."
    $version = ""

    if ($tool -eq "node") {
        $version = & "node" --version 2>$null
        if ($LASTEXITCODE -eq 0 -and $version) {
            Write-Output "[PASS] node version: $version"
            $passCount++
        } else {
            Write-Output "[FAIL] node is not installed."
            $failCount++
            if ($Install) {
                Write-Output "Installing node via winget..."
                winget install OpenJS.NodeJS.LTS 2>$null
                if ($LASTEXITCODE -eq 0) {
                    Write-Output "[INSTALLED] node installed successfully."
                } else {
                    Write-Output "[ERROR] Failed to install node."
                }
            }
        }
        continue
    }

    if ($tool -eq "npm") {
        $version = & "npm" --version 2>$null
        if ($LASTEXITCODE -eq 0 -and $version) {
            Write-Output "[PASS] npm version: $version"
            $passCount++
        } else {
            Write-Output "[FAIL] npm is not available."
            Write-Output "Setting execution policy to RemoteSigned..."
            Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
            $version = & "npm" --version 2>$null
            if ($LASTEXITCODE -eq 0 -and $version) {
                Write-Output "[PASS] npm version: $version"
                $passCount++
            } else {
                $failCount++
                if ($Install) {
                    Write-Output "Installing npm via Node.js installer..."
                    winget install OpenJS.NodeJS.LTS 2>$null
                    if ($LASTEXITCODE -eq 0) {
                        Write-Output "[INSTALLED] npm installed successfully."
                    } else {
                        Write-Output "[ERROR] Failed to install npm."
                    }
                }
            }
        }
        continue
    }

    if ($tool -eq "php") {
        $version = & "php" --version 2>$null
        if ($LASTEXITCODE -eq 0 -and $version) {
            $firstLine = ($version -split "`n")[0]
            Write-Output "[PASS] php version: $firstLine"
            $passCount++
        } else {
            Write-Output "[FAIL] php is not installed."
            $failCount++
            if ($Install) {
                Write-Output "Installing php via winget..."
                winget install PHP.PHP 2>$null
                if ($LASTEXITCODE -eq 0) {
                    Write-Output "[INSTALLED] php installed successfully."
                } else {
                    Write-Output "[ERROR] Failed to install php."
                }
            }
        }
        continue
    }

    if ($tool -eq "python") {
        $version = & "python" --version 2>$null
        if ($LASTEXITCODE -eq 0 -and $version) {
            Write-Output "[PASS] python version: $version"
            $passCount++
        } else {
            $version = & "python3" --version 2>$null
            if ($LASTEXITCODE -eq 0 -and $version) {
                Write-Output "[PASS] python version: $version"
                $passCount++
            } else {
                Write-Output "[FAIL] python is not installed."
                $failCount++
                if ($Install) {
                    Write-Output "Installing python via winget..."
                    winget install Python.Python.3 2>$null
                    if ($LASTEXITCODE -eq 0) {
                        Write-Output "[INSTALLED] python installed successfully."
                    } else {
                        Write-Output "[ERROR] Failed to install python."
                    }
                }
            }
        }
        continue
    }

    if ($tool -eq "uv") {
        $version = & "uv" --version 2>$null
        if ($LASTEXITCODE -eq 0 -and $version) {
            Write-Output "[PASS] uv version: $version"
            $passCount++
        } else {
            Write-Output "[FAIL] uv is not installed."
            $failCount++
            if ($Install) {
                Write-Output "Installing uv via pip..."
                pip install uv 2>$null
                if ($LASTEXITCODE -eq 0) {
                    Write-Output "[INSTALLED] uv installed successfully."
                } else {
                    Write-Output "[ERROR] Failed to install uv."
                }
            }
        }
        continue
    }

    if ($tool -eq "composer") {
        $version = & "composer" --version 2>$null
        if ($LASTEXITCODE -eq 0 -and $version) {
            Write-Output "[PASS] composer version: $version"
            $passCount++
        } else {
            Write-Output "[FAIL] composer is not installed."
            $failCount++
            if ($Install) {
                Write-Output "Installing composer via winget..."
                winget install Composer.Composer 2>$null
                if ($LASTEXITCODE -eq 0) {
                    Write-Output "[INSTALLED] composer installed successfully."
                } else {
                    Write-Output "[ERROR] Failed to install composer."
                }
            }
        }
        continue
    }
}

Write-Output ""
Write-Output "=== Summary ==="
Write-Output "Passed: $passCount"
Write-Output "Failed: $failCount"
if ($failCount -gt 0) {
    Write-Output "Some tools are missing. Run with -Install flag to attempt automatic installation."
}
