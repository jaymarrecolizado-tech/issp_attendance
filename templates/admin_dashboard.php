<div class="row g-3">
  <div class="col-md-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Events</h5>
        <a href="<?php echo e($baseUrl); ?>?route=admin_events" class="btn btn-sm btn-primary">Manage</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Reports</h5>
        <a href="<?php echo e($baseUrl); ?>?route=reports" class="btn btn-sm btn-secondary">Open</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Audit Logs</h5>
        <a href="<?php echo e($baseUrl); ?>?route=audit" class="btn btn-sm btn-dark">View</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Create Organizer</h5>
        <form method="post" action="<?php echo e($baseUrl); ?>?route=admin_create_organizer" class="row g-2">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
          <div class="col-md-4"><input class="form-control" name="name" placeholder="Name" required /></div>
          <div class="col-md-4"><input type="email" class="form-control" name="email" placeholder="Email" required /></div>
          <div class="col-md-4"><input type="password" class="form-control" name="password" placeholder="Password" minlength="8" required /></div>
          <div class="col-12"><button class="btn btn-outline-primary">Create</button></div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Stats</h5>
        <div class="d-flex gap-3">
          <div><span class="fw-bold">Users</span><div><?php echo e((string)$countUsers ?? '0'); ?></div></div>
          <div><span class="fw-bold">Events</span><div><?php echo e((string)$countEvents ?? '0'); ?></div></div>
          <div><span class="fw-bold">Attendance</span><div><?php echo e((string)$countAttendance ?? '0'); ?></div></div>
        </div>
      </div>
    </div>
  </div>
</div>