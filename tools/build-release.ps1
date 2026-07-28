[CmdletBinding()]
param()

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$release = Join-Path $root 'release'
$version = '1.0.7'

$packages = @(
    @{
        Name = 'benson-mukandiwa'
        Source = Join-Path $root 'theme\benson-mukandiwa'
        Required = 'style.css'
    },
    @{
        Name = 'benson-mukandiwa-child'
        Source = Join-Path $root 'child-theme\benson-mukandiwa-child'
        Required = 'style.css'
    },
    @{
        Name = 'bm-core'
        Source = Join-Path $root 'plugin\bm-core'
        Required = 'bm-core.php'
    }
)

if (Test-Path -LiteralPath $release) {
    $resolvedRoot = [System.IO.Path]::GetFullPath($root).TrimEnd('\') + '\'
    $resolvedRelease = [System.IO.Path]::GetFullPath($release).TrimEnd('\') + '\'
    if (-not $resolvedRelease.StartsWith($resolvedRoot, [System.StringComparison]::OrdinalIgnoreCase)) {
        throw 'Refusing to clean a release directory outside the repository.'
    }
    Remove-Item -LiteralPath $release -Recurse -Force
}

New-Item -ItemType Directory -Path $release | Out-Null
$stage = Join-Path $release '.stage'
New-Item -ItemType Directory -Path $stage | Out-Null

try {
    foreach ($package in $packages) {
        $componentRoot = Join-Path $stage $package.Name
        Copy-Item -LiteralPath $package.Source -Destination $componentRoot -Recurse

        Get-ChildItem -LiteralPath $componentRoot -Recurse -Force |
            Where-Object { $_.Name -in @('.DS_Store', 'Thumbs.db', '.gitkeep') } |
            Remove-Item -Force

        $requiredPath = Join-Path $componentRoot $package.Required
        if (-not (Test-Path -LiteralPath $requiredPath -PathType Leaf)) {
            throw "Package $($package.Name) is missing $($package.Required)."
        }

        Add-Type -AssemblyName System.IO.Compression.FileSystem
        Add-Type -AssemblyName System.IO.Compression

        $zip = Join-Path $release "$($package.Name)-$version.zip"
        $archive = [System.IO.Compression.ZipFile]::Open(
            $zip,
            [System.IO.Compression.ZipArchiveMode]::Create
        )
        try {
            Get-ChildItem -LiteralPath $componentRoot -Recurse -File |
                ForEach-Object {
                    $relativePath = $_.FullName.Substring($componentRoot.Length).TrimStart('\', '/')
                    $entryName = ($package.Name + '/' + $relativePath.Replace('\', '/'))
                    [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
                        $archive,
                        $_.FullName,
                        $entryName,
                        [System.IO.Compression.CompressionLevel]::Optimal
                    ) | Out-Null
                }
        }
        finally {
            $archive.Dispose()
        }

        $archive = [System.IO.Compression.ZipFile]::OpenRead($zip)
        try {
            $expected = "$($package.Name)/$($package.Required)"
            $entries = $archive.Entries.FullName
            if ($entries -notcontains $expected) {
                throw "$([System.IO.Path]::GetFileName($zip)) has an invalid root; expected $expected."
            }
            if ($entries | Where-Object { $_.Contains('\') }) {
                throw "$([System.IO.Path]::GetFileName($zip)) contains non-portable backslash entry paths."
            }
        }
        finally {
            $archive.Dispose()
        }
    }
}
finally {
    if (Test-Path -LiteralPath $stage) {
        Remove-Item -LiteralPath $stage -Recurse -Force
    }
}

Copy-Item -LiteralPath (Join-Path $root 'docs\complete-installation-guide.md') `
    -Destination (Join-Path $release 'INSTALLATION.md')

$checksums = [ordered]@{}
Get-ChildItem -LiteralPath $release -Filter '*.zip' |
    Sort-Object Name |
    ForEach-Object {
        $checksums[$_.Name] = (Get-FileHash -LiteralPath $_.FullName -Algorithm SHA256).Hash.ToLowerInvariant()
    }

$checksums | ConvertTo-Json |
    Set-Content -LiteralPath (Join-Path $release 'checksums.json') -Encoding UTF8

Write-Host "Release $version built successfully:"
Get-ChildItem -LiteralPath $release |
    Select-Object Name, Length |
    Format-Table -AutoSize
