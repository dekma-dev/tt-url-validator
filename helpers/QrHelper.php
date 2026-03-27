<?php

namespace app\helpers;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;

class QrHelper
{
    public static function generate($text)
    {
        $options = new QROptions();
        $options->outputInterface = QRGdImagePNG::class;
        $options->scale = 10;
        $options->outputBase64 = true;

        $qr = new QRCode($options);
        return $qr->render($text);
    }
}
