<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

use App\Auth;
use App\Resident;
use App\Official;
use App\DocumentRequest;
use App\Complaint;

Auth::requireLogin();

$stats = [
    'residents'        => Resident::count(),
    'officials'        => Official::count(),
    'requests'         => DocumentRequest::count(),
    'pending_requests' => DocumentRequest::pendingCount(),
    'complaints'       => Complaint::count(),
    'open_complaints'  => Complaint::openCount(),
];

$recentRequests = DocumentRequest::all();
$recentRequests = array_slice($recentRequests, 0, 5);

$pageTitle = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<h1>Dashboard</h1>
<p class="muted">Overview of the Local Government Unit records.</p>

<div class="cards">
    <a class="card" href="/residents.php">
        <span class="card-num"><?= e($stats['residents']) ?></span>
        <span class="card-label">Residents</span>
    </a>
    <a class="card" href="/officials.php">
        <span class="card-num"><?= e($stats['officials']) ?></span>
        <span class="card-label">Officials</span>
    </a>
    <a class="card" href="/requests.php">
        <span class="card-num"><?= e($stats['requests']) ?></span>
        <span class="card-label">Document Requests</span>
        <span class="card-sub"><?= e($stats['pending_requests']) ?> pending</span>
    </a>
    <a class="card" href="/complaints.php">
        <span class="card-num"><?= e($stats['complaints']) ?></span>
        <span class="card-label">Complaints</span>
        <span class="card-sub"><?= e($stats['open_complaints']) ?> open</span>
    </a>
</div>

<section class="panel">
    <h2>Recent document requests</h2>
    <?php if (!$recentRequests): ?>
        <p class="muted">No requests yet. <a href="/requests.php?action=create">File one</a>.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Resident</th><th>Document</th><th>Status</th><th>Requested</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentRequests as $r): ?>
                    <tr>
                        <td><?= e($r['resident_name']) ?></td>
                        <td><?= e(label($r['document_type'])) ?></td>
                        <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(label($r['status'])) ?></span></td>
                        <td><?= e($r['requested_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
