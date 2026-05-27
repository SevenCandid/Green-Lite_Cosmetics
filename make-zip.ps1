$source = 'c:\Users\DELL\Green-Lite_Cosmetics'
$dest   = 'c:\Users\DELL\green-lite-hostinger.zip'

# Remove old zip if exists
if (Test-Path $dest) { Remove-Item $dest -Force }

# Excluded top-level items (files & folders)
$excludeNames = @('Dockerfile', 'docker-compose.yml', 'database_export.sql', 'sql', '.git')

# Collect all files, skipping excluded top-level paths
$files = Get-ChildItem -Path $source -Recurse -File | Where-Object {
    $rel      = $_.FullName.Substring($source.Length + 1)
    $topLevel = $rel.Split('\')[0]
    $topLevel -notin $excludeNames
}

# Create zip using .NET
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [System.IO.Compression.ZipFile]::Open($dest, 'Create')

foreach ($file in $files) {
    $entryName = $file.FullName.Substring($source.Length + 1).Replace('\','/')
    [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $file.FullName, $entryName) | Out-Null
}

$zip.Dispose()

$sizeBytes = (Get-Item $dest).Length
$sizeMB    = [math]::Round($sizeBytes / 1MB, 2)
$count     = $files.Count

Write-Host "SUCCESS: ZIP created at $dest"
Write-Host "Size   : $sizeMB MB"
Write-Host "Files  : $count files packaged"
