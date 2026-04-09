<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // 1. Créer toutes les permissions
        $permissions = [
            // Gestion des utilisateurs
            'manage users',
            'view users',
            'create users',
            'edit users',
            'delete users',
            'ban users',
            
            // Gestion des questions
            'manage questions',
            'view questions',
            'create questions',
            'edit questions',
            'delete questions',
            
            // Gestion académique
            'manage grades',
            'manage streams',
            'manage subjects',
            
            // Gestion des rapports
            'view reports',
            'generate reports',
            'export reports',
            
            // Analytics
            'view analytics',
            'export analytics',
            
            // Monétisation
            'manage pricing',
            'manage coupons',
            'manage affiliates',
            'view transactions',
            
            // Notifications
            'send notifications',
            'manage templates',
            'view logs',
            
            // Sécurité
            'manage roles',
            'view audit logs',
            'manage security settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $this->command->info('✅ ' . count($permissions) . ' permissions créées avec succès !');

        // 2. Assigner toutes les permissions au rôle admin
        $adminRole = Role::where('name', 'admin')->first();
        
        if ($adminRole) {
            $adminRole->syncPermissions($permissions);
            $this->command->info('✅ Toutes les permissions assignées au rôle admin');
        } else {
            $this->command->warn('⚠️ Rôle admin non trouvé, crée-le d\'abord');
        }

        // 3. Assigner quelques permissions au rôle student
        $studentRole = Role::where('name', 'student')->first();
        
        if ($studentRole) {
            $studentPermissions = [
                'generate reports',
                'view reports',
            ];
            $studentRole->syncPermissions($studentPermissions);
            $this->command->info('✅ Permissions de base assignées au rôle student');
        }
    }
}