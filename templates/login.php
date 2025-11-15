<div class="row justify-content-center">
  <div class="col-md-4">
    <h2 class="h4 mb-3">Sign In</h2>
    <form method="post" action="<?php echo e($baseUrl); ?>?route=login">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required />
      </div>
      <div class="mb-3">
        <?php $q = captcha_question(); ?>
        <label class="form-label">CAPTCHA: <?php echo e($q); ?></label>
        <input type="text" name="captcha" class="form-control" required />
      </div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>