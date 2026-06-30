<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

use App\Auth;
use App\Resident;

Auth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id     = query_int('id');

// ---- Handle form submissions (create / update) ----------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name'     => post('first_name'),
        'middle_name'    => post('middle_name'),
        'last_name'      => post('last_name'),
        'gender'         => post('gender', 'male'),
        'birthdate'      => post('birthdate'),
        'civil_status'   => post('civil_status', 'single'),
        'address'        => post('address'),
        'barangay'       => post('barangay'),
        'contact_number' => post('contact_number'),
        'email'          => post('email'),
    ];

    if ($data['first_name'] === '' || $data['last_name'] === '') {
        set_flash('First name and last name are required.', 'error');
        redirect('/residents.php?action=' . ($id ? 'edit&id=' . $id : 'create'));
    }

    if ($id) {
        Resident::update($id, $data);
        set_flash('Resident updated.');
    } else {
        Resident::create($data);
        set_flash('Resident added.');
    }
    redirect('/residents.php');
}

// ---- Handle delete --------------------------------------------------
if ($action === 'delete' && $id) {
    Resident::delete($id);
    set_flash('Resident deleted.');
    redirect('/residents.php');
}

$pageTitle = 'Residents';
$active = 'residents';
require __DIR__ . '/includes/header.php';

if ($action === 'create' || $action === 'edit') {
    $resident = $action === 'edit' && $id ? Resident::find($id) : [];
    if ($action === 'edit' && !$resident) {
        echo '<p class="flash flash-error">Resident not found.</p>';
        require __DIR__ . '/includes/footer.php';
        return;
    }
    ?>
    <h1><?= $action === 'edit' ? 'Edit' : 'Add' ?> Resident</h1>
    <form method="post" action="/residents.php<?= $id ? '?id=' . (int) $id : '' ?>" class="form">
        <div class="grid-2">
            <label>First name <input type="text" name="first_name" value="<?= e($resident['first_name'] ?? '') ?>" required></label>
            <label>Middle name <input type="text" name="middle_name" value="<?= e($resident['middle_name'] ?? '') ?>"></label>
            <label>Last name <input type="text" name="last_name" value="<?= e($resident['last_name'] ?? '') ?>" required></label>
            <label>Gender
                <select name="gender">
                    <?php foreach (['male', 'female', 'other'] as $g): ?>
                        <option value="<?= $g ?>" <?= ($resident['gender'] ?? '') === $g ? 'selected' : '' ?>><?= label($g) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Birthdate <input type="date" name="birthdate" value="<?= e($resident['birthdate'] ?? '') ?>"></label>
            <label>Civil status
                <select name="civil_status">
                    <?php foreach (['single', 'married', 'widowed', 'separated'] as $c): ?>
                        <option value="<?= $c ?>" <?= ($resident['civil_status'] ?? '') === $c ? 'selected' : '' ?>><?= label($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Barangay <input type="text" name="barangay" value="<?= e($resident['barangay'] ?? '') ?>"></label>
            <label>Contact number <input type="text" name="contact_number" value="<?= e($resident['contact_number'] ?? '') ?>"></label>
            <label>Email <input type="email" name="email" value="<?= e($resident['email'] ?? '') ?>"></label>
        </div>
        <label>Address <textarea name="address" rows="2"><?= e($resident['address'] ?? '') ?></textarea></label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="/residents.php" class="btn btn-light">Cancel</a>
        </div>
    </form>
    <?php
    require __DIR__ . '/includes/footer.php';
    return;
}

// ---- List view ------------------------------------------------------
$search = trim((string) ($_GET['q'] ?? ''));
$residents = Resident::all($search);
?>
<div class="page-head">
    <h1>Residents</h1>
    <a href="/residents.php?action=create" class="btn btn-primary">+ Add Resident</a>
</div>

<form method="get" action="/residents.php" class="searchbar">
    <input type="text" name="q" placeholder="Search name or barangay..." value="<?= e($search) ?>">
    <button class="btn btn-light" type="submit">Search</button>
</form>

<?php if (!$residents): ?>
    <p class="muted">No residents found.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr><th>Name</th><th>Gender</th><th>Barangay</th><th>Contact</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($residents as $r): ?>
                <tr>
                    <td><?= e($r['last_name']) ?>, <?= e($r['first_name']) ?> <?= e($r['middle_name']) ?></td>
                    <td><?= e(label($r['gender'])) ?></td>
                    <td><?= e($r['barangay']) ?></td>
                    <td><?= e($r['contact_number']) ?></td>
                    <td class="row-actions">
                        <a href="/residents.php?action=edit&id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-light">Edit</a>
                        <a href="/residents.php?action=delete&id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this resident? Linked requests will also be removed.');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
