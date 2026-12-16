<?php

//https://beds24.com/api/v2/#/


// 1. Add a new property in Beds24 -> copy Property ID
//    System: Action -> Apartment settings -> Channel manager -> Property key <Channel manager>
//
// 2. Add a new room in Beds24 -> copy Room ID
//    System: Action -> Apartment settings -> Channel manager -> Room number <Channel manager>
//
// 3. Beds24: Settings -> Marketplace -> API -> Generate invite code -> check all boxes -> Generate invite code
//    System: Action -> General settings -> Settings -> Invite code (paste invite code) -> click "Get API key" (permanent API key will appear in the "Beds24 API key" field) -> Save
//
// 4. Webhook setup in Beds24 (Settings -> Properties -> Access -> Booking Webhook):
//    4.1 URL:
//        Prod: https://example.com
//        Dev:  https://example.dev
//    4.2 Custom Header:
//        X-Beds24-Secret-Token: <value from .env BEDS24_SECRET_TOKEN>
//
// 5. Beds24: Prices -> Daily Price Rules -> add prices and set their names according to the table in:
//    System: Action -> Apartment settings -> Channel manager -> Channel manager calendar price
// 6. To access booking webhooks for API V2 they can be enabled under Settings > Properties > Access > Booking webhooks
// 6.1    Webhook Version -> 2- with personal data
//        IMPORTANT: Enable and configure this separately for EACH property in Beds24.

namespace App;

class Bed24
{
    private string $token = "";
    private bool $isChanelManagerUsed = false;
    private array $isApartmentChanelManagerUsed = [];

