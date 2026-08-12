<?php

declare(strict_types=1);

namespace Tims\Shiprocket;

final class Constants
{
    public const BASE_URL = 'https://apiv2.shiprocket.in';

    public const API_PREFIX = '/v1/external';

    /** JWT lifetime documented by Shiprocket (10 days). */
    public const TOKEN_TTL_SECONDS = 864_000;
}
