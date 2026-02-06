<?php
$API_KEY = "TA_CLE_API_ICI"; // IPQualityScore, ProxyCheck, etc.
$ip = $_SERVER['REMOTE_ADDR'];

$url = "https://ipqualityscore.com/api/json/ip/$API_KEY/$ip";

$response = file_get_contents($url);
$data = json_decode($response, true);

if (
    $data["vpn"] === true ||
    $data["proxy"] === true ||
    $data["tor"] === true
) {
    header("HTTP/1.1 403 Forbidden");
    die("VPN interdit 🚫<br>Désactive ton VPN pour accéder au site.");
}
?>
