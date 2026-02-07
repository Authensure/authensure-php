<?php

declare(strict_types=1);

namespace Authensure;

class Authensure
{
    public const VERSION = '1.0.0';

    private static ?Configuration $configuration = null;

    public static function configure(): Configuration
    {
        if (self::$configuration === null) {
            self::$configuration = new Configuration();
        }
        return self::$configuration;
    }

    public static function getConfiguration(): Configuration
    {
        return self::configure();
    }

    public static function client(?string $apiKey = null, ?string $accessToken = null): Client
    {
        $config = clone self::configure();
        
        if ($apiKey !== null) {
            $config->setApiKey($apiKey);
        }
        
        if ($accessToken !== null) {
            $config->setAccessToken($accessToken);
        }
        
        return new Client($config);
    }

    public static function withApiKey(string $apiKey): Client
    {
        return self::client($apiKey);
    }

    public static function withAccessToken(string $accessToken): Client
    {
        return self::client(null, $accessToken);
    }
}
