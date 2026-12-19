<?php 
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/settings.php';
if (!function_exists('activeHeaderSetting')) {
    function activeHeaderSetting($conn, $key)
    {
        $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ? AND is_active = 1 LIMIT 1");
        if (!$stmt) {
            return '';
        }

        $stmt->bind_param('s', $key);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ? trim((string) $row['setting_value']) : '';
    }
}
$headertagline = activeHeaderSetting($conn, 'header_tagline');
$headertitle = activeHeaderSetting($conn, 'header_title');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="South India Journal of Economic Policy and Development">
    <title>South India Journal of Economic Policy and Development</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        :root{--navy:#123b5d;--gold:#d9a441;--light:#f4f7fa}body{font-family:Segoe UI,Tahoma,sans-serif;color:#263746} .topbar{background:#092d48;color:#fff;font-size:.86rem}.topbar a{color:#fff;text-decoration:none}.header-wrap{background:#fff;border-bottom:4px solid var(--gold)}.brand-logo{width:76px;height:76px;border-radius:50%;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.35rem;border:3px solid var(--gold)}.site-title{color:var(--navy);font-family:Georgia,serif;font-weight:700}.ticker{background:#eef3f7;border-left:5px solid var(--gold)}.ticker-label{background:var(--navy);color:#fff}.hero{background:linear-gradient(rgba(9,45,72,.82),rgba(9,45,72,.82)),url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80') center/cover;color:#fff;min-height:390px}.hero h1{font-family:Georgia,serif}.nav-link{font-weight:600;color:#fff!important}.navbar{background:var(--navy)}.section-title{color:var(--navy);border-bottom:3px solid var(--gold);display:inline-block;padding-bottom:.35rem}.card{border:none;box-shadow:0 4px 18px rgba(0,0,0,.08)}.news-date{color:#a36d00;font-size:.82rem}.contact-box{background:var(--navy);color:#fff}.form-control:focus{border-color:var(--gold);box-shadow:0 0 0 .2rem rgba(217,164,65,.25)}footer{background:#092d48;color:#fff}.social a{color:#fff;margin-right:14px;font-size:1.25rem}.marquee-cell{overflow:hidden}.marquee{display:inline-block;white-space:nowrap;animation:scroll 25s linear infinite}@keyframes scroll{from{transform:translateX(100%)}to{transform:translateX(-100%)}}@media(max-width:767px){.marquee{animation-duration:18s}.hero{min-height:330px}.brand-logo{width:60px;height:60px}.site-title{font-size:1.25rem}}
    </style>
</head>
<body>
<?php include "topbar.php"; ?>
    <header class="header-wrap py-3">
        <div class="container d-flex align-items-center gap-3">
            <div class="brand-logo flex-shrink-0"><?php if ($headertitle !== ''): ?>
                <span>                    
                    <?= htmlspecialchars($headertitle, ENT_QUOTES, 'UTF-8') ?>
                </span>
            <?php endif; ?></div>
            <div>
                <h1 class="site-title h3 mb-1">South India Journal of Economic Policy and Development</h1>
                <p class="mb-0 text-muted">
            <?php if ($headertagline !== ''): ?>
                <span>                    
                    <?= htmlspecialchars($headertagline, ENT_QUOTES, 'UTF-8') ?>
                </span>
            <?php endif; ?>        
            </p>
            </div>
        </div>
    </header>