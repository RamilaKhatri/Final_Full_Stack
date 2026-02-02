<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="card">
  <h1>Edit Vehicle #<?= (int)$vehicle['id'] ?></h1>
  <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

  <form method="POST" action="index.php?url=vehicle/update" class="form grid">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="id" value="<?= (int)$vehicle['id'] ?>">

    <label>Type</label>
    <select name="type">
      <?php foreach (['car','bike','scooter','van','other'] as $t): ?>
        <option value="<?= $t ?>" <?= ($vehicle['type']===$t?'selected':'') ?>><?= strtoupper($t) ?></option>
      <?php endforeach; ?>
    </select>

    <label>Name</label><input name="name" value="<?= e($vehicle['name']) ?>" required>
    <label>Brand</label><input name="brand" value="<?= e($vehicle['brand']) ?>" required>
    <label>Model</label><input name="model" value="<?= e($vehicle['model']) ?>" required>
    <label>Plate No</label><input name="plate_no" value="<?= e($vehicle['plate_no']) ?>" required>

    <label>Price per day</label><input name="price_per_day" type="number" step="0.01" value="<?= e((string)$vehicle['price_per_day']) ?>">

    <label>Status</label>
    <select name="status">
      <option value="available" <?= ($vehicle['status']==='available'?'selected':'') ?>>available</option>
      <option value="maintenance" <?= ($vehicle['status']==='maintenance'?'selected':'') ?>>maintenance</option>
    </select>

    <div class="span2">
      <button class="btn btn-primary" type="submit">Update</button>
      <a class="btn btn-ghost" href="index.php?url=vehicle/index">Cancel</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
