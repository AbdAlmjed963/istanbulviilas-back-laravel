<?php

return [

    'backup' => [
        /*
         * اسم التطبيق المستخدم في ملفات النسخ الاحتياطي.
         */
        'name' => env('APP_NAME', 'istanbul-villas-backup'),

        'source' => [
            'files' => [
                'include' => [
                    base_path(), // يشمل جميع ملفات المشروع
                ],

                'exclude' => [
                    base_path('vendor'),       // استثناء المجلدات الثقيلة التي يمكن تحميلها بـ composer
                    base_path('node_modules'),
                    storage_path('app/backup-temp'),
                    storage_path('framework/cache'),
                ],

                'follow_links' => false,
                'ignore_unreadable_directories' => true,
                'relative_path' => null,
            ],

            /*
             * قواعد البيانات المراد نسخها.
             */
            'databases' => [
                env('DB_CONNECTION', 'mysql'),
            ],
        ],

        /*
         * تفعيل ضغط ملف الـ SQL لتقليل المساحة (مهم جداً).
         */
        'database_dump_compressor' => Spatie\DbDumper\Compressors\GzipCompressor::class,

        'database_dump_file_timestamp_format' => 'Y-m-d-H-i-s',

        'database_dump_filename_base' => 'database',

        'database_dump_file_extension' => '',

        'destination' => [
            'compression_method' => ZipArchive::CM_DEFAULT,
            'compression_level' => 9,
            'filename_prefix' => 'backup-', // سيصبح اسم الملف مثلاً backup-2023-10-27.zip
            'disks' => [
                'local', // سيتم الحفظ في storage/app/istanbul-villas-backup
            ],
        ],

        'temporary_directory' => storage_path('app/backup-temp'),
        'password' => env('BACKUP_ARCHIVE_PASSWORD'),
        'encryption' => 'default',
        'tries' => 3,
        'retry_delay' => 2,
    ],

    'notifications' => [
        'notifications' => [
            \Spatie\Backup\Notifications\Notifications\BackupHasFailedNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\UnhealthyBackupWasFoundNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\CleanupHasFailedNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\BackupWasSuccessfulNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\HealthyBackupWasFoundNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\CleanupWasSuccessfulNotification::class => ['mail'],
        ],

        'notifiable' => \Spatie\Backup\Notifications\Notifiable::class,

        'mail' => [
            'to' => 'nizamittinakyol@gmail.com', // ضع بريدك هنا لاستلام التقارير

            'from' => [
                'address' => env('MAIL_FROM_ADDRESS', 'nizamittinakyol@gmail.com'),
                'name' => env('MAIL_FROM_NAME', 'Istanbul Villas Backup'),
            ],
        ],
        // ... (Slack & Discord if needed)
    ],

    'monitor_backups' => [
        [
            'name' => env('APP_NAME', 'laravel-backup'),
            'disks' => ['local'],
            'health_checks' => [
                \Spatie\Backup\Tasks\Monitor\HealthChecks\MaximumAgeInDays::class => 7, // أقصى عمر للنسخة قبل التحذير
                \Spatie\Backup\Tasks\Monitor\HealthChecks\MaximumStorageInMegabytes::class => 5000,
            ],
        ],
    ],

    'cleanup' => [
        'strategy' => \Spatie\Backup\Tasks\Cleanup\Strategies\DefaultStrategy::class,

        'default_strategy' => [
            /*
             * سياسة الاحتفاظ بالنسخ (مهمة جداً لعدم ملء الهاردسك)
             */
            'keep_all_backups_for_days' => 7,      // احتفظ بكل النسخ لآخر 7 أيام
            'keep_daily_backups_for_days' => 16,    // ثم احتفظ بنسخة واحدة يومية لمدة 16 يوم
            'keep_weekly_backups_for_weeks' => 8,   // ثم نسخة أسبوعية لمدة شهرين
            'keep_monthly_backups_for_months' => 4,  // ثم نسخة شهرية لـ 4 شهور
            'keep_yearly_backups_for_years' => 2,
            'delete_oldest_backups_when_using_more_megabytes_than' => 2000, // احذف القديم إذا تجاوز الإجمالي 2 جيجا
        ],

        'tries' => 3,
        'retry_delay' => 2,
    ],
];