<div class="row">
  <div class="col-md-6">
    <h2 class="h4">Registration Successful</h2>
    <p>Save or scan this QR code.</p>
    <div id="qrcode" class="border p-3"></div>
    <p class="mt-3">Token: <code><?php echo e($token); ?></code></p>
    <button id="downloadQR" class="btn btn-outline-primary">Download</button>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.4/build/qrcode.min.js"></script>
<script>
var t = '<?php echo e($token); ?>';
var c = document.getElementById('qrcode');
QRCode.toCanvas(document.createElement('canvas'), t, { width: 256 }, function (err, canvas) {
  if (!err) { c.appendChild(canvas); }
});
document.getElementById('downloadQR').onclick = function() {
  var canvas = c.querySelector('canvas'); if (!canvas) return;
  var a = document.createElement('a');
  a.href = canvas.toDataURL('image/png');
  a.download = 'qr.png';
  a.click();
};
</script>