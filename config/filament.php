<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Uploads in the admin panel, such as category icons, are served from the
    | public disk. Without this, Filament would follow FILESYSTEM_DISK.
    |
    */

    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),

];
