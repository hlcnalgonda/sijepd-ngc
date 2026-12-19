<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';

$message = '';
$error = '';

if (!function_exists('ed_h')) {
    function ed_h($value): string {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$allowedRoles = [
    'editor_in_chief' => 'Editor-in-Chief',
    'managing_editor' => 'Managing Editor',
    'editorial_board' => 'Editorial Board',
    'advisory_board'  => 'Advisory Board',

];

$uploadDirAbs = __DIR__ . '/../uploads/editorial/';
$uploadDirRel = 'uploads/editorial/';

if (!is_dir($uploadDirAbs)) {
    mkdir($uploadDirAbs, 0755, true);
}

/**
 * Validate and save an uploaded portrait image.
 * Returns [relativePathOrNull, errorMessage].
 */
function handleEditorialPhotoUpload(array $file, string $uploadDirAbs, string $uploadDirRel): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, ''];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Image upload failed (error code: ' . (int) $file['error'] . ').'];
    }

    $maxBytes = 2 * 1024 * 1024; // 2 MB
    if ($file['size'] > $maxBytes) {
        return [null, 'Image size must be 2 MB or smaller.'];
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        return [null, 'Only JPG, JPEG, PNG, and WEBP images are allowed.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMimes, true)) {
        return [null, 'Invalid image file type.'];
    }

    $newFilename = 'ed_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $targetAbs = $uploadDirAbs . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $targetAbs)) {
        return [null, 'Could not save the uploaded image. Check folder permissions.'];
    }

    return [$uploadDirRel . $newFilename, ''];
}

// Handle POST actions (Create, Update, Toggle, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $id          = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $fullName    = trim($_POST['full_name'] ?? '');
        $designation = trim($_POST['designation'] ?? '');
        $workplace   = trim($_POST['workplace'] ?? '');
        $roleGroup   = $_POST['role_group'] ?? 'editorial_board';
        $sortOrder   = (int) ($_POST['sort_order'] ?? 0);
        $isActive    = isset($_POST['is_active']) ? 1 : 0;
        $existingPhoto = trim($_POST['existing_photo'] ?? '');

        if ($fullName === '' || mb_strlen($fullName) < 2) {
            $error = 'Full name is required (at least 2 characters).';
        } elseif ($designation === '') {
            $error = 'Designation is required.';
        } elseif ($workplace === '') {
            $error = 'Workplace / Institution is required.';
        } elseif (!array_key_exists($roleGroup, $allowedRoles)) {
            $error = 'Invalid role group selected.';
        } else {
            [$newPhotoPath, $uploadErr] = handleEditorialPhotoUpload($_FILES['photo'] ?? [], $uploadDirAbs, $uploadDirRel);

            if ($uploadErr !== '') {
                $error = $uploadErr;
            } else {
                $finalPhotoPath = $newPhotoPath ?? ($existingPhoto !== '' ? $existingPhoto : null);

                if ($action === 'create') {
                    $stmt = $conn->prepare(
                        "INSERT INTO editorial_team (full_name, designation, workplace, photo_path, role_group, sort_order, is_active)
                         VALUES (?, ?, ?, ?, ?, ?, ?)"
                    );
                    if (!$stmt) {
                        $error = 'Database error: ' . $conn->error;
                    } else {
                        $stmt->bind_param('sssssii', $fullName, $designation, $workplace, $finalPhotoPath, $roleGroup, $sortOrder, $isActive);
                        if ($stmt->execute()) {
                            $stmt->close();
                            header('Location: admin_editorial.php?msg=created');
                            exit;
                        }
                        $error = 'Failed to add member: ' . $stmt->error;
                        $stmt->close();
                    }
                } else {
                    if ($id <= 0) {
                        $error = 'Invalid member ID.';
                    } else {
                        // Delete old photo if replaced
                        if ($newPhotoPath !== null && $existingPhoto !== '' && str_starts_with($existingPhoto, $uploadDirRel)) {
                            $oldAbs = __DIR__ . '/../' . $existingPhoto;
                            if (is_file($oldAbs)) {
                                @unlink($oldAbs);
                            }
                        }

                        $stmt = $conn->prepare(
                            "UPDATE editorial_team
                             SET full_name = ?, designation = ?, workplace = ?, photo_path = ?, role_group = ?, sort_order = ?, is_active = ?
                             WHERE id = ?"
                        );
                        if (!$stmt) {
                            $error = 'Database error: ' . $conn->error;
                        } else {
                            $stmt->bind_param('sssssiii', $fullName, $designation, $workplace, $finalPhotoPath, $roleGroup, $sortOrder, $isActive, $id);
                            if ($stmt->execute()) {
                                $stmt->close();
                                header('Location: admin_editorial.php?msg=updated');
                                exit;
                            }
                            $error = 'Failed to update member: ' . $stmt->error;
                            $stmt->close();
                        }
                    }
                }
            }
        }
    } elseif ($action === 'toggle_active') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE editorial_team SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
            }
            header('Location: admin_editorial.php?msg=toggled');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("SELECT photo_path FROM editorial_team WHERE id = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $res = $stmt->get_result();
                $row = $res ? $res->fetch_assoc() : null;
                $stmt->close();

                if ($row && !empty($row['photo_path']) && str_starts_with($row['photo_path'], $uploadDirRel)) {
                    $fileAbs = __DIR__ . '/../' . $row['photo_path'];
                    if (is_file($fileAbs)) {
                        @unlink($fileAbs);
                    }
                }
            }

            $stmt = $conn->prepare("DELETE FROM editorial_team WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
            }
            header('Location: admin_editorial.php?msg=deleted');
            exit;
        }
    }
}

