<?php

return [
    'brand' => [
        'name' => 'School Management',
        'subtitle' => 'Administration Panel',
        'system_label' => 'School Management System',
        'page_fallback' => 'Dashboard',
        'icon' => 'academic-cap',
    ],

    'visual' => [
        'backdrop' => 'std.avif',
        'academic_year' => 'Academic Year 2026',
        'workspace_label' => 'Live Workspace',
    ],

    'sidebar' => [
        'items' => [
            [
                'label' => 'Dashboard',
                'description' => 'Academic overview and quick actions',
                'route' => 'dashboard',
                'active' => 'dashboard',
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Classrooms',
                'description' => 'Manage rooms, capacity, students, and teachers',
                'route' => 'classrooms.index',
                'active' => 'classrooms.*',
                'icon' => 'classrooms',
            ],
            [
                'label' => 'Teachers',
                'description' => 'Manage academic staff records',
                'route' => 'teachers.index',
                'active' => 'teachers.*',
                'icon' => 'teachers',
            ],
            [
                'label' => 'Students',
                'description' => 'Manage student enrollment records',
                'route' => 'students.index',
                'active' => 'students.*',
                'icon' => 'students',
            ],
        ],
    ],

    'user_menu' => [
        [
            'label' => 'My Profile',
            'route' => 'profile.show',
            'icon' => 'profile',
            'type' => 'link',
        ],
        [
            'label' => 'Account Settings',
            'route' => 'profile.edit',
            'icon' => 'settings',
            'type' => 'link',
        ],
        [
            'label' => 'Logout',
            'route' => 'logout',
            'icon' => 'logout',
            'type' => 'form',
            'method' => 'POST',
            'danger' => true,
        ],
    ],

    'pages' => [
        'profile.show' => [
            'label' => 'My Profile',
        ],
        'profile.edit' => [
            'label' => 'Account Settings',
        ],
    ],
];
