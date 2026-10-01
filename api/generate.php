<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type:application/json; charset:UTF-8");

require_once __DIR__ . "/../lib/phpqrcode/qrlib.php";
require_once __DIR__ . "/../service/logger.php";

$folder = __DIR__ . "/../img/qrcode/";

$ipUser = $_SERVER["REMOTE_ADDR"];
$loginTime = date("d/m/Y H:i");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => false,
        "message" => "Method not allowed"
    ]);
    exit();
}

try {
    $datasPost = json_decode(file_get_contents("php://input"), true);
    $url = htmlspecialchars($datasPost["url"]) ?? "";

    if($url == "") throw new Exception("Veuillez renseigner une url");

    $nameFileGenerated = uniqid() . "_" . date("Y_m_d_H_i") . '.png';
    $fileGenerated = $folder . $nameFileGenerated;

    QRcode::png($url, $fileGenerated, QR_ECLEVEL_L, 10);

    if (file_exists($fileGenerated)) {
        $response["status"] = true;
        $response["nameFileGenerated"] = $nameFileGenerated;
        $message = $ipUser . " -> " . $loginTime . " -->success\n";
        writeLog($message);
    } else {
        $response["status"] = false;
        $response["nameFileGenerated"] = $nameFileGenerated;
        $message = $ipUser . " -> " . $loginTime . " -->false\n";
        writeLog($message);
    }

    echo json_encode($response);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);

    $message = $ipUser . " -> " . $loginTime . " -->false | Exception \n";
    writeLog($message);
}
