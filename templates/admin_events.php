<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4">Events</h2>
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#eventModal">New Event</button>
</div>
<table class="table table-striped">
  <thead>
    <tr><th>Name</th><th>Category</th><th>Start</th><th>End</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($events as $ev) { ?>
    <tr>
      <td><?php echo e($ev['name']); ?></td>
      <td><?php echo e($ev['category']); ?></td>
      <td><?php echo e($ev['start_date']); ?></td>
      <td><?php echo e($ev['end_date']); ?></td>
      <td class="text-end">
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#eventModal" data-id="<?php echo e((string)$ev['id']); ?>" data-name="<?php echo e($ev['name']); ?>" data-category="<?php echo e($ev['category']); ?>" data-start="<?php echo e($ev['start_date']); ?>" data-end="<?php echo e($ev['end_date']); ?>">Edit</button>
        <form method="post" action="<?php echo e($baseUrl); ?>?route=admin_event_delete" class="d-inline">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
          <input type="hidden" name="id" value="<?php echo e((string)$ev['id']); ?>" />
          <button class="btn btn-sm btn-outline-danger">Delete</button>
        </form>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<div class="row g-3 mt-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Attendance Types</h5>
        <ul class="list-group mb-3">
          <?php foreach ($types as $t) { ?>
          <li class="list-group-item d-flex justify-content-between align-items-center"><?php echo e($t['name']); ?></li>
          <?php } ?>
        </ul>
        <form method="post" action="<?php echo e($baseUrl); ?>?route=admin_type_save" class="d-flex gap-2">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
          <input class="form-control" name="name" placeholder="Type name" required />
          <button class="btn btn-outline-primary">Add</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Custom Fields</h5>
        <ul class="list-group mb-3">
          <?php foreach ($fields as $f) { ?>
          <li class="list-group-item"><?php echo e($f['name']); ?> (<?php echo e($f['type']); ?>)</li>
          <?php } ?>
        </ul>
        <form method="post" action="<?php echo e($baseUrl); ?>?route=admin_field_save" class="row g-2">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
          <div class="col-md-4"><input class="form-control" name="name" placeholder="Field name" required /></div>
          <div class="col-md-3">
            <select class="form-select" name="type">
              <option value="text">Text</option>
              <option value="number">Number</option>
              <option value="date">Date</option>
              <option value="select">Select</option>
            </select>
          </div>
          <div class="col-md-3"><input class="form-control" name="options" placeholder="comma options" /></div>
          <div class="col-md-2">
            <select class="form-select" name="event_id">
              <option value="0">Any</option>
              <?php foreach ($events as $ev) { ?>
              <option value="<?php echo e((string)$ev['id']); ?>"><?php echo e($ev['name']); ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-12"><button class="btn btn-outline-success">Add Field</button></div>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="eventModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?php echo e($baseUrl); ?>?route=admin_event_save" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Event</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
        <input type="hidden" name="id" id="ev-id" />
        <div class="mb-2"><label class="form-label">Name</label><input class="form-control" name="name" id="ev-name" required /></div>
        <div class="mb-2"><label class="form-label">Category</label><input class="form-control" name="category" id="ev-category" required /></div>
        <div class="mb-2"><label class="form-label">Start Date</label><input type="date" class="form-control" name="start_date" id="ev-start" required /></div>
        <div class="mb-2"><label class="form-label">End Date</label><input type="date" class="form-control" name="end_date" id="ev-end" required /></div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>
<script>
document.getElementById('eventModal').addEventListener('show.bs.modal', function (e) {
  var b = e.relatedTarget; if (!b) return;
  document.getElementById('ev-id').value = b.getAttribute('data-id') || '';
  document.getElementById('ev-name').value = b.getAttribute('data-name') || '';
  document.getElementById('ev-category').value = b.getAttribute('data-category') || '';
  document.getElementById('ev-start').value = b.getAttribute('data-start') || '';
  document.getElementById('ev-end').value = b.getAttribute('data-end') || '';
});
</script>