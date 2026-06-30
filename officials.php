<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

use App\Auth;
use App\Official;

Auth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id     = query_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'full_name'      => post('full_name'),
        'position'       => post('position'),
        'barangay'       => post('barangay'),
        'term_start'     => post('term_start'),
        'term_end'       => post('term_end'),
        'contact_number' => post('contact_number'),
        'status'         => post('status', 'active'),
    ];

    if ($data['full_name'] === '' || $data['position'] === '') {
        set_flash('Full name and position are required.', 'error');
        redirect('/officials.php?action=' . ($id ? 'edit&id=' . $id : 'create'));
    }

    if ($id) {
        Official::update($id, $data);
        set_flash('Official updated.');
    } else {
        Official::create($data);
        set_flash('Official added.');
    }
    redirect('/officials.php');
}

if ($action === 'delete' && $id) {
    Official::delete($id);
    set_flash('Official deleted.');
    redirect('/officials.php');
}

$pageTitle = 'Officials';
$active = 'officials';
require __DIR__ . '/includes/header.php';

if ($action === 'create' || $action === 'edit') {
    $official = $action === 'edit' && $id ? Official::find($id) : [];
    if ($action === 'edit' && !$official) {
        echo '<p class="flash flash-error">Official not found.</p>';
        require __DIR__ . '/includes/footer.php';
        return;
    }
    ?>
    <h1><?= $action === 'edit' ? 'Edit' : 'Add' ?> Official</h1>
    <form method="post" action="/officials.php<?= $id ? '?id=' . (int) $id : '' ?>" class="form">
        <div class="grid-2">
            <label>Full name <input type="text" name="full_name" value="<?= e($official['full_name'] ?? '') ?>" required></label>
            <label>Position <input type="text" name="position" value="<?= e($official['position'] ?? '') ?>" required></label>
            <label>Barangay <input type="text" name="barangay" value="<?= e($official['barangay'] ?? '') ?>"></label>
            <label>Contact number <input type="text" name="contact_number" value="<?= e($official['contact_number'] ?? '') ?>"></label>
            <label>Term start <input type="date" name="term_start" value="<?= e($official['term_start'] ?? '') ?>"></label>
            <label>Term end <input type="date" name="term_end" value="<?= e($official['term_end'] ?? '') ?>"></label>
            <label>Status
                <select name="status">
                    <?php foreach (['active', 'inactive'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($official['status'] ?? '') === $s ? 'selected' : '' ?>><?= label($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="/officials.php" class="btn btn-light">Cancel</a>
        </div>
    </form>
    <?php
    require __DIR__ . '/includes/footer.php';
    return;
}

$search = trim((string) ($_GET['q'] ?? ''));
$officials = Official::all($search);
?>
<div class="page-head">
    <h1>Officials</h1>
    <a href="/officials.php?action=create" class="btn btn-primary">+ Add Official</a>
</div>

<form method="get" action="/officials.php" class="searchbar">
    <input type="text" name="q" placeholder="Search name, position or barangay..." value="<?= e($search) ?>">
    <button class="btn btn-light" type="submit">Search</button>
</form>

<?php if (!$officials): ?>
    <p class="muted">No officials found.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr><th>Name</th><th>Position</th><th>Barangay</th><th>Term</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($officials as $o): ?>
                <tr>
                    <td><?= e($o['full_name']) ?></td>
                    <td><?= e($o['position']) ?></td>
                    <td><?= e($o['barangay']) ?></td>
                    <td><?= e($o['term_start']) ?> &ndash; <?= e($o['term_end']) ?></td>
                    <td><span class="badge badge-<?= e($o['status']) ?>"><?= e(label($o['status'])) ?></span></td>
                    <td class="row-actions">
                        <a href="/officials.php?action=edit&id=<?= (int) $o['id'] ?>" class="btn btn-sm btn-light">Edit</a>
                        <a href="/officials.php?action=delete&id=<?= (int) $o['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this official?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
