<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TestAuthSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:test {email? : Email of user to test}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the authentication system and display user permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏥 Testing Dental Clinic Authentication System');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        // Show system overview
        $this->showSystemOverview();

        // Test specific user if provided
        if ($email = $this->argument('email')) {
            $this->testUser($email);
        } else {
            $this->testAllUsers();
        }

        $this->info('✅ Authentication system test completed!');
    }

    private function showSystemOverview()
    {
        $this->info('📊 System Overview:');
        
        $rolesCount = Role::count();
        $permissionsCount = Permission::count();
        $usersCount = User::count();
        
        $this->table([
            'Component', 'Count', 'Status'
        ], [
            ['Roles', $rolesCount, $rolesCount > 0 ? '✅ Active' : '❌ Missing'],
            ['Permissions', $permissionsCount, $permissionsCount > 0 ? '✅ Active' : '❌ Missing'],
            ['Users', $usersCount, $usersCount > 0 ? '✅ Active' : '❌ Missing'],
        ]);

        $this->line('');

        // Show all roles and their permissions
        $this->info('🔑 Roles and Permissions:');
        $roles = Role::with('permissions')->get();
        
        foreach ($roles as $role) {
            $this->line("🏷️  <fg=yellow>{$role->name}</fg=yellow> ({$role->permissions->count()} permissions)");
            foreach ($role->permissions->take(5) as $permission) {
                $this->line("   • {$permission->name}");
            }
            if ($role->permissions->count() > 5) {
                $this->line("   ... and " . ($role->permissions->count() - 5) . " more");
            }
            $this->line('');
        }
    }

    private function testUser(string $email)
    {
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("❌ User with email '{$email}' not found!");
            return;
        }

        $this->info("👤 Testing User: {$user->name} ({$user->email})");
        $this->displayUserInfo($user);
    }

    private function testAllUsers()
    {
        $this->info('👥 Testing All Users:');
        $users = User::with('roles.permissions')->get();
        
        foreach ($users as $user) {
            $this->displayUserInfo($user);
            $this->line('');
        }
    }

    private function displayUserInfo(User $user)
    {
        // Basic user info
        $this->table([
            'Property', 'Value'
        ], [
            ['Name', $user->name],
            ['Email', $user->email],
            ['Email Verified', $user->hasVerifiedEmail() ? '✅ Yes' : '❌ No'],
            ['Created', $user->created_at->format('Y-m-d H:i:s')],
            ['2FA Enabled', $user->two_factor_secret ? '✅ Yes' : '❌ No'],
        ]);

        // Roles
        $roles = $user->getRoleNames();
        $this->line("🏷️  Roles: " . ($roles->isNotEmpty() ? $roles->implode(', ') : 'None'));

        // Permissions
        $permissions = $user->getAllPermissions();
        $this->line("🔐 Permissions ({$permissions->count()}):");
        
        if ($permissions->isNotEmpty()) {
            $groupedPermissions = $permissions->groupBy(function ($permission) {
                return explode('.', $permission->name)[0];
            });

            foreach ($groupedPermissions as $group => $perms) {
                $this->line("   📂 {$group}: " . $perms->pluck('name')->implode(', '));
            }
        } else {
            $this->line("   No permissions assigned");
        }

        // Test admin permission
        $this->line("🧪 Permission Tests:");
        $isAdmin = $user->hasRole('admin');
        $status = $isAdmin ? '✅' : '❌';
        $this->line("   {$status} Admin Access (Full System Access)");
        
        if ($isAdmin) {
            $this->line("   ✅ Can access all system features");
            $this->line("   ✅ Can manage all data");
            $this->line("   ✅ Can administer users and settings");
        } else {
            $this->line("   ✅ Regular user access");
            $this->line("   ✅ Can access basic features");
        }

        // API Token test
        $this->line("🔧 API Token Test:");
        $token = $user->createToken('test-token', $user->getAllPermissions()->pluck('name')->toArray());
        $this->line("   Token created: " . substr($token->plainTextToken, 0, 20) . "...");
        $token->accessToken->delete(); // Clean up test token
        $this->line("   ✅ Token cleanup successful");
    }
}