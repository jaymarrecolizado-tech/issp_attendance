<div class="row">
  <div class="col-md-6">
    <h2 class="h4">Pre-Registration</h2>
    <form method="post" action="<?php echo e($baseUrl); ?>?route=register_submit">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
      <div class="mb-3">
        <label class="form-label">Event</label>
        <select name="event_id" id="eventSelect" class="form-select" required>
          <option value="">Select event</option>
          <?php foreach ($events as $ev) { ?>
            <option value="<?php echo e((string)$ev['id']); ?>"><?php echo e($ev['name']); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required /></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required /></div>
      <div class="mb-3"><label class="form-label">Department</label><input class="form-control" name="department" required /></div>
      <div class="mb-3"><label class="form-label">Position</label><input class="form-control" name="position" required /></div>
      <div class="mb-3">
        <?php $q = captcha_question(); ?>
        <label class="form-label">CAPTCHA: <?php echo e($q); ?></label>
        <input class="form-control" name="captcha" required />
      </div>
      <div id="customFields"></div>
      <button class="btn btn-success">Submit</button>
    </form>
  </div>
</div>
<script>
function renderFields(fields) {
  var wrap = document.getElementById('customFields');
  wrap.innerHTML = '';
  fields.forEach(function(f){
    var div = document.createElement('div'); div.className = 'mb-3';
    var label = document.createElement('label'); label.className = 'form-label'; label.textContent = f.name;
    var input;
    if (f.type === 'select' && f.options) {
      input = document.createElement('select'); input.className = 'form-select'; input.name = 'fields[' + f.id + ']';
      var opts = (f.options || '').split(',');
      opts.forEach(function(o){ var opt = document.createElement('option'); opt.value = o.trim(); opt.textContent = o.trim(); input.appendChild(opt); });
    } else {
      input = document.createElement('input'); input.className = 'form-control'; input.name = 'fields[' + f.id + ']'; input.type = f.type === 'number' ? 'number' : (f.type === 'date' ? 'date' : 'text');
    }
    div.appendChild(label); div.appendChild(input); wrap.appendChild(div);
  });
}
var base = document.getElementById('baseUrl').value;
var sel = document.getElementById('eventSelect');
sel.addEventListener('change', function(){
  var id = sel.value || '0';
  fetch(base + '?route=event_fields_json&event_id=' + encodeURIComponent(id)).then(function(r){ return r.json(); }).then(function(json){ renderFields(json); });
});
document.addEventListener('DOMContentLoaded', function(){
  var initial = <?php echo json_encode($globalFields ?? []); ?>;
  renderFields(initial);
});
</script>