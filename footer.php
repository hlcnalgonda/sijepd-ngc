<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/settings.php';

if (!function_exists('activeFooterSetting')) {
    function activeFooterSetting(mysqli $conn, string $key): string
    {
        $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ? AND is_active = 1 LIMIT 1");
        if (!$stmt) {
            return '';
        }
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return $row ? trim((string) $row['setting_value']) : '';
    }
}

if (!function_exists('footerEsc')) {
    function footerEsc($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$copyright = activeFooterSetting($conn, 'footer_copyright');

if ($copyright === '') {
    $copyright = 'SIJEPD © ' . date('Y') . '. All rights reserved.';
}

$topFooterItems = [];
$navResult = $conn->query("
    SELECT id, title, url, target, sort_order
    FROM navbar_items
    WHERE is_active = 1 AND is_utility = 0 AND parent_id IS NULL
    ORDER BY sort_order ASC, id ASC
");
if ($navResult) {
    while ($row = $navResult->fetch_assoc()) {
        $topFooterItems[] = $row;
    }
    $navResult->free();
}

$half = (int) ceil(count($topFooterItems) / 2);
$chunks = $half > 0 ? array_chunk($topFooterItems, $half) : [[], []];
$colOneItems = $chunks[0] ?? [];
$colTwoItems = $chunks[1] ?? [];

?>
<footer class="sijepd-classic-footer pt-5 pb-3" style="background:#172a3a;color:#d8dce0;border-top:4px double #c5a15a;">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4 col-md-6">
                <h2 class="h4 text-white"><i class="fa fa-landmark text-warning me-2"></i>SIJEPD</h2>
                <p class="mb-0">South India Journal of Economic Policy and Development promotes scholarly research and policy dialogue for inclusive, sustainable growth.</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3 class="h6 text-white">Journal &amp; Policies</h3>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($colOneItems as $item): ?>
                        <?php $target = ($item['target'] === '_blank') ? '_blank' : '_self'; ?>
                        <li class="mb-1">
                            <a href="<?= footerEsc($item['url']) ?>" target="<?= $target ?>"<?= $target === '_blank' ? ' rel="noopener noreferrer"' : '' ?> style="color:#e1c47f;text-decoration:none;">
                                <i class="fa fa-angle-right me-2"></i><?= footerEsc($item['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3 class="h6 text-white">Authors &amp; Archive</h3>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($colTwoItems as $item): ?>
                        <?php $target = ($item['target'] === '_blank') ? '_blank' : '_self'; ?>
                        <li class="mb-1">
                            <a href="<?= footerEsc($item['url']) ?>" target="<?= $target ?>"<?= $target === '_blank' ? ' rel="noopener noreferrer"' : '' ?> style="color:#e1c47f;text-decoration:none;">
                                <i class="fa fa-angle-right me-2"></i><?= footerEsc($item['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h3 class="h6 text-white">Connect</h3>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#" aria-label="Facebook" style="color:#e1c47f;"><i class="fa fa-facebook"></i></a>
                    <a href="#" aria-label="Twitter" style="color:#e1c47f;"><i class="fa fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn" style="color:#e1c47f;"><i class="fa fa-linkedin"></i></a>
                    <a href="#" aria-label="YouTube" style="color:#e1c47f;"><i class="fa fa-youtube-play"></i></a>
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between small pt-3" style="color:#bdc3c7;border-top:1px solid rgba(255,255,255,.18);">
            <span><?= footerEsc($copyright) ?></span>
            <span>Designed by <a href="https://www.srisoultech.com" style="color:#bdc3c7;text-decoration:underline;">www.srisoultech.com</a></span>
        </div>
    </div>
</footer>