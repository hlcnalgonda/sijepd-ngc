<?php
require_once __DIR__ . '/config.php';

$sql = "SELECT id, parent_id, title, url, target, sort_order
        FROM navbar_items
        WHERE is_active = 1 AND is_utility = 0
        ORDER BY parent_id IS NOT NULL, sort_order ASC, id ASC";

$result = $conn->query($sql);

$topItems = [];
$childrenByParent = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($row['parent_id'] === null) {
            $topItems[] = $row;
        } else {
            $childrenByParent[(int)$row['parent_id']][] = $row;
        }
    }
    $result->free();
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav">
                <?php foreach ($topItems as $item): ?>
                    <?php
                    $itemId = (int)$item['id'];
                    $children = $childrenByParent[$itemId] ?? [];
                    $hasDropdown = !empty($children);
                    $dropdownId = 'navDropdown' . $itemId;
                    $target = ($item['target'] === '_blank') ? '_blank' : '_self';
                    $rel = ($target === '_blank') ? ' rel="noopener noreferrer"' : '';
                    ?>
                    <?php if ($hasDropdown): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link px-3 dropdown-toggle" href="<?= h($item['url']) ?>" id="<?= h($dropdownId) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?= h($item['title']) ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="<?= h($dropdownId) ?>">
                                <?php foreach ($children as $child): ?>
                                    <?php
                                    $childTarget = ($child['target'] === '_blank') ? '_blank' : '_self';
                                    $childRel = ($childTarget === '_blank') ? ' rel="noopener noreferrer"' : '';
                                    ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= h($child['url']) ?>" target="<?= h($childTarget) ?>"<?= $childRel ?>>
                                            <?= h($child['title']) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link px-3" href="<?= h($item['url']) ?>" target="<?= h($target) ?>"<?= $rel ?>>
                                <?= h($item['title']) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>