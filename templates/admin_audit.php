<div class="row">
  <div class="col-md-12">
    <h2 class="h4">Audit Logs</h2>
    <table class="table table-sm table-striped">
      <thead><tr><th>Time</th><th>Actor</th><th>Role</th><th>Action</th><th>Details</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $l) { ?>
        <tr>
          <td><?php echo e($l['created_at']); ?></td>
          <td><?php echo e($l['name'] ?? (string)$l['actor_id']); ?></td>
          <td><?php echo e($l['actor_role']); ?></td>
          <td><?php echo e($l['action']); ?></td>
          <td><code><?php echo e($l['details'] ?? ''); ?></code></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>
