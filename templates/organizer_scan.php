<div class="row">
  <div class="col-md-6">
    <h2 class="h5">Scan QR</h2>
    <div id="reader" style="width:320px"></div>
    <div class="mt-2">
      <label class="form-label">Manual Token (fallback)</label>
      <input type="text" id="manualToken" class="form-control" placeholder="Paste token if camera unavailable" />
    </div>
    <form id="attendanceForm" method="post" action="<?php echo e($baseUrl); ?>?route=attendance_save" class="mt-3">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>" />
      <input type="hidden" name="token" id="tokenField" />
      <div class="mb-2">
        <label class="form-label">Attendance Type</label>
        <select name="type_id" class="form-select" required>
          <?php foreach ($types as $t) { ?>
          <option value="<?php echo e((string)$t['id']); ?>"><?php echo e($t['name']); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="mb-2">
        <canvas id="sigCanvas" style="border:1px solid #ccc" width="320" height="160"></canvas>
      </div>
      <input type="hidden" name="signature" id="sigData" />
      <div class="d-flex gap-2">
        <button type="button" id="clearSig" class="btn btn-outline-secondary">Clear</button>
        <button class="btn btn-primary">Save Attendance</button>
      </div>
    </form>
  </div>
</div>
<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.2.0/dist/signature_pad.umd.min.js"></script>
<script>
var html5QrCode = new Html5Qrcode('reader');
Html5Qrcode.getCameras().then(function(devices) {
  if (devices && devices.length) { html5QrCode.start(devices[0].id, { fps: 10, qrbox: 250 }, function(text){ document.getElementById('tokenField').value = text; }); }
});
var pad = new SignaturePad(document.getElementById('sigCanvas'));
document.getElementById('clearSig').onclick = function(){ pad.clear(); };
document.getElementById('attendanceForm').onsubmit = function(){ document.getElementById('sigData').value = pad.toDataURL('image/png'); };
document.getElementById('manualToken').addEventListener('input', function(){ document.getElementById('tokenField').value = this.value.trim(); });
</script>