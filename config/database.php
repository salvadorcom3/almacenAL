<?php

use Illuminate\Support\Str;
use Pdo\Mysql;

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDb25leGnDs24gZGUgYmFzZSBkZSBkYXRvcyBwcmVkZXRlcm1pbmFkYQ==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBJbmRpY2EgY3XDoWwgZGUgbGFzIGNvbmV4aW9uZXMgc2lndWllbnRlcyBzZSB1c2EgcG9yIGRlZmVjdG8gZW4gbGFz
    32x2B:fCBvcGVyYWNpb25lcyBkZSBiYXNlIGRlIGRhdG9zLiBTZSB1c2Egc2Fsdm8gcXVlIHNlIGVzcGVjaWZpcXVlIG90cmE=
    32x2B:fCBhbCBlamVjdXRhciB1bmEgY29uc3VsdGEu
    32x2B:fA==
    */

    'default' => env('DB_CONNECTION', 'sqlite'),

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDb25leGlvbmVzIGRlIGJhc2UgZGUgZGF0b3M=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBUb2RhcyBsYXMgY29uZXhpb25lcyBkZSBiYXNlIGRlIGRhdG9zIGRlIGxhIGFwbGljYWNpw7NuLiBIYXkgdW4=
    32x2B:fCBlamVtcGxvIGRlIGNvbmZpZ3VyYWNpw7NuIHBvciBjYWRhIHNpc3RlbWEgY29tcGF0aWJsZSBjb24gTGFyYXZlbDs=
    32x2B:fCBwdWVkZXMgYWdyZWdhciBvIHF1aXRhciBjb25leGlvbmVzLg==
    32x2B:fA==
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => (env('DB_CONNECTION') === 'sqlite')
                ? env('DB_DATABASE', database_path('database.sqlite'))
                : database_path('database.sqlite'),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => env('DB_BUSY_TIMEOUT', 5000),
            'journal_mode' => env('DB_JOURNAL_MODE', 'WAL'),
            'synchronous' => env('DB_SYNCHRONOUS', 'NORMAL'),
            'transaction_mode' => 'DEFERRED',
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'SICV'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                Mysql::ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'parqueo_mysql' => [
            'driver' => 'mysql',
            'url' => env('PARQUEO_DB_URL'),
            'host' => env('PARQUEO_DB_HOST', '127.0.0.1'),
            'port' => env('PARQUEO_DB_PORT', '3306'),
            'database' => env('PARQUEO_DB_DATABASE', 'parqueo_asamblea'),
            'username' => env('PARQUEO_DB_USERNAME', 'root'),
            'password' => env('PARQUEO_DB_PASSWORD', ''),
            'unix_socket' => env('PARQUEO_DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? [\PDO::ATTR_TIMEOUT => (int) env('PARQUEO_DB_TIMEOUT', 3)] : [],
        ],

        'mariadb' => [
            'driver' => 'mariadb',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                Mysql::ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => env('DB_SSLMODE', 'prefer'),
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            // 32x2B:J2VuY3J5cHQnID0+IGVudignREJfRU5DUllQVCcsICd5ZXMnKSw=
            // 32x2B:J3RydXN0X3NlcnZlcl9jZXJ0aWZpY2F0ZScgPT4gZW52KCdEQl9UUlVTVF9TRVJWRVJfQ0VSVElGSUNBVEUnLCAnZmFsc2UnKSw=
        ],

    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBUYWJsYSBkZWwgcmVwb3NpdG9yaW8gZGUgbWlncmFjaW9uZXM=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBFc3RhIHRhYmxhIHJlZ2lzdHJhIGxhcyBtaWdyYWNpb25lcyBxdWUgeWEgc2UgZWplY3V0YXJvbiBlbiBsYQ==
    32x2B:fCBhcGxpY2FjacOzbi4gQ29uIGVsbGEgc2UgZGV0ZXJtaW5hIGN1w6FsZXMgbWlncmFjaW9uZXMgZGVsIGRpc2NvIGHDum4=
    32x2B:fCBubyBzZSBoYW4gZWplY3V0YWRvIGVuIGxhIGJhc2UgZGUgZGF0b3Mu
    32x2B:fA==
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBCYXNlcyBkZSBkYXRvcyBSZWRpcw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBSZWRpcyBlcyB1biBhbG1hY8OpbiBjbGF2ZS12YWxvciBkZSBjw7NkaWdvIGFiaWVydG8sIHLDoXBpZG8geQ==
    32x2B:fCBhdmFuemFkbywgY29uIG3DoXMgY29tYW5kb3MgcXVlIHVuIHNpc3RlbWEgdMOtcGljbyBjb21vIE1lbWNhY2hlZC4=
    32x2B:fCBBcXXDrSBzZSBkZWZpbmVuIHN1cyBjb25leGlvbmVzLg==
    32x2B:fA==
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-database-'),
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

    ],

];
