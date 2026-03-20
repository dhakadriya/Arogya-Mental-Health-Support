# Deployment Script for Arogya
# Run this script in PowerShell

$source = "C:\project\Arogya"
$destination = "C:\xampp1\htdocs\Arogya"

Write-Host "Deploying Arogya to XAMPP..." -ForegroundColor Cyan

# Check if destination exists
if (!(Test-Path -Path $destination)) {
    New-Item -ItemType Directory -Force -Path $destination | Out-Null
    Write-Host "Created destination directory." -ForegroundColor Green
}

# Copy files
Copy-Item -Path "$source\*" -Destination $destination -Recurse -Force

Write-Host "Files copied successfully!" -ForegroundColor Green
Write-Host "----------------------------------------"
Write-Host "Deployment Complete."
Write-Host "Access your site at: http://localhost:8080/Arogya/"
Write-Host "Ensure XAMPP Apache and MySQL (Port 3307) are running."
Read-Host -Prompt "Press Enter to exit"
