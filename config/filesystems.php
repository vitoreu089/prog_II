<?php
return [
    'default' => 'local',
    'disks' => [
        'local' => ['driver' => 'local', 'root' => storage_path('app/private'), 'throw' => false],
        'documentos' => ['driver' => 'local', 'root' => storage_path('app/private/documentos'), 'throw' => false],
    ],
];
