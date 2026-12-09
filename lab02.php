<?php
$rates = ['THB'=>1,'USD'=>0.03,'JPY'=>5,'HKD'=>0.23,'EUR'=>0.028,'GBP'=>0.024,'CNY'=>0.21];
$names = ['THB'=>'บาทไทย','USD'=>'ดอลลาร์สหรัฐ','JPY'=>'เยนญี่ปุ่น','HKD'=>'ดอลลาร์ฮ่องกง','EUR'=>'ยูโร','GBP'=>'ปอนด์อังกฤษ','CNY'=>'หยวนจีน'];
$amount = filter_var($_POST['amount'] ?? '', FILTER_VALIDATE_FLOAT);
$from = $_POST['from_currency'] ?? 'THB';
$to = $_POST['to_currency'] ?? 'USD';
$from = array_key_exists($from, $rates) ? $from : 'THB';
$to = array_key_exists($to, $rates) ? $to : 'USD';
$result = ($amount !== false && $amount >= 0) ? number_format($amount / $rates[$from] * $rates[$to], 2) : '';
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="th"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>LAB-02 | Currency Converter</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{background:#eef2f8}.currency{display:block;border:1px solid #dce3ed;border-radius:9px;padding:10px 12px;cursor:pointer}.currency:has(input:checked){background:#e7efff;border-color:#0d6efd}.shell{max-width:760px}.result{background:#eef5ff!important;font-size:1.5rem;font-weight:700;color:#164bb5}</style></head>
<body><main class="container shell py-5"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4 p-md-5"><span class="text-primary fw-bold small">LAB-02 / PHP</span><h1 class="h2 mt-2">Currency Converter</h1><p class="text-secondary">โปรแกรมคำนวณอัตราแลกเปลี่ยนเงินตรา</p><form method="POST" action="lab02.php"><label for="amount" class="form-label fw-semibold">จำนวนเงิน</label><input class="form-control form-control-lg mb-4" type="number" name="amount" id="amount" min="0" step="any" required placeholder="กรอกจำนวนเงิน" value="<?= e($amount === false ? '' : $amount) ?>"><div class="row g-4 mb-4">
<?php foreach (['from_currency'=>'สกุลเงินต้นทาง','to_currency'=>'สกุลเงินปลายทาง'] as $field=>$label): ?>
<fieldset class="col-12 col-sm-6"><legend class="h6 fw-bold"><?= e($label) ?></legend><div class="d-grid gap-2">
<?php foreach ($names as $code=>$name): ?><label class="currency"><input class="form-check-input me-2" type="radio" name="<?= e($field) ?>" value="<?= e($code) ?>" <?= $code === ($field === 'from_currency' ? $from : $to) ? 'checked' : '' ?> required><strong><?= e($code) ?></strong> <span class="small text-secondary"><?= e($name) ?></span></label><?php endforeach; ?>
</div></fieldset><?php endforeach; ?></div><label for="result" class="form-label fw-semibold">ผลลัพธ์ (<?= e($to) ?>)</label><input type="text" id="result" class="form-control result mb-4" value="<?= e($result) ?>" readonly placeholder="0.00"><div class="d-flex gap-2"><button type="submit" class="btn btn-primary flex-fill">คำนวณ (Submit)</button><button type="reset" class="btn btn-outline-secondary flex-fill" onclick="window.location.href='lab02.php'">ล้างข้อมูล (Reset)</button></div></form><p class="small text-secondary mt-4 mb-0">ใช้อัตราแลกเปลี่ยนคงที่สำหรับแบบฝึกหัด โดยอ้างอิง THB = 1</p></div></div></main></body></html>
