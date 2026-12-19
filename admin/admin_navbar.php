<?php
require_once __DIR__ . '/../config.php';

$message = '';
$error = '';

function nav_h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Fetch top-level parents for the dropdown selector
$parents = [];
$parentRes = $conn->query("SELECT id, title FROM navbar_items WHERE parent_id IS NULL ORDER BY sort_order ASC, id ASC");
if ($parentRes) {
    while ($p = $parentRes->fetch_assoc()) {
        $parents[] = $p;
    }
    $parentRes->free();
}

// Handle POST actions (Create, Update, Toggle, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $id         = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $parentRaw  = $_POST['parent_id'] ?? '';
        $parentId   = ($parentRaw === '' || $parentRaw === '0') ? null : (int)$parentRaw;
        $title      = trim($_POST['title'] ?? '');
        $url        = trim($_POST['url'] ?? '#');
        $target     = ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self';
        $sortOrder  = (int)($_POST['sort_order'] ?? 0);
        $isActive   = isset($_POST['is_active']) ? 1 : 0;
        $isUtility  = isset($_POST['is_utility']) ? 1 : 0;

        if ($title === '') {
            $error = 'Title is required.';
        } elseif ($action === 'update' && $id > 0 && $parentId === $id) {
            $error = 'An item cannot be its own parent.';
        } else {
            if ($action === 'create') {
                $stmt = $conn->prepare(
                    "INSERT INTO navbar_items (parent_id, title, url, target, sort_order, is_active, is_utility)
                     VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param('isssiii', $parentId, $title, $url, $target, $sortOrder, $isActive, $isUtility);
                if ($stmt->execute()) {
                    header('Location: admin_navbar.php?msg=created');
                    exit;
                }
                $error = 'Failed to create item: ' . $conn->error;
                $stmt->close();
            } else {
                $stmt = $conn->prepare(
                    "UPDATE navbar_items
                     SET parent_id = ?, title = ?, url = ?, target = ?, sort_order = ?, is_active = ?, is_utility = ?
                     WHERE id = ?"
                );
                $stmt->bind_param('isssiiii', $parentId, $title, $url, $target, $sortOrder, $isActive, $isUtility, $id);
                if ($stmt->execute()) {
                    header('Location: admin_navbar.php?msg=updated');
                    exit;
                }
                $error = 'Failed to update item: ' . $conn->error;
                $stmt->close();
            }
        }
    } elseif ($action === 'toggle_active') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE navbar_items SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            header('Location: admin_navbar.php?msg=toggled');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            // Foreign key ON DELETE CASCADE removes child dropdown items automatically
            $stmt = $conn->prepare("DELETE FROM navbar_items WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            header('Location: admin_navbar.php?msg=deleted');
            exit;
        }
    }
}

// Flash messages
$flashMap = [
    'created' => 'Navbar item added.',
    'updated' => 'Navbar item updated.',
    'toggled' => 'Visibility updated.',
    'deleted' => 'Navbar item deleted.',
];
if (isset($_GET['msg'], $flashMap[$_GET['msg']])) {
    $message = $flashMap[$_GET['msg']];
}

// Load item for editing
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    if ($editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM navbar_items WHERE id = ?");
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $res = $stmt->get_result();
        $editItem = $res->fetch_assoc() ?: null;
        $stmt->close();
    }
}

// Fetch all items ordered by utility, parent order, children
$sql = "SELECT
            c.id,
            c.parent_id,
            p.title AS parent_title,
            c.title,
            c.url,
            c.target,
            c.sort_order,
            c.is_active,
            c.is_utility
        FROM navbar_items c
        LEFT JOIN navbar_items p ON p.id = c.parent_id
        ORDER BY c.is_utility ASC, COALESCE(p.sort_order, c.sort_order) ASC, c.parent_id IS NOT NULL ASC, c.sort_order ASC, c.id ASC";
$itemsRes = $conn->query($sql);
$items = [];
if ($itemsRes) {
    while ($row = $itemsRes->fetch_assoc()) {
        $items[] = $row;
    }
    $itemsRes->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar / Menu Items - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Navbar Items Manager</h1>
        <a href="../index.php" class="btn btn-outline-secondary btn-sm">Preview Navbar</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= nav_h($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= nav_h($error) ?></div>
    <?php endif; ?>

    <!-- Create / Edit Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">
            <?= $editItem ? 'Edit Navbar Item #' . (int)$editItem['id'] : 'Add New Navbar Item' ?>
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>">
                <?php endif; ?>

                <div class="col-md-3">
                    <label class="form-label">Parent Menu</label>
                    <select name="parent_id" class="form-select">
                        <option value="">-- Top-Level Item --</option>
                        <?php foreach ($parents as $p): ?>
                            <?php
                            if ($editItem && (int)$p['id'] === (int)$editItem['id']) {
                                continue;
                            }
                            $selected = ($editItem && (int)$editItem['parent_id'] === (int)$p['id']) ? 'selected' : '';
                            ?>
                            <option value="<?= (int)$p['id'] ?>" <?= $selected ?>><?= nav_h($p['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required value="<?= nav_h($editItem['title'] ?? '') ?>" placeholder="e.g. Call for Papers">
                </div>

                <div class="col-md-3">
                    <label class="form-label">URL / Anchor</label>
                    <input type="text" name="url" class="form-control" required value="<?= nav_h($editItem['url'] ?? '#') ?>" placeholder="#call-for-papers or /page.php">
                </div>

                <div class="col-md-1">
                    <label class="form-label">Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? 0) ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Target</label>
                    <select name="target" class="form-select">
                        <option value="_self" <?= (($editItem['target'] ?? '_self') === '_self') ? 'selected' : '' ?>>Same Tab</option>
                        <option value="_blank" <?= (($editItem['target'] ?? '') === '_blank') ? 'selected' : '' ?>>New Tab</option>
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap align-items-center gap-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?= (!isset($editItem) || (int)$editItem['is_active'] === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active (Visible)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_utility" id="isUtility" <?= ((int)($editItem['is_utility'] ?? 0) === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isUtility">Utility Bar Item</label>
                    </div>
                    <div class="ms-auto d-flex gap-2">
                        <?php if ($editItem): ?>
                            <a href="admin_navbar.php" class="btn btn-outline-secondary">Cancel</a>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary">
                            <?= $editItem ? 'Save Changes' : 'Add Item' ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Items Table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Hierarchy</th>
                        <th>Title</th>
                        <th>URL</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $row): ?>
                    <?php $isChild = $row['parent_id'] !== null; ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td>
                            <?php if ($isChild): ?>
                                <span class="text-muted">↳ <?= nav_h($row['parent_title'] ?? '') ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= (int)$row['is_utility'] === 1 ? 'Utility' : 'Top-Level' ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="<?= $isChild ? 'ps-4' : 'fw-semibold' ?>"><?= nav_h($row['title']) ?></td>
                        <td><code><?= nav_h($row['url']) ?></code></td>
                        <td><?= (int)$row['sort_order'] ?></td>
                        <td>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="action" value="toggle_active">
                                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                <button type="submit" class="btn btn-sm <?= (int)$row['is_active'] === 1 ? 'btn-success' : 'btn-outline-secondary' ?>">
                                    <?= (int)$row['is_active'] === 1 ? 'Active' : 'Hidden' ?>
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="admin_navbar.php?edit=<?= (int)$row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this item (and any dropdown children)?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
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
</body>
</html>