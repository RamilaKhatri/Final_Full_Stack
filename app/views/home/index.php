<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="split">
  <div>
    <h1>Welcome, <?= e($_SESSION['user_name'] ?? 'User') ?></h1>
    <p class="muted">Manage vehicles and bookings.</p>
    <a class="btn btn-primary" href="index.php?url=vehicle/index">Go to Vehicles</a>
  </div>

  <div class="card">
    <h2>Your Bookings</h2>
    <?php if (empty($bookings)): ?>
      <p class="muted">No bookings yet.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Vehicle</th><th>Plate</th><th>From</th><th>To</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td><?= e($b['vehicle_name']) ?></td>
              <td><?= e($b['plate_no']) ?></td>
              <td><?= e($b['start_date']) ?></td>
              <td><?= e($b['end_date']) ?></td>
              <td class="right">
                <form method="POST" action="index.php?url=booking/delete" onsubmit="return confirm('Cancel this booking?')">
                  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                  <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                  <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
