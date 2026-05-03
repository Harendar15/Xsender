<?php

namespace App\Enums;

enum MetaApiEndpoints: string
{
    case JS_SDK             = "https://connect.facebook.net/en_US/sdk.js";
    case OAUTH_ACCESS_TOKEN = '/oauth/access_token';
    case USER_INFO          = '/me';
    case PHONE_NUMBERS      = '/:business_account_id/phone_numbers';
}