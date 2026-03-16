# تشغيل خادم Laravel — عدّل مسار PHP حسب تثبيتك
# إذا استخدمت Laragon أو XAMPP، ضع المسار الصحيح أدناه

$phpPaths = @(
    "C:\laragon\bin\php\php-8.2.0-Win32-vs16-x64\php.exe",
    "C:\laragon\bin\php\php-8.3.0-Win32-vs16-x64\php.exe",
    "C:\xampp\php\php.exe",
    "C:\wamp64\bin\php\php8.2.0\php.exe",
    "php"  # إذا كان مضافاً إلى PATH
)

$phpExe = $null
foreach ($path in $phpPaths) {
    if ($path -eq "php") {
        try {
            $null = Get-Command php -ErrorAction Stop
            $phpExe = "php"
            break
        } catch {}
    } elseif (Test-Path $path) {
        $phpExe = $path
        break
    }
}

if (-not $phpExe) {
    Write-Host "لم يتم العثور على PHP. راجع ملف SETUP-PHP.md لتثبيت PHP أو إضافته إلى PATH." -ForegroundColor Red
    exit 1
}

Set-Location $PSScriptRoot
Write-Host "تشغيل الخادم باستخدام: $phpExe" -ForegroundColor Green
& $phpExe artisan serve
