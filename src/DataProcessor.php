<?php



namespace App;

class DataProcessor
{
    public function __construct() {}

    public function referenceNotAuthorizationFetch(array $data)
    {
        $alias = $data["queryParams"]["tables"][0] ?? "";
        switch ($alias) {
            case "localization":
                $data["queryParams"] = [
                    "select" => [
                        0 => ["action" => "+", "prefix" => "localization", "columns" => "textKey,textValue,languageId,apartmentId"]
                    ],
                    "tables" => ["localization"],
                    "where" => $data["queryParams"]["where"],
                    "buildMap" => [["textKey", "languageId", "apartmentId"], ["textValue"]]
                ];
                break;
            case "languages":
                $data["queryParams"] = [
                    "select" => [
                        0 => ["action" => "+", "prefix" => "languages", "columns" => "id,languageName, languageCode, flag, adminPanel, isDefault"]
                    ],
                    "tables" => ["languages"],
                    "where" => "WHERE languages.isDelete <> 1",
                    "orderBy" => "ORDER BY languages.isDefault DESC",
                    "buildMap" => [["id"], ["flag", "languageName", "adminPanel", "languageCode", "isDefault"]]
                ];
                break;
            case "currencies":
                $data["queryParams"] = [
                    "select" => [
                        0 => ["action" => "+", "prefix" => "currencies", "columns" => "id,currencyCode, currencySign,currencyExchangeRates"]
                    ],
                    "tables" => ["currencies"],
                    "where" => "WHERE currencies.isDelete <> 1",
                    "buildMap" => [["id"], ["currencySign", "currencyCode", "currencyExchangeRates"]]
                ];
                break;
            case "apartments":
                $data["queryParams"] = [
                    "select" => [
                        0 => ["action" => "+", "prefix" => "apartments", "columns" => "id, apartmentName,periodLength,maxChildren,maxGuest"]
                    ],
                    "tables" => ["apartments"],
                    "where" => "WHERE apartments.isDelete <> 1",
                    "orderBy" => "ORDER BY apartments.apartmentName ASC",
                    "buildMap" => [["id"], ["apartmentName", "periodLength", "maxChildren", "maxGuest"]]
                ];
                break;
            case "generalSettings":
                $records = [
                    0 => [
                        "captchaSitekey" => $_ENV["RECAPTCHA_SITE_KEY"]
                    ]
                ];
                ReturnData::getInstance()->set($records, ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);
                return;
                break;
            case "booking":
                $apartmentId = (int)$data["apartmentId"];
                $dbDate = $data["dbDate"];
                $data = [];
                $data["queryParams"] = [
                    'select' => [
                        0 => [
                            'action' => '+',
                            'prefix' => 'calendar',
                            'columns' => 'id,dateCalendar,price,minimumDays',
                        ],
                        1 => [
                            'action' => '+',
                            'prefix' => '',
                            'columns' => "CASE 
                                WHEN calendar.price IS NULL OR calendar.price <= 0 
                                  OR calendar.minimumDays IS NULL OR calendar.minimumDays <= 0 
                                  OR calendar.closed <> 0 
                                  OR b_stay.id IS NOT NULL THEN 0
                                WHEN b_out.id IS NOT NULL AND b_in.id IS NOT NULL THEN 0
                                WHEN b_out.id IS NOT NULL AND b_in.id IS NULL THEN 2
                                WHEN b_out.id IS NULL AND b_in.id IS NOT NULL THEN 3
                                ELSE 1
                            END AS available",
                        ],
                    ],
                    'tables' => ['calendar'],
                    'join' => "LEFT JOIN bookings AS b_out 
                                 ON calendar.apartmentId = b_out.apartmentId 
                                 AND b_out.dateDeparture = calendar.dateCalendar 
                                 AND b_out.canceled IS NULL
                               LEFT JOIN bookings AS b_in 
                                 ON calendar.apartmentId = b_in.apartmentId 
                                 AND b_in.dateArrival = calendar.dateCalendar 
                                 AND b_in.canceled IS NULL
                               LEFT JOIN bookings AS b_stay 
                                 ON calendar.apartmentId = b_stay.apartmentId 
                                 AND calendar.dateCalendar > b_stay.dateArrival 
                                 AND calendar.dateCalendar < b_stay.dateDeparture 
                                 AND b_stay.canceled IS NULL",
                    'where' => "WHERE calendar.apartmentId IN ({$apartmentId}) AND calendar.dateCalendar > '{$dbDate}'",
                    'buildMap' => [
                        ['dateCalendar'],
                        ['id', 'dateCalendar', 'price', 'available', 'minimumDays'],
                    ],
                ];
                break;

            default:
                ReturnData::getInstance()->set("Table `$alias` is not available for public access", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        }
        $records = DataProvider::getInstance()->read($data);
        unset($data["queryParams"]); // security: do not return the query structure                
        ReturnData::getInstance()->set($records, ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);
    }

    public function getEnvironment()
    {
        $records = ["0" => ["environment" => DataProvider::getInstance()->environment]];
        ReturnData::getInstance()->set($records, ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);
    }

    public function referenceAuthorizationFetch(array $data)
    {
        $records = DataProvider::getInstance()->read($data);
        ReturnData::getInstance()->set($records, ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);
    }

    public function logFetch(array $data): void
    {
        $limit = $data["queryParams"]["limit"];
        $filePath = dirname(__DIR__) . "/log/log.txt";
        $content = @file_get_contents($filePath);
        $logs = json_decode((string) $content, true) ?: [];
        $records = array_slice($logs, 0, str_ireplace("LIMIT", "", $limit));
        ReturnData::getInstance()->set($records, ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);
    }

    public function referenceAuthorizationSave(array $data)
    {
        DataProvider::getInstance()->save($data);
        ReturnData::getInstance()->set("message.system.save", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }

    public function imageAuthorizationSave(array $data)
    {
        $uploadDir = dirname(__DIR__) . "/images/gallery/";
        $queryData = json_decode($data["queryData"], true);
        $actions = [
            "add"  => ["table" => $data["table"],  "queryData" => []],
            "edit" => ["table" => $data["table"],  "queryData" => []],
            "del"  => ["table" => $data["table"],  "queryData" => []],
        ];
        foreach ($queryData as $item) {
            $isBlob = str_starts_with($item["dataSrcset"] ?? "", "blob:");
            $hasId = isset($item["id"]);
            $status = (int)($item["changed"] ?? 0);
            if ($status !== 2 && !$hasId && $isBlob) {
                $actions["add"]["queryData"][] = $item;
            } elseif ($status === 3 && $hasId && !$isBlob) {
                $actions["edit"]["queryData"][] = $item;
            } elseif ($status === 2 && $hasId && !$isBlob) {
                $actions["del"]["queryData"][] = $item;
            }
        }
        if (!empty($actions["add"]["queryData"])) $this->processAddition($actions["add"], $uploadDir);
        if (!empty($actions["edit"]["queryData"])) $this->processEdition($actions["edit"]);
        if (!empty($actions["del"]["queryData"])) $this->processDeletion($actions["del"], $uploadDir);
        if (empty($actions["add"]["queryData"]) && empty($actions["edit"]["queryData"]) && empty($actions["del"]["queryData"])) {
            ReturnData::getInstance()->set("The data array is empty", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        } else {
            ReturnData::getInstance()->set("message.system.save", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }

    private function processAddition(array $dataAdd, string $uploadDir)
    {
        $files = array_values($_FILES);
        // Loop through the uploaded photos data
        foreach ($dataAdd["queryData"] as &$item) {
            $parts = explode("/", $item["dataSrcset"]);
            $fullPath = end($parts);
            foreach (array_values($_FILES) as $file) {
                if (isset($file["name"]) && strpos($file["name"], $fullPath) !== false) {
                    // Add temporary Path data to the new photos
                    $item["tmp_name"] = $file["tmp_name"];
                    $item["fullPath"] = $fullPath;
                    $item["ordering"] = 0;
                    $item["size"] = 0;
                    $item["type"] = "webp";
                    break;
                }
            }
            unset($item["dataSrcset"]);
        }
        unset($item);
        /**
         * @var array $dataAdd["queryData"]
         * [             
         *   "tmp_name"      => "D:\OSPanel\temp\upload\php8878.tmp",                          
         *   "changed"       => 1
         *   "type"          => "webp", 
         *   "apartmentId" => "1",
         *   "originalId"          => "0a0da3f8-639c-4a47-a6e0-f1d63c1e7ff6",
         * ]
         */
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "imageResizes", "columns" => "resize,id AS resizeId"],
            ],
            "tables" => ["imageResizes"],
        ];
        $recordsResize = DataProvider::getInstance()->read($dataTemp);
        if (count($recordsResize) === 0) {
            $dataTemp = [];
            $dataTemp = [
                "table" => "imageResizes",
                "queryData" => [
                    "0" => ["changed" => 1, "resize" => -1]
                ]
            ];
            DataProvider::getInstance()->save($dataTemp);
            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => ["0" => ["action" => "+", "prefix" => "imageResizes", "columns" => "resize,id AS resizeId"]],
                "where" => "WHERE imageResizes.resize = -1",
                "tables" => ["imageResizes"]
            ];
            $recordsResize = DataProvider::getInstance()->read($dataTemp);
        }
        /**
         * Duplicate queryData items for each record in recordsResize 
         * to prepare individual records for database insertion.
         */
        $dataTemp = [];
        // Loop through the uploaded photos data
        foreach ($dataAdd["queryData"] as $item) {
            // Loop through the resize data
            foreach ($recordsResize as $resize) {
                $item["resizeId"] = $resize["resizeId"];
                $dataTemp["queryData"][] = $item;
            }
        }
        $dataTemp["table"] = "images";
        DataProvider::getInstance()->save($dataTemp);
        // Get the auto-increment ID field from the database to generate filenames for the new photos
        $dataTemp = [];
        $fullPath = implode(",", array_unique(array_column($dataAdd["queryData"], "fullPath")));
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "images", "columns" => "id,fullPath,type,tmp_name"],
                "1" => ["action" => "+", "prefix" => "imageResizes", "columns" => "resize"]
            ],
            "tables" => ["images", "imageResizes"],
            "where" => "WHERE images.fullPath IN (" . $fullPath . ")",
            "join" => "LEFT JOIN `imageResizes` ON images.resizeId = imageResizes.id"
        ];
        $recordsImages = DataProvider::getInstance()->read($dataTemp);
        $fullPathMap = [];
        foreach ($recordsImages as $img) {
            if ((int)$img["resize"] === -1) {
                $fullPathMap[$img["tmp_name"]] = $img["id"];
            }
        }
        // Use database auto-increment IDs to form filenames for new images
        foreach ($recordsImages as &$item) {
            $id = $item["id"];
            $resize = (int)$item["resize"];
            $item["changed"] = 3;
            $finalPath = $uploadDir . $id . ".webp";
            if ($resize === -1) {
                copy($item["tmp_name"], $finalPath);
                list($item["width"], $item["height"]) = getimagesize($finalPath);
                $item["originalId"] = $id;
            } else {
                $src = imagecreatefromstring(file_get_contents($item["tmp_name"]));
                $dest = imagescale($src, $resize);
                imagewebp($dest, $finalPath, 80);
                $item["width"] = imagesx($dest);
                $item["height"] = imagesy($dest);
                $item["originalId"] = $fullPathMap[$item["tmp_name"]];
            }
            $item["tmp_name"] = "";
            $item["size"] = filesize($finalPath);
        }
        unset($item);
        foreach ($recordsImages as &$row) {
            unset($row['resize']);
        }
        unset($row);
        $dataTemp = [];
        $dataTemp["table"] = "images";
        $dataTemp["queryData"] = $recordsImages;
        DataProvider::getInstance()->save($dataTemp);
    }

    private function processEdition(array $dataEdit)
    {
        DataProvider::getInstance()->save($dataEdit);
    }

    private function processDeletion(array $dataDel, string $uploadDir)
    {
        $uniqueIds = [];
        foreach ($dataDel["queryData"] as $item) {
            $filePath = $uploadDir . $item["id"] . "." . $item["type"];
            if (file_exists($filePath) && is_file($filePath)) {
                unlink($filePath);
            }
            if (!in_array($item["id"], $uniqueIds)) {
                $uniqueIds[] = $item["originalId"];
            }
        }
        $id = implode(",", $uniqueIds);
        $where = ["changed" => 4, "where" => "WHERE images.id IN (" . $id . ")"];
        $dataTemp = [
            "table" => "images",
            "queryData" => [
                "0" => array_merge($where)
            ]
        ];
        DataProvider::getInstance()->save($dataTemp);
    }

    public function imageResizesAuthorizationSave(array $data)
    {
        $uploadDir = dirname(__DIR__) . "/images/gallery/";
        $actions = [
            "add" => ["table" => $data["table"],  "queryData" => []],
            "del" => ["table" => $data["table"],  "queryData" => []],
            "edit" => ["table" => $data["table"],  "queryData" => []],
        ];
        foreach ($data["queryData"] as $item) {
            $hasId = isset($item["id"]);
            $status = (int)($item["changed"] ?? 0);
            if ($status === 1 && !$hasId) {
                $actions["add"]["queryData"][] = $item;
            } elseif ($status === 2 && $hasId) {
                if (isset($item["resize"])) {
                    $actions["del"]["queryData"][] = $item;
                }
            } elseif ($status === 3 && $hasId) {
                $actions["edit"]["queryData"][] = $item;
            }
        }
        if (!empty($actions["add"]["queryData"])) $this->processResizesAddition($actions["add"], $uploadDir);
        if (!empty($actions["del"]["queryData"])) $this->processResizesDeletion($actions["del"], $uploadDir);
        if (!empty($actions["edit"]["queryData"])) DataProvider::getInstance()->save($actions["edit"]);
        if (empty($actions["add"]["queryData"]) && empty($actions["del"]["queryData"]) && empty($actions["edit"]["queryData"])) {
            ReturnData::getInstance()->set("The data array is empty", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        } else {
            ReturnData::getInstance()->set("message.system.save", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }

    private function processResizesAddition(array $dataAdd, string $uploadDir)
    {
        //save to imageResizes
        DataProvider::getInstance()->save($dataAdd);

        $resizes = implode(",", array_unique(array_column($dataAdd["queryData"], "resize")));
        $dataTemp["queryParams"] = [
            "select" => [
                0 => ["action" => "+", "prefix" => "imageResizes", "columns" => "*"]
            ],
            "tables" => ["imageResizes"],
            "join" => "",
            "where" => "WHERE imageResizes.resize IN (" . $resizes . ") ",
            "groupBy" => "",
            "orderBy" => "",
            "limit" => "",
            "buildMap" => []
        ];
        $recordsResizes = DataProvider::getInstance()->read($dataTemp);
        // Get records for all original images (resize = -1) from the database
        $dataTemp["queryParams"] = [
            "select" => [
                0 => ["action" => "+", "prefix" => "images", "columns" => "id,type,fullPath,apartmentId"]
            ],
            "tables" => ["images", "imageResizes"],
            "join" => "LEFT JOIN `imageResizes` ON images.resizeId = imageResizes.id",
            "where" => "WHERE imageResizes.resize = -1",
            "groupBy" => "",
            "orderBy" => "",
            "limit" => "",
            "buildMap" => []
        ];
        $recordsImagesOriginal = DataProvider::getInstance()->read($dataTemp);
        // Duplicate data records to save each resize version in the database
        $queryDataFull = [];
        // Loop through the original photos data
        foreach ($recordsImagesOriginal as $recordOriginal) {
            // Loop through the resize data
            foreach ($recordsResizes as $resize) {
                $item = $recordOriginal;
                $item["tmp_name"] = $uploadDir . $recordOriginal["id"] . "." . $recordOriginal["type"];
                $item["ordering"] = 0;
                $item["size"] = 0;
                $item["changed"] = 1;
                $item["originalId"] = $recordOriginal["id"];
                $item["resizeId"] = $resize["id"];
                unset($item["id"]);
                $queryDataFull[] = $item;
            }
        }
        if (count($queryDataFull) === 0) {
            return;
        }
        $dataTemp = [];
        $dataTemp["table"] = "images";
        $dataTemp["queryData"] = $queryDataFull;
        DataProvider::getInstance()->save($dataTemp);
        // Get the auto-increment ID field from the database to generate filenames for the new photos
        $dataTemp = [];
        $fullPath = implode(",", array_unique(array_column($queryDataFull, "fullPath")));
        $resizeId = implode(",", array_unique(array_column($queryDataFull, "resizeId")));
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "images", "columns" => "id,originalId,resizeId,type,tmp_name"],
                "1" => ["action" => "+", "prefix" => "imageResizes", "columns" => "resize"]
            ],
            "tables" => ["images", "imageResizes"],
            "join" => "LEFT JOIN `imageResizes` ON images.resizeId = imageResizes.id",
            "where" => "WHERE imageResizes.resize <> -1 AND images.fullPath IN (" . $fullPath . ") AND images.resizeId IN (" . $resizeId . ")"
        ];
        $recordsImages = DataProvider::getInstance()->read($dataTemp);
        // Iterate through images to generate resized versions in WebP format and update their metadata
        foreach ($recordsImages as &$item) {
            $id = $item["id"];
            $resize = (int)$item["resize"];
            $item["changed"] = 3;
            $src = imagecreatefromstring(file_get_contents($item["tmp_name"]));
            $dest = imagescale($src, $resize);
            $finalPath = $uploadDir . $id . ".webp";
            imagewebp($dest, $finalPath, 80);
            $item["width"] = imagesx($dest);
            $item["height"] = imagesy($dest);
            $item["size"] = filesize($finalPath);
            $item["tmp_name"] = "";
        }
        unset($item);
        foreach ($recordsImages as &$row) {
            unset($row['resize']);
        }
        unset($row);
        $dataTemp = [];
        $dataTemp["table"] = "images";
        $dataTemp["queryData"] = $recordsImages;
        DataProvider::getInstance()->save($dataTemp);
    }

    private function processResizesDeletion(array $dataDel, string $uploadDir)
    {
        $hasResizeValue = !empty(array_filter($dataDel["queryData"], fn($row) => (int)($row['resize'] ?? null) === -1));
        if ($hasResizeValue === true) {
            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => ["0" => ["action" => "+", "prefix" => "imageResizes", "columns" => "id"]],
                "tables" => ["imageResizes"],
                "where"  => "WHERE imageResizes.resize <> -1"
            ];
            $records = DataProvider::getInstance()->read($dataTemp);

            $delIds = array_column($dataDel['queryData'], 'id');
            foreach ($records as $key => $record) {
                if (in_array($record['id'], $delIds)) unset($records[$key]);
            }
            if (!empty($records)) {
                ReturnData::getInstance()->set("message.system.errorResizeDeleteOriginal", ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
            }
        }
        $id = implode(",", array_column($dataDel["queryData"], "id"));
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => ["0" => ["action" => "+", "prefix" => "images", "columns" => "id,type"]],
            "tables" => ["images"],
            "where"  => "WHERE images.resizeId IN (" . $id . ")"
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        foreach ($records as $item) {
            $filePath = $uploadDir . $item["id"] . "." . $item["type"];
            unlink($filePath);
        }
        DataProvider::getInstance()->save($dataDel);
    }
}
