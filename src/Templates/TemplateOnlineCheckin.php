<?php

namespace App\Templates;

use App\ReturnData;
use App\ReturnType;
use App\ReturnDirection;

class TemplateOnlineCheckin
{
    public function getOnlineCheckinPage() //https://greatapart.com/online-checkin.php
    {
        $html = "Hi";
        ReturnData::getInstance()->setHeader("Content-Type: text/html", "text/html");
        ReturnData::getInstance()->set($html, ReturnType::DATA, "", ReturnDirection::USER);
    }
}
