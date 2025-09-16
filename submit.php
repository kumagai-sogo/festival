<?php
// ▼設定：GAS WebアプリのURL（後述のGASをデプロイ後に入れる）
const GAS_ENDPOINT = 'https://script.google.com/macros/s/AKfycbxxLSiszn71Zf8YlN_cAuf8xsKYiYTl7Kcxq_YV45qtrHXWfi1_Q3BJD9PZIeAXPDqWDQ/exec';

session_start();

// 二重送信を避けるためキャッシュさせない（任意だが推奨）
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// CSRF
if (empty($_POST['csrf_token']) || empty($_SESSION['token']) || !hash_equals($_SESSION['token'], $_POST['csrf_token'])) {
    http_response_code(400);
    exit('Bad Request (CSRF)');
}

// ★ ワンタイム nonce チェック（必須）
if (empty($_POST['form_nonce']) || empty($_SESSION['form_nonce']) || !hash_equals($_SESSION['form_nonce'], $_POST['form_nonce'])) {
    // 既に使用済みフォームや戻る→再送信、更新で来た場合にここでブロック
    http_response_code(409); // Conflict
    // フラッシュメッセージを出したければ使う
    $_SESSION['flash_error'] = '同じ内容の再送信はできません。アンケート画面からやり直してください。';
    header('Location: survey.php', true, 303);
    exit;
}
// ★ 使い捨て（ここで破棄！）
unset($_SESSION['form_nonce']);

// ハニーポット
if (!empty($_POST['company'])) {
    http_response_code(400);
    exit('Bad Request');
}

// 値の取得（省略せず既存通り）
$gender       = $_POST['q1_gender'] ?? '';
$party        = $_POST['q2_party'] ?? '';
$favoritesArr = (isset($_POST['q3_favorites']) && is_array($_POST['q3_favorites'])) ? $_POST['q3_favorites'] : [];
$satisfaction = $_POST['q4_satisfaction'] ?? '';
$comment      = $_POST['q5_comment'] ?? '';

// 必須チェック（念のためサーバ側でも）
$errors = [];
if ($gender === '')       $errors[] = 'Q1は必須です。';
if ($party === '')        $errors[] = 'Q2は必須です。';
if ($satisfaction === '') $errors[] = 'Q4は必須です。';

if ($errors) {
    $_SESSION['flash_error'] = implode("\n", $errors);
    header('Location: survey.php', true, 303);
    exit;
}

$favorites = implode(' / ', array_map('trim', $favoritesArr));

$payload = [
    'timestamp'    => date('Y-m-d H:i:s'),
    'gender'       => $gender,
    'party'        => $party,
    'favorites'    => $favorites,
    'satisfaction' => $satisfaction,
    'comment'      => $comment,
    'ip'           => $_SERVER['REMOTE_ADDR'] ?? '',
    'ua'           => $_SERVER['HTTP_USER_AGENT'] ?? '',
];

// GASへPOST
$json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$ch = curl_init(GAS_ENDPOINT);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => $json,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
]);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err      = curl_error($ch);
curl_close($ch);

if ($response === false || $httpcode >= 400) {
    error_log('GAS POST failed: code=' . $httpcode . ' err=' . $err . ' resp=' . $response);
    $_SESSION['flash_error'] = '送信中にエラーが発生しました。時間をおいて再度お試しください。';
    header('Location: survey.php', true, 303);
    exit;
}

// 送信成功 → PRGでThanksへ
$_SESSION['flash_success'] =
    "アンケートへのご協力ありがとうございました。\n"
    . "アンケートにご協力いただいた方にBOXティッシュをプレゼントしております。この画面をショップブースでご提示ください。";
header('Location: thanks.php', true, 303);
exit;
