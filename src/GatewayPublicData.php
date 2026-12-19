<?php


namespace App;

require_once __DIR__ . '/../vendor/autoload.php';
$dotenv = \Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        return;
    }
    throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
});


try {
    DataProvider::getInstance()->begin();
    $data = json_decode(file_get_contents('php://input'), true);
    // Check if the script is running via CLI and an argument is provided
    if (php_sapi_name() === 'cli' && isset($argv[1])) {
        //  0 21 * * * cd /var/www/siteName && /usr/bin/php -d output_buffering=4096 /var/www/siteName/src/GatewayPublicData.php "user/scheduled" >/dev/null 2>&1
        $_GET['action'] = $argv[1];
    }
    $action = "";
    $botHandler = null;
    if (isset($_SERVER['HTTP_X_VIBER_CONTENT_SIGNATURE'])) {
        $botHandler = new MessengerBotHandler();
        $viberBot = $botHandler->getViberBotIp();
        $inputData = file_get_contents('php://input');
        $expectedSignature = hash_hmac("sha256", $inputData, $viberBot);
        if (hash_equals($expectedSignature, $_SERVER["HTTP_X_VIBER_CONTENT_SIGNATURE"])) {
            $action = "viber/callback";
        } else {
            $mes = "(Viber) Verification failed: cryptographic signature mismatch ";
            ReturnData::getInstance()->set($mes, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        }
    } else if (isset($_SERVER["HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN"]) && $_SERVER["HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN"] === $_ENV["TELEGRAM_BOT_API_SECRET_TOKEN"]) {
        $action = "telegram/callback";
    } else if (isset($_SERVER["HTTP_X_BEDS24_SECRET_TOKEN"]) && $_SERVER["HTTP_X_BEDS24_SECRET_TOKEN"] === $_ENV["BEDS24_SECRET_TOKEN"]) {
        $action = "channel/callback";
    }
    if (!$action) {
        $action = $data["action"] ?? $_GET["action"];
    }
    $routes = [
        "reference/notAuthorization/fetch" => fn() => (new DataProcessor())->referenceNotAuthorizationFetch($data),
        "environment/notAuthorization/fetch" => fn() => (new DataProcessor())->getEnvironment(),
        "user/checkSession" => fn() => (new Authorization())->checkSession(true),
        "user/getPassword" => fn() => (new Authorization())->getPassword($data),
        "user/setAuthorization" => fn() => (new Authorization())->setAuthorization($data),
        "payments/callback" => fn() => (new WayForPay())->paymentsCallback($data),
        "telegram/callback" => fn() => (new MessengerBotHandler())->telegramCallback($data),
        "viber/callback" => fn() => $botHandler->viberCallback($data),
        "channel/callback" => fn() => (new Bed24())->channelCallback($data),
        "templates/modalWindow" => fn() => (new \App\Templates\TemplateModalWindow())->getTemplateModalWindow(),
        "templates/bookingPage" => fn() => (new \App\Templates\TemplateBooking())->getTemplateBookingPage(),
        "templates/onlineCheckin" => fn() => (new \App\Templates\TemplateOnlineCheckin())->getOnlineCheckinPage(),
        "templates/cancelBooking" => fn() => (new \App\Templates\TemplateCancelBooking())->getCancelBookingPage(),
        "booking/previewCost" => fn() => (new BookingManager())->getBookingPreviewCost($data),
        "booking/createBooking" => fn() => (new BookingManager())->createBooking($data),
        "booking/requestOneTimeCode" => fn() => (new BookingManager())->requestOneTimeCode($data),
        "booking/onlineCheckin" => fn() => (new BookingManager())->onlineCheckin($data),
        "booking/onlineCancelBooking" => fn() => (new BookingManager())->onlineCancelBooking($data),
        "user/scheduled" => function () use ($data) {
            // Block execution from a browser (CLI only)
            if (php_sapi_name() !== 'cli') {
                http_response_code(403);
                ReturnData::getInstance()->set("Access denied", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
            }
            return (new SystemManager())->scheduled($data);
        },
    ];
    $handler = $routes[$action] ?? ReturnData::getInstance()->set("Unknown action: " . $action, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
    $handler();
    DataProvider::getInstance()->commit();
    ReturnData::getInstance()->prepare(null);
} catch (\Throwable $exception) {
    DataProvider::getInstance()->rollback();
    ReturnData::getInstance()->prepare($exception);
    if (isset($_SERVER["HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN"]) || isset($_SERVER["HTTP_X_VIBER_CONTENT_SIGNATURE"])) {
        http_response_code(200);
    }
}
ob_clean();
$typeHeader = ReturnData::getInstance()->getHeader();
if ($typeHeader === "application/json") {
    echo json_encode(ReturnData::getInstance()->get(), JSON_UNESCAPED_UNICODE);
} else if ($typeHeader === "text/html" || $typeHeader === "application/pdf") {
    echo ReturnData::getInstance()->get()["data"];
}
exit;
