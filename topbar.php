<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/settings.php';

function activeTopbarSetting($conn, $key)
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

$topbarEmail = activeTopbarSetting($conn, 'topbar_email');
$topbarPhone = activeTopbarSetting($conn, 'topbar_phone');
$topbarfacebook = activeTopbarSetting($conn, 'topbar_facebook');
$topbarinstagram = activeTopbarSetting($conn, 'topbar_instagram');
$topbartwitter = activeTopbarSetting($conn, 'topbar_twitter');
$topbarlinkedin = activeTopbarSetting($conn, 'topbar_linkedin');
$topbaryoutube = activeTopbarSetting($conn, 'topbar_youtube');
$phoneHref   = preg_replace('/[^+\d]/', '', $topbarPhone);
?>
<div class="topbar py-2">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <?php if ($topbarEmail !== ''): ?>
                <span>
                    <i class="fa fa-envelope-o me-2" aria-hidden="true"></i>
                    <a href="mailto:<?= htmlspecialchars($topbarEmail, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($topbarEmail, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </span>
            <?php endif; ?>

            <?php if ($topbarPhone !== ''): ?>
                <span>
                    <i class="fa fa-phone me-1" aria-hidden="true"></i>
                    <a href="tel:<?= htmlspecialchars($phoneHref, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($topbarPhone, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </span>
            <?php endif; ?>
            <?php if ($topbarfacebook !== ''): ?>
                <span>
                    <i class="fa fa-facebook me-1" aria-hidden="true"></i>
                    <a href="<?= htmlspecialchars($topbarfacebook, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                        Facebook
                    </a>
                </span>
            <?php endif; ?>
            <?php if ($topbarinstagram !== ''): ?>
                <span>
                    <i class="fa fa-instagram me-1" aria-hidden="true"></i>
                    <a href="<?= htmlspecialchars($topbarinstagram, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                        Instagram
                    </a>
                </span>
            <?php endif; ?>
            <?php if ($topbartwitter !== ''): ?>
                <span>
                    <i class="fa fa-twitter me-1" aria-hidden="true"></i>
                    <a href="<?= htmlspecialchars($topbartwitter, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                        Twitter
                    </a>
                </span>
            <?php endif; ?>
            <?php if ($topbarlinkedin !== ''): ?>
                <span>
                    <i class="fa fa-linkedin me-1" aria-hidden="true"></i>
                    <a href="<?= htmlspecialchars($topbarlinkedin, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                        LinkedIn
                    </a>
                </span>
            <?php endif; ?>
            <?php if ($topbaryoutube !== ''): ?>
                <span>
                    <i class="fa fa-youtube-play me-1" aria-hidden="true"></i>
                    <a href="<?= htmlspecialchars($topbaryoutube, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                        YouTube
                    </a>
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>