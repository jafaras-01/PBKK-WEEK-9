<?php if ($loan['status'] === 'returned'): ?>
    <span class="badge text-bg-secondary">Dikembalikan</span>
<?php elseif ($loan['due_date'] < date('Y-m-d')): ?>
    <span class="badge text-bg-danger">Terlambat</span>
<?php else: ?>
    <span class="badge text-bg-primary">Dipinjam</span>
<?php endif ?>
