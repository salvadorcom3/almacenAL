<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDYW5hbCBkZSByZWdpc3RybyBwcmVkZXRlcm1pbmFkbw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBDYW5hbCBkZSByZWdpc3RybyBxdWUgc2UgdXNhIHBvciBkZWZlY3RvIHBhcmEgZXNjcmliaXIgbG9z
    32x2B:fCBtZW5zYWplcy4gRGViZSBjb2luY2lkaXIgY29uIHVubyBkZSBsb3MgY2FuYWxlcyBjb25maWd1cmFkb3M=
    32x2B:fCBhYmFqby4=
    32x2B:fA==
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDYW5hbCBkZSByZWdpc3RybyBkZSBvYnNvbGVzY2VuY2lhcw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBDYW5hbCBxdWUgcmVnaXN0cmEgbGFzIGFkdmVydGVuY2lhcyBzb2JyZSBmdW5jaW9uZXMgb2Jzb2xldGFzIGRl
    32x2B:fCBQSFAgeSBkZSBsYXMgbGlicmVyw61hcywgcGFyYSBwcmVwYXJhciBsYSBhcGxpY2FjacOzbiBwYXJhIHZlcnNpb25lcw==
    32x2B:fCBtYXlvcmVzIGRlIGxhcyBkZXBlbmRlbmNpYXMu
    32x2B:fA==
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => env('LOG_DEPRECATIONS_TRACE', false),
    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDYW5hbGVzIGRlIHJlZ2lzdHJv
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBBcXXDrSBzZSBjb25maWd1cmFuIGxvcyBjYW5hbGVzIGRlIHJlZ2lzdHJvLiBMYXJhdmVsIHVzYSBsYQ==
    32x2B:fCBsaWJyZXLDrWEgTW9ub2xvZyBkZSBQSFAsIHF1ZSBpbmNsdXllIHZhcmlvcyBtYW5lamFkb3JlcyB5
    32x2B:fCBmb3JtYXRlYWRvcmVzIHF1ZSBwdWVkZXMgdXNhci4=
    32x2B:fA==
    32x2B:fCBDb250cm9sYWRvcmVzIGRpc3BvbmlibGVzOiAic2luZ2xlIiwgImRhaWx5IiwgIm1vbnRobHkiLCAic2xhY2siLCAic3lzbG9nIiw=
    32x2B:fCAgICAgICAgICAgICAgICAgICAgImVycm9ybG9nIiwgIm1vbm9sb2ciLCAiY3VzdG9tIiwgInN0YWNrIg==
    32x2B:fA==
    */

    'channels' => [

        'stack' => [
            'driver' => 'stack',
            'channels' => explode(',', (string) env('LOG_STACK', 'single')),
            'ignore_exceptions' => false,
        ],

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'max_files' => env('LOG_DAILY_DAYS', 14),
            'replace_placeholders' => true,
        ],

        'monthly' => [
            'driver' => 'monthly',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'max_files' => 3,
            'replace_placeholders' => true,
        ],

        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => env('LOG_SLACK_USERNAME', env('APP_NAME', 'Laravel')),
            'emoji' => env('LOG_SLACK_EMOJI', ':boom:'),
            'level' => env('LOG_LEVEL', 'critical'),
            'replace_placeholders' => true,
        ],

        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://'.env('PAPERTRAIL_URL').':'.env('PAPERTRAIL_PORT'),
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'handler_with' => [
                'stream' => 'php://stderr',
            ],
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
            'facility' => env('LOG_SYSLOG_FACILITY', LOG_USER),
            'replace_placeholders' => true,
        ],

        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],

    ],

];
