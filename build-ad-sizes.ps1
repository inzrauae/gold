param([Parameter(Mandatory=$true)][string]$SourceDirectory)
Add-Type -AssemblyName System.Drawing
$outputDirectory = Join-Path $PSScriptRoot 'public_html/assets/ads'
New-Item -ItemType Directory -Force -Path $outputDirectory | Out-Null
$jobs = @(
    @('pos-leaderboard', 'exec-12854c6d-934a-4ccd-995c-a0a0cfa789f5.png', 728, 90, '#002719'),
    @('pos-mobile', 'exec-aa3e62dd-1b63-444a-ae59-75f98f469400.png', 320, 100, '#002719'),
    @('attendance-skyscraper', 'exec-cce66c88-6923-4967-a745-ce66a10cfc52.png', 160, 600, '#031d3c'),
    @('sms-rectangle', 'exec-e3a67972-f874-44a0-9655-5a44d6ee76f7.png', 300, 250, '#512284'),
    @('seo-rectangle', 'exec-f9222715-6e28-416a-8901-9fd4e79f6e57.png', 300, 250, '#71321d')
)
foreach ($job in $jobs) {
    $source = [Drawing.Image]::FromFile((Join-Path $SourceDirectory $job[1]))
    $bitmap = New-Object Drawing.Bitmap([int]$job[2], [int]$job[3])
    $graphics = [Drawing.Graphics]::FromImage($bitmap)
    $graphics.Clear([Drawing.ColorTranslator]::FromHtml($job[4]))
    $graphics.InterpolationMode = [Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $graphics.TextRenderingHint = [Drawing.Text.TextRenderingHint]::AntiAliasGridFit
    if ($job[0] -eq 'pos-leaderboard') {
        # Reflow the wide creative without squeezing its text or product artwork.
        $graphics.DrawImage($source, [Drawing.Rectangle]::new(458, 0, 270, 90))
        $brandFont = New-Object Drawing.Font('Arial', 12, [Drawing.FontStyle]::Bold)
        $headlineFont = New-Object Drawing.Font('Arial', 18, [Drawing.FontStyle]::Bold)
        $detailFont = New-Object Drawing.Font('Arial', 9)
        $goldBrush = New-Object Drawing.SolidBrush([Drawing.ColorTranslator]::FromHtml('#f6d675'))
        $graphics.DrawString('possystem.lk', $brandFont, [Drawing.Brushes]::White, 16, 8)
        $graphics.DrawString('SMARTER SALES START HERE.', $headlineFont, $goldBrush, 14, 29)
        $graphics.DrawString('Billing. Stock. Sales.   Explore POS solutions >', $detailFont, [Drawing.Brushes]::White, 16, 66)
        $brandFont.Dispose(); $headlineFont.Dispose(); $detailFont.Dispose(); $goldBrush.Dispose()
    } else {
        $ratio = [Math]::Min($job[2] / $source.Width, $job[3] / $source.Height)
        $scaledWidth = [int][Math]::Round($source.Width * $ratio)
        $scaledHeight = [int][Math]::Round($source.Height * $ratio)
        $graphics.DrawImage($source, [Drawing.Rectangle]::new([int](($job[2] - $scaledWidth) / 2), [int](($job[3] - $scaledHeight) / 2), $scaledWidth, $scaledHeight))
    }
    $bitmap.Save((Join-Path $outputDirectory ($job[0] + '.png')), [Drawing.Imaging.ImageFormat]::Png)
    $graphics.Dispose(); $bitmap.Dispose(); $source.Dispose()
    Write-Output ($job[0] + ': ' + $job[2] + 'x' + $job[3])
}
