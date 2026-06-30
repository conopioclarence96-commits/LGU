<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

use App\Auth;
use App\Resident;
use App\Complaint;

Auth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id     = query_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'resident_id'      => (int) post('resident_id', '0'),
        'complainant_name' => post('complainant_name'),
        'respondent_name'  => post('respondent_name'),
        'complaint_type'   => post('complaint_type'),
        'description'      => post('description'),
        'status'           => post('status', 'open'),
    ];

    if ($data['complainant_name'] === '' || $data['complaint_type'] === '') {
        set_flash('Complainant name and complaint type are required.', 'error');
        redirect('/complaints.php?action=' . ($id ? 'edit&id=' . $id : 'create'));
    }

    if ($id) {
        Complaint::update($id, $data);
        set_flash('Complaint updated.');
    } else {
        Complaint::create($data);
        set_flash('Complaint filed.');
    }
    redirect('/complaints.php');
}

if ($action === 'delete' && $id) {
    Complaint::delete($id);
    set_flash('Complaint deleted.');
    redirect('/complaints.php');
}

$pageTitle = 'Complaints';
$active = 'complaints';
require __DIR__ . '/includes/header.php';

if ($action === 'create' || $action === 'edit') {
    $complaint = $action === 'edit' && $id ? Complaint::find($id) : [];
    if ($action === 'edit' && !$complaint) {
        echo '<p class="flash flash-error">Complaint not found.</p>';
        require __DIR__ . '/includes/footer.php';
        return;
    }
    $residents = Resident::options();
    ?>
    <h1><?= $action === 'edit' ? 'Edit' : 'File' ?> Complaint</h1>
    <form method="post" action="/complaints.php<?= $id ? '?id=' . (int) $id : '' ?>" class="form">
        <div class="grid-2">
            <label>Complainant name <input type="text" name="complainant_name" value="<?= e($complaint['complainant_name'] ?? '') ?>" required></label>
            <label>Respondent name <input type="text" name="respondent_name" value="<?= e($complaint['respondent_name'] ?? '') ?>"></label>
            <label>Complaint type <input type="text" name="complaint_type" value="<?= e($complaint['complaint_type'] ?? '') ?>" placeholder="e.g. Noise, Boundary dispute" required></label>
            <label>Status
                <select name="status">
                    <?php foreach (Complaint::statuses() as $s): ?>
                        <option value="<?= $s ?>" <?= ($complaint['status'] ?? '') === $s ? 'selected' : '' ?>><?= label($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Linked resident (optional)
                <select name="resident_id">
                    <option value="">-- None --</option>
                    <?php foreach ($residents as $rid => $name): ?>
                        <option value="<?= (int) $rid ?>" <?= (int) ($complaint['resident_id'] ?? 0) === (int) $rid ? 'selected' : '' ?>>
                            <?= e($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label>Description <textarea name="description" rows="3"><?= e($complaint['description'] ?? '') ?></textarea></label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="/complaints.php" class="btn btn-light">Cancel</a>
        </div>
    </form>
    <?php
    require __DIR__ . '/includes/footer.php';
    return;
}

$search = trim((string) ($_GET['q'] ?? ''));
$complaints = Complaint::all($search);
?>
<div class="page-head">
    <h1>Complaints</h1>
    <a href="/complaints.php?action=create" class="btn btn-primary">+ File Complaint</a>
</div>

<form method="get" action="/complaints.php" class="searchbar">
    <input type="text" name="q" placeholder="Search complainant, respondent or type..." value="<?= e($search) ?>">
    <button class="btn btn-light" type="submit">Search</button>
</form>

<?php if (!$complaints): ?>
    <p class="muted">No complaints found.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr><th>Complainant</th><th>Respondent</th><th>Type</th><th>Linked resident</th><th>Status</th><th>Filed</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($complaints as $c): ?>
                <tr>
                    <td><?= e($c['complainant_name']) ?></td>
                    <td><?= e($c['respondent_name']) ?></td>
                    <td><?= e($c['complaint_type']) ?></td>
                    <td><?= e($c['resident_name'] ?? '') ?></td>
                    <td><span class="badge badge-<?= e($c['status']) ?>"><?= e(label($c['status'])) ?></span></td>
                    <td><?= e($c['filed_at']) ?></td>
                    <td class="row-actions">
                        <a href="/complaints.php?action=edit&id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-light">Edit</a>
                        <a href="/complaints.php?action=delete&id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this complaint?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
