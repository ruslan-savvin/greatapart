<?php

namespace App;

enum ReturnType: string
{
    case MESSAGE = "message";
    case DATA = "data";
    case THROW_EXCEPTION = "throwException";
}
enum ReturnDirection: string
{
    case LOG = "log";
    case USER = "user";
    case RETURNTOCLIENT = "client";
}

class CustomUserException extends \Exception {}

class ReturnData
{
    private static ?ReturnData $instance = null;
    private array $returnArray = [];
    private function __construct() {}
    public string $typeData = "application/json";

    public static function getInstance(): ReturnData
    {
        return self::$instance ??= new self();
    }

    public function setHeader(string $header, string $typeData)
    {
        $this->returnArray["header"][] = $header;
        $this->typeData = $typeData;
    }

    public function getHeader()
    {
        $headers = $this->returnArray["header"] ?? ["Content-Type: application/json; charset=utf-8"];
        if (is_array($headers)) {
            foreach ($headers as $value) {
                header($value);
            }
        }
        return $this->typeData;
    }

    public function set(mixed $data, ReturnType $type, string $sign, ReturnDirection $direction)
    {
        if ($type === ReturnType::DATA) {
            $this->returnArray[$type->value] = $data;
        } elseif ($type === ReturnType::MESSAGE) {
            if ($direction !== ReturnDirection::LOG) {
                if (is_string($data)) {
                    $this->returnArray["message"][] = [$sign, $data];
                } elseif (is_array($data)) {
                    array_unshift($data, $sign);
                    $this->returnArray["message"][] = $data;
                }
            } else {
                $this->returnArray["message"][] = $data;
            }
            $this->returnArray["direction"][] = $direction;
        } elseif ($type === ReturnType::THROW_EXCEPTION) {
            $errorMessage = is_string($data) ? $data : "CustomException";

            if ($direction === ReturnDirection::LOG) {
                throw new \Exception($errorMessage);
            }

            if (is_string($data)) {
                $this->returnArray["message"][] = [$sign, $data];
            } elseif (is_array($data)) {
                array_unshift($data, $sign);
                $this->returnArray["message"][] = $data;
            }
            $this->returnArray["direction"][] = $direction;

            throw new CustomUserException($errorMessage);
        }
    }

    public function get(): array
    {
        return $this->returnArray;
    }

    public function clear(ReturnType $type)
    {
        if ($type === ReturnType::DATA) {
            $this->returnArray[$type->value] = [];
        } else if ($type === ReturnType::MESSAGE or $type === ReturnType::THROW_EXCEPTION) {
            $this->returnArray["message"] = [];
        }
    }

    public function prepare(mixed $ex)
    {
        if (isset($this->returnArray["message"])) {
            foreach ($this->returnArray["direction"] as $i => $dir) {
                if ($dir === ReturnDirection::LOG) {
                    (new Log())->set($this->returnArray["message"][$i]);
                    unset($this->returnArray["message"][$i], $this->returnArray["direction"][$i]);
                }
            }
            $this->returnArray["message"] = array_values($this->returnArray["message"]);
        }
        unset($this->returnArray["direction"]);
        $message = "";
        if ($ex instanceof \Throwable) {


            $steps = array_map(
                fn($t) => basename($t['file'] ?? 'internal') . ':' . ($t['line'] ?? 0) . '->' . ($t['function'] ?? ''),
                $ex->getTrace()
            );

            $message = sprintf(
                "%s: %s | File: %s:%d | Trace: %s",
                get_class($ex),
                $ex->getMessage(),
                $ex->getFile(),
                $ex->getLine(),
                implode(' <- ', $steps)
            );


            (new Log())->set($message);
            http_response_code(500);
        }

        if ($message && !($ex instanceof CustomUserException)) {
            $this->returnArray["message"][] = ["❗ ", "message.system.unexpectedError"];
            if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', 'GatewayPublicData.php')) {
                //$this->returnArray["message"][] = ["footerContacts", "message.system.footerContacts"];
                $phone = "";
                $recordsApartments = DataProvider::getInstance()->read([
                    "queryParams" => [
                        "select" => ["0" => ["action" => "+", "prefix" => "apartments", "columns" => "telefon"]],
                        "tables" => ["apartments"],
                        "where"  => "WHERE apartments.isGeneral IN (1)"
                    ]
                ]);
                $phone = $recordsApartments[0]["telefon"] ?? "";
                $footerData = json_encode(["message.system.footerContacts", $phone, $phone, $phone], JSON_UNESCAPED_UNICODE);
                $this->returnArray["message"][] = ["footerContacts", $footerData];
            }
        }
    }
}