// Flash messages
$flashMap = [
    'created' => 'Editorial team member added successfully.',
    'updated' => 'Editorial team member updated successfully.',
    'toggled' => 'Member visibility status updated.',
    'deleted' => 'Editorial team member deleted.',
];
if (isset($_GET['msg'], $flashMap[$_GET['msg']])) {
    $message = $flashMap[$_GET['msg']];
}

// Load member for editing
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    if ($editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM editorial_team WHERE id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('i', $editId);
            $stmt->execute();
            $res = $stmt->get_result();
            $editItem = $res ? ($res->fetch_assoc() ?: null) : null;
            $stmt->close();
        }
    }
}

// Fetch all editorial members
$members = [];
$listRes = $conn->query("
    SELECT id, full_name, designation, workplace, photo_path, role_group, sort_order, is_active
    FROM editorial_team
    ORDER BY role_group ASC, sort_order ASC, id ASC
");
if ($listRes) {
    while ($row = $listRes->fetch_assoc()) {
        $members[] = $row;
    }
    $listRes->free();
}

include __DIR__ . '/../header.php';
?>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 mb-0">
            <i class="fa fa-users text-warning me-2"></i>Editorial Team Manager
        </h2>
        <div class="d-flex gap-2">
            <a href="../editorial_board.php" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-eye me-1"></i>Preview Board
            </a>
            <a href="admin_navbar.php" class="btn btn-outline-primary btn-sm">
                <i class="fa fa-bars me-1"></i>Navbar Manager
            </a>
        </div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i><?= ed_h($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-triangle me-2"></i><?= ed_h($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Add / Edit Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold bg-white">
            <i class="fa <?= $editItem ? 'fa-pencil-square-o' : 'fa-user-plus' ?> text-primary me-2"></i>
            <?= $editItem ? 'Edit Editorial Member #' . (int) $editItem['id'] : 'Add Editorial Member' ?>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" class="row g-3 needs-validation" novalidate>
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
                    <input type="hidden" name="existing_photo" value="<?= ed_h($editItem['photo_path'] ?? '') ?>">
                <?php endif; ?>

                <div class="col-md-4">
                    <label class="form-label" for="full_name">
                        <i class="fa fa-user me-1 text-muted"></i>Full Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required minlength="2"
                           value="<?= ed_h($editItem['full_name'] ?? '') ?>">
                    <div class="invalid-feedback">Please enter the member's full name.</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="designation">
                        <i class="fa fa-id-badge me-1 text-muted"></i>Designation <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="designation" name="designation" class="form-control" required
                           value="<?= ed_h($editItem['designation'] ?? '') ?>" >
                    <div class="invalid-feedback">Please enter a designation.</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="role_group">
                        <i class="fa fa-sitemap me-1 text-muted"></i>Role Group
                    </label>
                    <select id="role_group" name="role_group" class="form-select">
                        <?php foreach ($allowedRoles as $val => $label): ?>
                            <option value="<?= ed_h($val) ?>" <?= (($editItem['role_group'] ?? 'editorial_board') === $val) ? 'selected' : '' ?>>
                                <?= ed_h($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="workplace">
                        <i class="fa fa-university me-1 text-muted"></i>Workplace / Institution <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="workplace" name="workplace" class="form-control" required
                           value="<?= ed_h($editItem['workplace'] ?? '') ?>" >
                    <div class="invalid-feedback">Please enter the workplace or institution.</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="photo">
                        <i class="fa fa-camera me-1 text-muted"></i>Member Photo <small class="text-muted">(JPG/PNG/WEBP, max 2MB)</small>
                    </label>
                    <input type="file" id="photo" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <?php if (!empty($editItem['photo_path'])): ?>
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="../<?= ed_h($editItem['photo_path']) ?>" alt="Current photo" class="rounded-circle border" width="40" height="40" style="object-fit:cover;">
                            <small class="text-muted">Current image kept unless replaced</small>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label" for="sort_order">
                        <i class="fa fa-sort-numeric-asc me-1 text-muted"></i>Order
                    </label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control"
                           value="<?= (int) ($editItem['sort_order'] ?? 0) ?>">
                </div>

                <div class="col-12 d-flex flex-wrap align-items-center gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                               <?= (!isset($editItem) || (int) $editItem['is_active'] === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active (Visible on Website)</label>
                    </div>
                    <div class="ms-auto d-flex gap-2">
                        <?php if ($editItem): ?>
                            <a href="admin_editorial.php" class="btn btn-outline-secondary">
                                <i class="fa fa-times me-1"></i>Cancel
                            </a>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i><?= $editItem ? 'Save Changes' : 'Add Member' ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Editorial Members Table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 75px;">Image</th>
                        <th>Name &amp; Designation</th>
                        <th>Workplace</th>
                        <th>Group</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fa fa-info-circle me-1"></i>No editorial team members added yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($members as $row): ?>
                            <?php
                            $photoPath = trim((string) ($row['photo_path'] ?? ''));
                            $photoSrc = $photoPath !== '' ? '../' . ed_h($photoPath) : '';
                            ?>
                            <tr>
                                <td class="text-center">
                                    <?php if ($photoSrc !== ''): ?>
                                        <img src="<?= $photoSrc ?>" alt="<?= ed_h($row['full_name']) ?>"
                                             class="rounded-circle border" width="52" height="52" style="object-fit:cover;">
                                    <?php else: ?>
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary text-white"
                                              style="width:52px;height:52px;">
                                            <i class="fa fa-user fa-lg"></i>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= ed_h($row['full_name']) ?></div>
                                    <small class="text-muted"><?= ed_h($row['designation']) ?></small>
                                </td>
                                <td><?= ed_h($row['workplace']) ?></td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= ed_h($allowedRoles[$row['role_group']] ?? $row['role_group']) ?>
                                    </span>
                                </td>
                                <td><?= (int) $row['sort_order'] ?></td>
                                <td>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="action" value="toggle_active">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="btn btn-sm <?= (int) $row['is_active'] === 1 ? 'btn-success' : 'btn-outline-secondary' ?>">
                                            <i class="fa <?= (int) $row['is_active'] === 1 ? 'fa-check' : 'fa-eye-slash' ?> me-1"></i>
                                            <?= (int) $row['is_active'] === 1 ? 'Active' : 'Hidden' ?>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="admin_editorial.php?edit=<?= (int) $row['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="fa fa-pencil me-1"></i>Edit
                                    </a>
                                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this editorial team member?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash me-1"></i>Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';
    document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>

<?php include __DIR__ . '/../footer.php'; ?>