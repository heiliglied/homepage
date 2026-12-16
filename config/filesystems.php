<?php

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

        /*
        | Laravel 13 기본값 (참고용). 이 프로젝트는 storage/app 루트와
        | custom/upload 디스크에 의존하므로 변경하면 기존 파일 경로가 깨진다.
        |
        | 'local' => [
        |     'driver' => 'local',
        |     'root' => storage_path('app/private'),
        |     'serve' => true,
        |     'throw' => false,
        |     'report' => false,
        | ],
        |
        | 'public' => [
        |     'driver' => 'local',
        |     'root' => storage_path('app/public'),
        |     'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
        |     'visibility' => 'public',
        |     'throw' => false,
        |     'report' => false,
        | ],
        */

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],
		
		'custom' => [
			'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
			'permissions' => [
				'file' => [
					'public' => 0777,
				],
				'dir' => [
					'public' => 0777,
				],
			],
		],
		
		'upload' => [
			'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
			'permissions' => [
				'file' => [
					'public' => 0777,
				],
				'dir' => [
					'public' => 0777,
				],
			],
		],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ],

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
