<?php

namespace App\Service;

class GoogleCaptchaService
{
    private string $googleSecret;

    public function __construct()
    {
        $this->googleSecret = $_ENV['GOOGLE_CAPTCHA_SECRET'];
    }

    public function captchaverify($recaptcha)
    {

        $url = "https://www.google.com/recaptcha/api/siteverify?secret=$this->googleSecret&response=$recaptcha";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($curl);

        $response = json_decode($response);

        return $response->success;
    }
}