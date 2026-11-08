# Lokálna MariaDB pripravená na tomto počítači. V Dockeri tento skript netreba.
$databaseServer = Join-Path $env:LOCALAPPDATA 'Programs/MariaDB/mariadb-11.4.13-winx64/bin/mariadbd.exe'
$databaseConfig = Join-Path $env:LOCALAPPDATA 'VAII/MariaDB/my.ini'

if (!(Test-Path $databaseServer) -or !(Test-Path $databaseConfig)) {
    Write-Error 'Lokalna MariaDB nie je pripravena. Pouzite postup s Dockerom v README.md.'
    exit 1
}

Write-Host 'Databaza: 127.0.0.1:3306 | Zastavenie: Ctrl+C'
& $databaseServer "--defaults-file=$databaseConfig" --bind-address=127.0.0.1 --console
