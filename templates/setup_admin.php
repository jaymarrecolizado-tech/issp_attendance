<div class="row justify-content-center">
  <div class="col-md-5">
    <h2 class="h4">Create Admin Account</h2>
    <form method="post" action="<?php echo e($baseUrl); ?>?route=setup_admin">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
      <div class="mb-2"><label class="form-label">Name</label><input class="form-control" name="name" required /></div>
      <div class="mb-2"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required /></div>
      <div class="mb-2"><label class="form-label">Password</label><input type="password" class="form-control" name="password" minlength="8" required /></div>
      <button class="btn btn-primary w-100">Create</button>
    </form>
  </div>
</div>