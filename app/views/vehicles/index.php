<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="page-head">
  <div>
    <h1>Vehicles</h1>
    <p class="muted">Search, add, edit, delete, and book vehicles.</p>
  </div>
  <a class="btn btn-primary" href="index.php?url=vehicle/create">+ Add Vehicle</a>
</div>

<div class="card">
  <form class="filters" method="GET" action="index.php">
    <input type="hidden" name="url" value="vehicle/index">

    <input id="searchBox" name="q" placeholder="Search name/brand/model/plate" value="<?= e($filters['q'] ?? '') ?>" autocomplete="off">
    <div id="suggestions" class="suggestions"></div>

    <select name="type">
      <option value="">Any type</option>
      <?php foreach (['car','bike','scooter','van','other'] as $t): ?>
        <option value="<?= $t ?>" <?= (($filters['type'] ?? '')===$t?'selected':'') ?>><?= strtoupper($t) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="availability">
      <option value="">Any status</option>
      <option value="available" <?= (($filters['availability'] ?? '')==='available'?'selected':'') ?>>Available</option>
      <option value="maintenance" <?= (($filters['availability'] ?? '')==='maintenance'?'selected':'') ?>>Maintenance</option>
    </select>

    <input name="max_price" type="number" step="0.01" placeholder="Max price/day" value="<?= e($filters['max_price'] ?? '') ?>">

    <button class="btn btn-ghost" type="submit">Search</button>
    <a class="btn btn-ghost" href="index.php?url=vehicle/index">Reset</a>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Type</th><th>Name</th><th>Brand</th><th>Model</th><th>Plate</th><th>Price/day</th><th>Status</th><th class="right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($vehicles as $v): ?>
        <tr>
          <td><?= (int)$v['id'] ?></td>
          <td><span class="badge"><?= e($v['type']) ?></span></td>
          <td><?= e($v['name']) ?></td>
          <td><?= e($v['brand']) ?></td>
          <td><?= e($v['model']) ?></td>
          <td><?= e($v['plate_no']) ?></td>
          <td><?= e($v['price_per_day']) ?></td>
          <td><?= e($v['status']) ?></td>
          <td class="right">
            <a class="btn btn-sm" href="index.php?url=booking/create&vehicle_id=<?= (int)$v['id'] ?>">Book</a>
            <a class="btn btn-sm btn-ghost" href="index.php?url=vehicle/edit&id=<?= (int)$v['id'] ?>">Edit</a>
            <form class="inline" method="POST" action="index.php?url=vehicle/delete" onsubmit="return confirm('Delete this vehicle?')">
              <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
              <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
