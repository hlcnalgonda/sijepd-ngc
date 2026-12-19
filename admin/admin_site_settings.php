<?php
require_once __DIR__ . '/../config.php';

function sh(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$allowedGroups = ['topbar','header', 'navbar', 'news', 'hero', 'footer', 'indexing'];
$allowedTypes  = ['text', 'textarea', 'image', 'color', 'url', 'number'];

$message = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $id           = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $settingGroup = trim($_POST['setting_group'] ?? 'topbar');
        $settingKey   = trim($_POST['setting_key'] ?? '');
        $fieldType    = in_array($_POST['field_type'] ?? 'text', $allowedTypes, true) ? $_POST['field_type'] : 'text';
        $settingValue = $fieldType === 'url'
            ? trim($_POST['setting_url'] ?? '')
            : ($_POST['setting_value'] ?? '');
        $label        = trim($_POST['label'] ?? '');
        $sortOrder    = (int)($_POST['sort_order'] ?? 0);

        if ($settingGroup === '' || $settingKey === '' || $label === '') {
            $error = 'Group, Key, and Label are required.';
        } else {
            if ($action === 'create') {
                $stmt = $conn->prepare(
                    "INSERT INTO site_settings (setting_group, setting_key, setting_value, field_type, label, sort_order)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                 $stmt->bind_param('sssssi', $settingGroup, $settingKey, $settingValue, $fieldType, $label, $sortOrder);
                if ($stmt->execute()) {
                    header('Location: admin_site_settings.php?msg=created');
                    exit;
                }
                $error = 'Create failed (key may already exist): ' . $conn->error;
                $stmt->close();
            } else {
                $stmt = $conn->prepare(
                    "UPDATE site_settings
                     SET setting_group = ?, setting_key = ?, setting_value = ?, field_type = ?, label = ?, sort_order = ?
                     WHERE id = ?"
                );
                if ($stmt === false) {
                    $error = 'Update failed: ' . $conn->error;
                } else {
                    $stmt->bind_param('sssssii', $settingGroup, $settingKey, $settingValue, $fieldType, $label, $sortOrder, $id);
                }
                if ($stmt !== false && $stmt->execute()) {
                    header('Location: admin_site_settings.php?msg=updated');
                    exit;
                }
                if ($stmt !== false) {
                    $error = 'Update failed: ' . $stmt->error;
                    $stmt->close();
                }
            }
        }
    } elseif ($action === 'quick_save') {
        $id           = (int)($_POST['id'] ?? 0);
        $settingValue = $_POST['setting_value'] ?? '';
        $sortOrder    = (int)($_POST['sort_order'] ?? 0);
        $filterGroup  = $_POST['filter_group'] ?? '';

        if ($id > 0) {
            $stmt = $conn->prepare(
                "UPDATE site_settings SET setting_value = ?, sort_order = ? WHERE id = ?"
            );
            $stmt->bind_param('sii', $settingValue, $sortOrder, $id);
            $saved = $stmt->execute();
            $stmt->close();
            if ($saved) {
                $qs = $filterGroup !== '' ? '&group=' . urlencode($filterGroup) : '';
                header('Location: admin_site_settings.php?saved=' . $id . $qs);
                exit;
            }
            $error = 'Setting update failed: ' . $conn->error;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM site_settings WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            header('Location: admin_site_settings.php?msg=deleted');
            exit;
        }
    } elseif ($action === 'toggle_active') {
        $id = (int)($_POST['id'] ?? 0);
        $filterGroup = $_POST['filter_group'] ?? '';
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE site_settings SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
            if ($stmt === false) {
                $error = 'Status update failed: ' . $conn->error;
            } else {
                $stmt->bind_param('i', $id);
                if ($stmt->execute()) {
                    $stmt->close();
                    $qs = $filterGroup !== '' ? '&group=' . urlencode($filterGroup) : '';
                    header('Location: admin_site_settings.php?msg=status_updated' . $qs);
                    exit;
                }
                $error = 'Status update failed: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

$flashMap = [
    'created' => 'Setting added.',
    'updated' => 'Setting updated.',
    'deleted' => 'Setting deleted.',
    'status_updated' => 'Setting status updated.',
];
if (isset($_GET['msg'], $flashMap[$_GET['msg']])) {
    $message = $flashMap[$_GET['msg']];
}

// Edit item
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    if ($editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM site_settings WHERE id = ?");
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $editItem = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    }
}

// Filter by group
$activeGroup = $_GET['group'] ?? '';
$savedId = (int)($_GET['saved'] ?? 0);
if ($activeGroup !== '' && in_array($activeGroup, $allowedGroups, true)) {
    $stmt = $conn->prepare(
        "SELECT * FROM site_settings WHERE setting_group = ? ORDER BY sort_order ASC, id ASC"
    );
    $stmt->bind_param('s', $activeGroup);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $activeGroup = '';
    $res = $conn->query(
        "SELECT * FROM site_settings ORDER BY FIELD(setting_group, 'topbar', 'navbar', 'hero', 'footer', 'indexing'), sort_order ASC, id ASC"
    );
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Website Settings - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Site Settings Manager (<code>site_settings</code>)</h1>
        <div class="btn-group btn-group-sm">
            <a href="admin_site_settings.php" class="btn <?= $activeGroup === '' ? 'btn-dark' : 'btn-outline-dark' ?>">All</a>
            <?php foreach ($allowedGroups as $grp): ?>
                <a href="admin_site_settings.php?group=<?= urlencode($grp) ?>" class="btn <?= $activeGroup === $grp ? 'btn-dark' : 'btn-outline-dark' ?>">
                    <?= sh(ucfirst($grp)) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= sh($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= sh($error) ?></div>
    <?php endif; ?>

    <!-- Create / Full Edit Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">
            <?= $editItem ? 'Edit Setting #' . (int)$editItem['id'] : 'Add New Setting' ?>
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>">
                <?php endif; ?>

                <div class="col-md-2">
                    <label class="form-label">Group</label>
                    <select name="setting_group" class="form-select" required>
                        <?php $curGroup = $editItem['setting_group'] ?? ($activeGroup ?: 'topbar'); ?>
                        <?php foreach ($allowedGroups as $grp): ?>
                            <option value="<?= sh($grp) ?>" <?= $curGroup === $grp ? 'selected' : '' ?>><?= sh($grp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Key (unique)</label>
                    <input type="text" name="setting_key" class="form-control" required value="<?= sh($editItem['setting_key'] ?? '') ?>" placeholder="topbar_phone">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Label</label>
                    <input type="text" name="label" class="form-control" required value="<?= sh($editItem['label'] ?? '') ?>" placeholder="Topbar Phone">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Field Type</label>
                    <select name="field_type" id="fieldTypeSelect" class="form-select">
                        <?php $curType = $editItem['field_type'] ?? 'text'; ?>
                        <?php foreach ($allowedTypes as $ft): ?>
                            <option value="<?= sh($ft) ?>" <?= $curType === $ft ? 'selected' : '' ?>><?= sh($ft) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12" id="urlInputGroup" style="display: <?= ($editItem['field_type'] ?? '') === 'url' ? 'block' : 'none' ?>;">
                    <label class="form-label">URL Link</label>
                    <input type="url" name="setting_url" class="form-control" value="<?= sh($editItem['url'] ?? '') ?>" placeholder="https://example.com">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? 0) ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Value</label>
                    <textarea name="setting_value" rows="2" class="form-control" placeholder="e.g. +91-9555269393 or info@sijepd.com"><?= sh($editItem['setting_value'] ?? '') ?></textarea>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <?php if ($editItem): ?>
                        <a href="admin_site_settings.php" class="btn btn-outline-secondary">Cancel</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary">
                        <?= $editItem ? 'Save Setting' : 'Add Setting' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Settings Table (with quick inline value edit) -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Group</th>
                        <th>Key / Label</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th style="min-width: 280px;">Value (Quick Save)</th>
                        <th style="width: 85px;">Order</th>
                        <th class="text-end" style="width: 175px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <?php $formId = 'qf_' . (int)$r['id']; ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= sh($r['setting_group']) ?></span></td>
                        <td>
                            <div class="fw-semibold"><?= sh($r['label']) ?></div>
                            <small class="text-muted"><code><?= sh($r['setting_key']) ?></code></small>
                        </td>
                        <td><code><?= sh($r['field_type']) ?></code></td>
                        <td>
                            <span class="badge <?= !empty($r['is_active']) ? 'bg-success' : 'bg-secondary' ?>">
                                <?= !empty($r['is_active']) ? 'Active' : 'Hidden' ?>
                            </span>
                        </td>
                        <td>
                            <form id="<?= $formId ?>" method="post" class="d-flex gap-1">
                                <input type="hidden" name="action" value="quick_save">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="filter_group" value="<?= sh($activeGroup) ?>">
                                <?php if ($r['field_type'] === 'color'): ?>
                                    <input type="color" name="setting_value" class="form-control form-control-color" value="<?= sh($r['setting_value'] ?: '#000000') ?>">
                                <?php elseif ($r['field_type'] === 'number'): ?>
                                    <input type="number" name="setting_value" class="form-control form-control-sm" value="<?= sh($r['setting_value'] ?? '') ?>">
                                <?php else: ?>
                                    <input type="text" name="setting_value" class="form-control form-control-sm" value="<?= sh($r['setting_value'] ?? '') ?>">
                                <?php endif; ?>
                            </form>
                        </td>
                        <td>
                            <input type="number" form="<?= $formId ?>" name="sort_order" class="form-control form-control-sm" value="<?= (int)$r['sort_order'] ?>">
                        </td>
                        <td class="text-end text-nowrap">
                            <form method="post" class="d-inline">
                                <input type="hidden" name="action" value="toggle_active">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="filter_group" value="<?= sh($activeGroup) ?>">
                                <button type="submit" class="btn btn-sm <?= !empty($r['is_active']) ? 'btn-outline-secondary' : 'btn-outline-success' ?>">
                                    <?= !empty($r['is_active']) ? 'Hide' : 'Active' ?>
                                </button>
                            </form>    
                                                    
                            <button type="submit" form="<?= $formId ?>" class="btn btn-sm btn-success">Save</button>
                            <?php if ($savedId === (int)$r['id']): ?>
                                <span class="text-success fw-bold" role="status" aria-label="Saved successfully">&#10004;</span>
                            <?php endif; ?>
                            <a href="admin_site_settings.php?edit=<?= (int)$r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this setting?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Del</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const fieldTypeSelect = document.getElementById('fieldTypeSelect');
const urlInputGroup = document.getElementById('urlInputGroup');
fieldTypeSelect.addEventListener('change', function () {
    urlInputGroup.style.display = this.value === 'url' ? 'block' : 'none';
});
</script>
</body>
</html>