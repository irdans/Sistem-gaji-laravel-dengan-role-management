<?php

return [
    /**
     * Control if the seeder should create a user per role while seeding the data.
     */
    'create_users' => true,

    /**
     * Control if all the laratrust tables should be truncated before running the seeder.
     */
    'truncate_tables' => true,

  'roles_structure' => [
    'admin' => [
        'karyawan' => 'c,r,u,d',
        'jabatan' => 'c,r,u,d',
        'lembur' => 'c,r,u,d',
        'rating' => 'c,r,u,d',
        'gaji' => 'c,r,u,d',
        'users' => 'c,r,u,d',
    ],
    'manager' => [
        'karyawan' => 'r',
        'jabatan' => 'r',
        'rating' => 'r,u',
        'lembur' => 'r',
        'gaji' => 'c,r',
    ],
    'karyawan' => [
        'karyawan' => 'r',
        'jabatan' => 'r',
        'rating' => 'r',
        'gaji' => 'r',
    ],
],


    'permissions_map' => [
        'c' => 'create',
        'r' => 'read',
        'u' => 'update',
        'd' => 'delete',
    ],
];