    public function __construct()
    {
        $dataTemp = [];
        $dataTemp = [
            "queryParams" => [
                "select" => [
                    0 => ["action" => "+", "prefix" => "generalSettings", "columns" => "isChanelManagerUsed"]
                ],
                "tables" => ["generalSettings"],
            ]
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        $this->isChanelManagerUsed = (bool) ($records[0]["isChanelManagerUsed"]);

        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "apartments", "columns" => "roomIdChanelManager,isApartmentChanelManagerUsed,id"],
            ],
            "tables" => ["apartments"]
        ];
        $recordsApartments = DataProvider::getInstance()->read($dataTemp);
        foreach ($recordsApartments as $row) {
            $this->isApartmentChanelManagerUsed[$row["id"]] = [(bool) $row["isApartmentChanelManagerUsed"], $row["roomIdChanelManager"]];
        }
    }

    private function getToken()
    {
        if ($this->token !== "") {
            return;
        }
        $dataTemp = [
            "queryParams" => [
                "select" => [
                    0 => ["action" => "+", "prefix" => "generalSettings", "columns" => "bed24ApiKey"]
                ],
                "tables" => ["generalSettings"],
            ]
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        $refreshToken = $records[0]["bed24ApiKey"];
        $token = $this->getAccessToken($refreshToken);
        $response = $this->authenticationDetails($token);
        $this->token = $token;
    }

    public function isChanelManagerUsed(): bool
    {
        return $this->isChanelManagerUsed;
    }

    public function isChanelManagerApartmentUsed(int $apartmentId): bool
    {
        return $this->isApartmentChanelManagerUsed[$apartmentId][0] ?? false;
    }

    public function getRoomId(int $apartmentId): ?string
    {
        return $this->isApartmentChanelManagerUsed[$apartmentId][1] ?? null;
    }


    public function getRefreshTokenByInviteCode(array $data)
    {
        $inviteCode = $data["queryParams"]["inviteCode"];
        $ch = curl_init("https://beds24.com/api/v2/authentication/setup");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET => true,
            CURLOPT_HTTPHEADER => [
                "code: {$inviteCode}",
                "accept: application/json"
            ],
        ]);
        $response = json_decode(curl_exec($ch), true);
        ReturnData::getInstance()->set($response["refreshToken"], ReturnType::DATA, "", ReturnDirection::USER);
    }


    private function authenticationDetails(string $refreshToken)
    {
        /**
         * curl -X "GET" \
         *"https://beds24.com/api/v2/authentication/details" \
         *-H "accept: application/json" \
         *-H "token: "
         */
        $ch = curl_init("beds24.com/api/v2/authentication/details");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET => true,
            CURLOPT_HTTPHEADER => [
                "token: {$refreshToken}",
                "accept: application/json"
            ],
        ]);
        $response = json_decode(curl_exec($ch), true);
        return $response;
    }

    private function getAccessToken(string $refreshToken)
    {
        /** 
         *curl -X "GET" \
         *"https://beds24.com/api/v2/authentication/token" \
         *-H "accept: application/json" \
         *-H "refreshToken: "*/
        $ch = curl_init("https://beds24.com/api/v2/authentication/token");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET => true,
            CURLOPT_HTTPHEADER => [
                "refreshToken: {$refreshToken}",
                "accept: application/json"
            ],
        ]);
        $response = json_decode(curl_exec($ch), true);
        return $response["token"];
    }

    public function sendToChannel(array $data, string  $type, ?int $apartmentId = null)
    {
        /** 
         *curl -X "POST" \
         *  "https://beds24.com/api/v2/inventory/rooms/calendar" \
         *  -H "accept: application/json" \
         *  -H "token: YOUR_TOKEN_HERE" \
         *  -H "Content-Type: application/json" \
         *  -d "[
         *  {
         *    "roomId": 362067,
         *    "calendar": [
         *      {
         *       "from": "2022-05-20",
         *       "to\": "2022-05-21",
         *       "minStay": 3,
         *       "price_airbnb": 450,
         *       "price_booking": 300,
         *       "numAvail\": 1
         *     }
         *   ]
         * }
         *]"
         */


        /**
         * beds24.com/api/v2/bookings
         * [
         *{
         * "roomId": 1234567,
         * "status": "confirmed",
         * "arrival": "2021-01-01",
         * "departure": "2021-01-05",
         * "numAdult": 2,
         * "numChild": 1,
         * "title": "Mr",
         * "firstName": "John",
         * "lastName": "Doe",
         * "email": "johndoe@example.com",
         * "mobile": 123456789,
         * "address": "123 Fake st",
         * "city": "Melbourne",
         * "state": "Victoria",
         * "postcode": "3000",
         * "country": "Australia"
         *}
         *]
         */
        if ($apartmentId !== null) {
            $data[0]["roomId"] = (int) $this->getRoomId($apartmentId);
        }

        $this->getToken();
        if ($type === "calendar") {
            $ch = curl_init("beds24.com/api/v2/inventory/rooms/calendar");
        } else if ($type === "bookings") {
            $ch = curl_init("beds24.com/api/v2/bookings");
        } else {
            return false;
        }
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                "token: {$this->token}",
                "accept: application/json",
                "Content-Type: application/json",
            ],
        ]);
        $response = json_decode(curl_exec($ch), true);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (is_array($response)) {
            foreach ($response as $item) {
                if (isset($item["success"]) && $item["success"] === false && isset($item["errors"])) {
                    foreach ($item["errors"] as $error) {
                        if (isset($error["message"])) {
                            ReturnData::getInstance()->set(["message.bed24.exportError", $error["message"]], ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
                        }
                    }
                }
            }
        }
        if (isset($response[0]["success"]) && $response[0]["success"] === false) {
            ReturnData::getInstance()->set(["message.bed24.exportError", ""], ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        } else {
            if ($type === "bookings") {
                $dt = $response[0]["new"]["id"] ?? null;
                ReturnData::getInstance()->set($dt, ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);
            }
            ReturnData::getInstance()->set("message.bed24.uploadSuccessful", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }

    public function channelCallback(array $data)
    {
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "bookings", "columns" => "id,canceled"],
            ],
            "tables" => ["bookings"],
            "where" => "WHERE bookings.bookingNumberChannelManager IN (" . $data["booking"]["id"] . ")"
        ];
        $recordsBookings = DataProvider::getInstance()->read($dataTemp);
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "apartments", "columns" => "id"],
            ],
            "tables" => ["apartments"],
            "where" => "WHERE apartments.roomIdChanelManager IN (" . $data["booking"]["roomId"] . ")"
        ];
        $recordsApartments = DataProvider::getInstance()->read($dataTemp);
        if (empty($recordsApartments)) {
            ReturnData::getInstance()->set("Apartment not found for roomId {$data["booking"]["roomId"]}", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        }

        $apartmentId = $recordsApartments[0]["id"];
        if (empty($recordsBookings)) {
            $canceled = null;
        } else {
            $canceled = $recordsBookings[0]["canceled"];
        }
        $keyMapping = [
            "id"           => "bookingNumberChannelManager",
            "bookingTime" => "dateBooking",
            "cancelTime" => "canceled",
            "arrival"      => "dateArrival",
            "departure"    => "dateDeparture",
            "comments"     => "wishes",
            "price"        => "amount",
            "firstName"    => "name",
            "lastName"     => "surname",
            "numAdult" => "countAdultGuest",
            "numChild" => "countChildren"
        ];
        $dataTemp = [];
        $dataTemp["queryData"] = [];
        if (isset($data["booking"]) && is_array($data["booking"])) {
            foreach ($keyMapping as $oldKey => $newKey) {
                if (array_key_exists($oldKey, $data["booking"])) {
                    $finalKey = !empty($newKey) ? $newKey : $oldKey;
                    $dataTemp["queryData"][0][$finalKey] = $data["booking"][$oldKey];
                }
            }
        }
        if (!empty($dataTemp["queryData"][0]["dateBooking"])) {
            $dataTemp["queryData"][0]["dateBooking"] = (new \DateTime($dataTemp["queryData"][0]["dateBooking"]))->format('Y-m-d H:i:s');
        }
        $canceledTime = $dataTemp["queryData"][0]["canceled"] ?? "";
        if (!empty($canceledTime) && $canceledTime !== "string") {
            $dataTemp["queryData"][0]["canceled"] = (new \DateTime($canceledTime))->format('Y-m-d H:i:s');
        } else {
            $dataTemp["queryData"][0]["canceled"] = null;
        }
        if ($data["booking"]["status"] === "confirmed") {
            if (!empty($recordsBookings)) {
                $mes = "Request to reload the reservation {$data["booking"]["id"]}";
                ReturnData::getInstance()->set($mes, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
            }
            $languageId = 1; //EN            
            if (!empty($data["booking"]["country"])) {
                $country = strtoupper(trim($data["booking"]["country"]));
                $languageCode = ($country === 'UA') ? 'UA' : 'EN';
                $dataTempLanguages = [];
                $dataTempLanguages["queryParams"] = [
                    "select" => [
                        "0" => ["action" => "+", "prefix" => "languages", "columns" => "id"],
                    ],
                    "tables" => ["languages"],
                    "where" => "WHERE languages.languageCode IN ('" . $languageCode . "')"
                ];
                $recordsLanguages = DataProvider::getInstance()->read($dataTempLanguages);
                if (!empty($recordsLanguages)) {
                    $languageId = $recordsLanguages[0]["id"];
                }
            }
            $currencyId = 3; //USD
            if (!empty($data["booking"]["channel"])) {
                $dataTempCurrency = [];
                $dataTempCurrency["queryParams"] = [
                    "select" => [
                        "0" => ["action" => "+", "prefix" => "prices", "columns" => "currencyId"],
                    ],
                    "tables" => ["prices"],
                    "where" => "WHERE prices.bookingSystemName IN ('" . $data["booking"]["channel"] . "')" .
                        " AND prices.apartmentId IN (" . $apartmentId . ")"
                ];
                $recordsCurrency = DataProvider::getInstance()->read($dataTempCurrency);
                if (!empty($recordsCurrency)) {
                    $currencyId = $recordsCurrency[0]["currencyId"];
                }
            }
            $dataTemp["queryData"][0]["changed"] = 1;
            $dataTemp["queryData"][0]["iSchannelCallback"] = true;
            $dataTemp["queryData"][0]["apartmentId"] = $apartmentId;
            $dataTemp["queryData"][0]["reservationSource"] = 3;
            $dataTemp["queryData"][0]["languageId"] = $languageId;
            $dataTemp["queryData"][0]["currencyId"] = $currencyId;
            $dataTemp["queryData"][0]["viber"] = "";
            $dataTemp["queryData"][0]["telegram"] = "";
            $dataTemp["queryData"][0]["email"] = "";
            (new BookingManager)->createEditBooking($dataTemp);
        } else if ($data["booking"]["status"] === "cancelled") {
            if (empty($recordsBookings)) {
                $mes = "Request to edit a non-existing reservation {$data["booking"]["id"]}";
                ReturnData::getInstance()->set($mes, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
            }
            if (!empty($canceled) && $canceled !== '0000-00-00 00:00:00') {
                $mes = "Request to cancel an already cancelled reservation {$data["booking"]["id"]}";
                ReturnData::getInstance()->set($mes, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
            }
            $dataTemp["queryData"][0]["changed"] = 3;
            $dataTemp["queryData"][0]["reasonCancellation"] = 1;
            $dataTemp["queryData"][0]["iSchannelCallback"] = true;
            $dataTemp["queryData"][0]["id"] = $recordsBookings[0]["id"];
            (new BookingManager)->cancelBooking($dataTemp);
        } else {
            $mes = "Channel manager data import: Unknown booking status " . ($data["booking"]["status"] ?? "");
            ReturnData::getInstance()->set($mes, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        }
    }
}
