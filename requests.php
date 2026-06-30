<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

use App\Auth;
use App\Resident;
use App\DocumentRequest;

Auth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id     = query_int('id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'resident_id'   => (int) post('resident_id', '0'),
        'document_type' => post('document_type', 'barangay_clearance'),
        'purpose'       => post('purpose'),
        'status'        => post('status', 'pending'),
    ];

    if ($data['resident_id'] <= 0) {
        set_flash('Please select a resident for this request.', 'error');
        redirect('/requests.php?action=' . ($id ? 'edit&id=' . $id : 'create'));
    }

    if ($id) {
        DocumentRequest::update($id, $data);
        set_flash('Request updated.');
    } else {
        DocumentRequest::create($data);
        set_flash('Request filed.');
    }
    redirect('/requests.php');
}

if ($action === 'delete' && $id) {
    DocumentRequest::delete($id);
    set_flash('Request deleted.');
    redirect('/requests.php');
}

$pageTitle = 'Document Requests';
$active = 'requests';
require __DIR__ . '/includes/header.php';

if ($action === 'create' || $action === 'edit') {
    $request = $action === 'edit' && $id ? DocumentRequest::find($id) : [];
    if ($action === 'edit' && !$request) {
        echo '<p class="flash flash-error">Request not found.</p>';
        require __DIR__ . '/includes/footer.php';
        return;
    }
    $residents = Resident::options();
    if (!$residents) {
        echo '<p class="flash flash-error">Add a resident first &mdash; requests must be linked to a resident.</p>';
        echo '<p><a class="btn btn-primary" href="/residents.php?action=create">+ Add Resident</a></p>';
        require __DIR__ . '/includes/footer.php';
        return;
    }
    ?>
    <h1><?= $action === 'edit' ? 'Edit' : 'New' ?> Document Request</h1>
    <form method="post" action="/requests.php<?= $id ? '?id=' . (int) $id : '' ?>" class="form">
        <div class="grid-2">
            <label>Resident
                <select name="resident_id" required>
                    <option value="">-- Select resident --</option>
                    <?php foreach ($residents as $rid => $name): ?>
                        <option value="<?= (int) $rid ?>" <?= (int) ($request['resident_id'] ?? 0) === (int) $rid ? 'selected' : '' ?>>
                            <?= e($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Document type
                <select name="document_type">
                    <?php foreach (DocumentRequest::types() as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= ($request['document_type'] ?? '') === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Status
                <select name="status">
                    <?php foreach (DocumentRequest::statuses() as $s): ?>
                        <option value="<?= $s ?>" <?= ($request['status'] ?? '') === $s ? 'selected' : '' ?>><?= label($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label>Purpose <textarea name="purpose" rows="2"><?= e($request['purpose'] ?? '') ?></textarea></label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="/requests.php" class="btn btn-light">Cancel</a>
        </div>
    </form>
    <?php
    require __DIR__ . '/includes/footer.php';
    return;
}

$search = trim((string) ($_GET['q'] ?? ''));
$requests = DocumentRequest::all($search);
?>
<div class="page-head">
    <h1>Document Requests</h1>
    <a href="/requests.php?action=create" class="btn btn-primary">+ New Request</a>
</div>

<form method="get" action="/requests.php" class="searchbar">
    <input type="text" name="q" placeholder="Search resident or document..." value="<?= e($search) ?>">
    <button class="btn btn-light" type="submit">Search</button>
</form>

<?php if (!$requests): ?>
    <p class="muted">No requests found.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr><th>Resident</th><th>Document</th><th>Purpose</th><th>Status</th><th>Requested</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td><?= e($r['resident_name']) ?></td>
                    <td><?= e(label($r['document_type'])) ?></td>
                    <td><?= e($r['purpose']) ?></td>
                    <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(label($r['status'])) ?></span></td>
                    <td><?= e($r['requested_at']) ?></td>
                    <td class="row-actions">
                        <a href="/requests.php?action=edit&id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-light">Edit</a>
                        <a href="/requests.php?action=delete&id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this request?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
