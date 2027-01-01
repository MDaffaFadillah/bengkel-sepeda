<?php

$nilaiS3 = static function (string $nama, ?string $cadangan = null): ?string {
    $nilai = env($nama, $cadangan === null ? null : env($cadangan));

    return is_string($nilai) ? trim($nilai) : null;
};

$s3 = [
    'driver' => 's3',
    'key' => $nilaiS3('SUPABASE_S3_ACCESS_KEY_ID', 'AWS_ACCESS_KEY_ID'),
    'secret' => $nilaiS3('SUPABASE_S3_SECRET_ACCESS_KEY', 'AWS_SECRET_ACCESS_KEY'),
    'region' => $nilaiS3('SUPABASE_S3_REGION', 'AWS_DEFAULT_REGION'),
    'bucket' => $nilaiS3('AWS_BUCKET'),
    'url' => $nilaiS3('AWS_URL'),
    'endpoint' => $nilaiS3('AWS_ENDPOINT'),
    'use_path_style_endpoint' => filter_var(env('AWS_USE_PATH_STYLE_ENDPOINT', false), FILTER_VALIDATE_BOOLEAN),
    'visibility' => 'private',
    'request_checksum_calculation' => 'when_required',
    'response_checksum_validation' => 'when_required',
    'throw' => true,
    'report' => false,
];

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => false,
            'throw' => false,
            'report' => false,
        ],

        'public' => $nilaiS3('PUBLIC_DISK_DRIVER') === 's3' ? $s3 : [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => $s3,

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
