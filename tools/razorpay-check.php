<?php
// Command-line only: checks the server's Razorpay settings WITHOUT creating any order or payment.
//   php tools/razorpay-check.php
// Confirms the Key ID and Key Secret are a valid pair from the same Razorpay account and mode (a read-only
// API call), and that a separate webhook secret is set. Never prints a secret.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../api/bootstrap.php';
require __DIR__ . '/../api/payment-lib.php';

$fail = 0;
function line(bool $ok, string $msg): void { global $fail; if (!$ok) $fail++; echo ($ok ? '[ OK ] ' : '[FAIL] '), $msg, "\n"; }

$cfg = razorpay_config();
if (!$cfg) { line(false, 'razorpay_key_id / razorpay_key_secret missing or CHANGE_ME: checkout offers Cash on Delivery only.'); exit(1); }

$mode = match (true) { str_starts_with($cfg['key_id'], 'rzp_live_') => 'LIVE', str_starts_with($cfg['key_id'], 'rzp_test_') => 'TEST', default => '' };
line($mode !== '', 'Key ID ' . $cfg['key_id'] . ($mode ? " => $mode mode" : ' does not start with rzp_live_ or rzp_test_'));
$ws = $cfg['webhook_secret'];
line($ws !== '' && !str_starts_with($ws, 'CHANGE_ME'), 'Webhook secret is set');
line($ws !== $cfg['key_secret'], 'Webhook secret differs from the API Key Secret');
line(function_exists('curl_init'), 'PHP curl extension available');

if (function_exists('curl_init')) {
    $ch = curl_init($cfg['api_base'] . '/v1/orders?count=1');                    // read-only list call
    curl_setopt_array($ch, [CURLOPT_USERPWD => $cfg['key_id'] . ':' . $cfg['key_secret'], CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_TIMEOUT => 15]);
    curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    line($code === 200, $code === 200 ? 'Razorpay accepted the Key ID + Key Secret pair'
        : ($code === 401 ? 'Razorpay rejected the keys (HTTP 401): Key ID and Key Secret are not a pair from the same account/mode'
                         : "Could not reach Razorpay (HTTP $code)"));
}
echo $fail ? "\n$fail check(s) failed.\n" : "\nAll checks passed. Mode: $mode.\n";
exit($fail ? 1 : 0);
