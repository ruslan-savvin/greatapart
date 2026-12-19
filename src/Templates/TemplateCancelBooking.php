<?php

namespace App\Templates;

use App\ReturnData;
use App\ReturnType;
use App\ReturnDirection;

class TemplateCancelBooking
{
    public function getCancelBookingPage() //https://greatapart.com/cancel-booking.php
    {

        $html = "Hi";
        ReturnData::getInstance()->setHeader("Content-Type: text/html", "text/html");
        ReturnData::getInstance()->set($html, ReturnType::DATA, "", ReturnDirection::USER);
    }
}
