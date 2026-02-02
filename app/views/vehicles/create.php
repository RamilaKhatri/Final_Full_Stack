<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="card">
  <h1>Add Vehicle</h1>
  <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

  <form method="POST" action="index.php?url=vehicle/store" class="form grid">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label>Type</label>
    <select name="type">
      <?php foreach (['car','bike','scooter','van','other'] as $t): ?>
        <option value="<?= $t ?>"><?= strtoupper($t) ?></option>
      <?php endforeach; ?>
    </select>

    <label>Name</label><input name="name" required>
    <label>Brand</label><input name="brand" required>
    <label>Model</label><input name="model" required>
    <label>Plate No</label><input name="plate_no" required>

    <label>Price per day</label><input name="price_per_day" type="number" step="0.01" value="0">

    <label>Status</label>
    <select name="status">
      <option value="available">available</option>
      <option value="maintenance">maintenance</option>
    </select>

    <div class="span2">
      <button class="btn btn-primary" type="submit">Save</button>
      <a class="btn btn-ghost" href="index.php?url=vehicle/index">Cancel</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
