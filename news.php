
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/settings.php';

if (!function_exists('activeNewsSetting')) {
    function activeNewsSetting($conn, $key)
    {
        $stmt = $conn->prepare("
            SELECT setting_value
            FROM site_settings
            WHERE setting_key = ?
            AND is_active = 1
            LIMIT 1
        ");

        if (!$stmt) {
            return '';
        }

        $stmt->bind_param('s', $key);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        $stmt->close();

        return $row ? trim((string)$row['setting_value']) : '';
    }
}

/* Fetch news */
$newsItems = [];

for ($i = 1; $i <= 5; $i++) {
    $news = activeNewsSetting($conn, 'news_line' . $i);

    if ($news !== '') {
        $newsItems[] = $news;
    }
}
?>

<?php if (!empty($newsItems)): ?>
<div class="ticker py-2">
    <div class="container d-flex align-items-center px-0">
        <!-- NEWS LABEL -->
        <div class="ticker-label bg-info px-3 py-2 fw-bold flex-shrink-0">
            <i class="fa fa-newspaper-o me-2"></i>
            <i class="fa fa-bell me-2"></i>
            News & Notifications:
        </div>
        <!-- NEWS CONTENT -->
        <div class="marquee-cell">
            <div class="ticker-track">
                <?php foreach ($newsItems as $news): ?>
                    <span class="ticker-item">
                        <i class="fa fa-angle-double-right me-2"></i>
                        <?= htmlspecialchars($news, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endforeach; ?>
                <!-- Duplicate content for continuous scrolling -->
                <?php foreach ($newsItems as $news): ?>
                    
                    <span class="ticker-item" aria-hidden="true">
                        <i class="fa fa-angle-double-right me-2"></i>
                        <?= htmlspecialchars($news, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endforeach; ?>
           </div>
        </div>
    </div>
</div>
<?php endif; ?>
<style>
/* Ticker background */
.ticker {
   background: #172a3a;
    color: #ffffff;
    border-bottom: 2px solid #c5a15a;
    overflow: hidden;
}

/* Fixed news label */
.ticker-label {
    background: #c5a15a;
   color: #172a3a;
    font-size: 14px;
    z-index: 2;
    position: relative;
}

/* Scrolling area */
.marquee-cell {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    white-space: nowrap;
}

/* Scrolling track */
.ticker-track {
    display: flex;
    width: max-content;
    align-items: center;
    animation: newsScroll 40s linear infinite;
}

/* Individual news */
.ticker-item {
    display: inline-flex;
    align-items: center;
    padding: 0 30px;
    font-size: 14px;
    color: #ffffff;
}

/* News icon */
.ticker-item i {
    color: #e1c47f;
}

/* Continuous animation */
@keyframes newsScroll {

    0% {
        transform: translateX(0);
    }

    100% {
        transform: translateX(-50%);
    }

}

/* Pause when mouse hovers */
.marquee-cell:hover .ticker-track {
    animation-play-state: paused;
}

/* Mobile */
@media (max-width: 576px) {

    .ticker-label {
        font-size: 11px;
        padding: 8px !important;
    }

    .ticker-item {
        font-size: 12px;
        padding: 0 15px;
    }

}

</style>
