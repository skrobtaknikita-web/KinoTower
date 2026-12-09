$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
$ids = @(258687,447301,301,474,409424,4664634,341,535341,370,958722,1043758,979662,41519,1115098,977968,279102,195334,505851)
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
Add-Type -AssemblyName System.Drawing
for ($i=0; $i -lt $ids.Count; $i++) {
 $n=$i+1; $dest=Join-Path $PSScriptRoot "public\posters\$n.jpg"; $tmp="$dest.tmp"
 try {
 Invoke-WebRequest -UseBasicParsing -Uri "https://kinopoiskapiunofficial.tech/images/posters/kp/$($ids[$i]).jpg" -OutFile $tmp -TimeoutSec 25
 $img=[Drawing.Image]::FromFile($tmp)
 try { $img.Save($dest,[Drawing.Imaging.ImageFormat]::Jpeg) } finally { $img.Dispose() }
 Write-Host "OK $n" -ForegroundColor Green
 } catch { Write-Host "FAILED $n : $_" -ForegroundColor Red } finally { Remove-Item $tmp -ErrorAction SilentlyContinue }
}
