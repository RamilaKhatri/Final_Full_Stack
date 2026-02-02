<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="card">
  <h1>Book: <?= e($vehicle['name']) ?> (<?= e($vehicle['plate_no']) ?>)</h1>

  <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

  <form method="POST" action="index.php?url=booking/store" class="form" id="bookingForm">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="vehicle_id" id="vehicle_id" value="<?= (int)$vehicle['id'] ?>">

    <div class="grid2">
      <div>
        <label>Start date</label>
        <input type="date" name="start_date" id="start_date" required>
      </div>
      <div>
        <label>End date</label>
        <input type="date" name="end_date" id="end_date" required>
      </div>
    </div>

    <div id="availBox" class="alert alert-info" style="display:none;"></div>

    <label>Notes (optional)</label>
    <input name="notes" placeholder="Any notes...">

    <button class="btn btn-primary" type="submit">Confirm Booking</button>
    <a class="btn btn-ghost" href="index.php?url=vehicle/index">Back</a>
  </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
