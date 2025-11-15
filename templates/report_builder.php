<div class="row">
  <div class="col-md-8">
    <h2 class="h4">Reports</h2>
    <form id="reportForm" method="post" action="<?php echo e($baseUrl); ?>?route=report_export_csv" class="card card-body">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
      <div class="mb-3">
        <label class="form-label">Base Fields</label>
        <div class="row">
          <?php foreach ($fields as $f) { $checked = empty($selectedFields) ? 'checked' : (in_array($f, (array)$selectedFields, true) ? 'checked' : ''); ?>
          <div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="fields[]" value="<?php echo e($f); ?>" <?php echo $checked; ?> /><label class="form-check-label"><?php echo e($f); ?></label></div></div>
          <?php } ?>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Custom Fields</label>
        <div class="row">
          <?php foreach (($customFields ?? []) as $cf) { $val = 'field:' . $cf['id'] . ':' . $cf['name']; $checked = (!empty($selectedFields) && in_array($val, (array)$selectedFields, true)) ? 'checked' : ''; ?>
          <div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="fields[]" value="<?php echo e($val); ?>" <?php echo $checked; ?> /><label class="form-check-label"><?php echo e($cf['name']); ?></label></div></div>
          <?php } ?>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Event</label>
          <select name="event_id" class="form-select">
            <option value="0">All</option>
            <?php foreach ($events as $ev) { ?>
            <option value="<?php echo e((string)$ev['id']); ?>"><?php echo e($ev['name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Attendance Type</label>
          <select name="type_id" class="form-select">
            <option value="0">All</option>
            <?php foreach ($types as $t) { ?>
            <option value="<?php echo e((string)$t['id']); ?>"><?php echo e($t['name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Date Range</label>
          <div class="input-group">
            <input type="date" class="form-control" name="start" />
            <input type="date" class="form-control" name="end" />
          </div>
        </div>
      </div>
      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-outline-success">Export CSV</button>
        <button formaction="<?php echo e($baseUrl); ?>?route=report_export_excel" class="btn btn-outline-primary">Export Excel</button>
        <button formaction="<?php echo e($baseUrl); ?>?route=report_export_xlsx" class="btn btn-outline-primary">Export XLSX</button>
        <button formaction="<?php echo e($baseUrl); ?>?route=report_export_pdf" class="btn btn-outline-danger">Export PDF</button>
        <button formaction="<?php echo e($baseUrl); ?>?route=report_view_html" class="btn btn-outline-secondary">Open Print View</button>
      </div>
    </form>
    <div class="card card-body mt-3">
      <h5 class="card-title">Save Template</h5>
      <form id="tplForm" method="post" action="<?php echo e($baseUrl); ?>?route=report_template_save" class="row g-2">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
        <div id="tplFieldsContainer"></div>
        <div class="col-md-8"><input class="form-control" name="name" placeholder="Template name" required /></div>
        <div class="col-md-4"><button class="btn btn-outline-primary w-100">Save</button></div>
      </form>
      <?php if (!empty($templates)) { ?>
      <ul class="list-group mt-3">
        <?php foreach ($templates as $tpl) { ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <span><?php echo e($tpl['name']); ?></span>
          <span>
            <a class="btn btn-sm btn-outline-secondary" href="<?php echo e($baseUrl); ?>?route=reports&tpl=<?php echo e((string)$tpl['id']); ?>">Use</a>
            <span class="text-muted">#<?php echo e((string)$tpl['id']); ?></span>
          </span>
        </li>
        <?php } ?>
      </ul>
      <?php } ?>
    </div>
  </div>
</div>
<script>
document.getElementById('tplForm').addEventListener('submit', function(e){
  var container = document.getElementById('tplFieldsContainer');
  container.innerHTML = '';
  var checked = document.querySelectorAll('#reportForm input[name="fields[]"]:checked');
  checked.forEach(function(inp){ var h = document.createElement('input'); h.type = 'hidden'; h.name = 'fields[]'; h.value = inp.value; container.appendChild(h); });
});
</script>