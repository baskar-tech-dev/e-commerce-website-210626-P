<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Role;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $allMenus = Menu::where('is_active', true)
                        ->orderBy('order')
                        ->get();

        // Clean up legacy stock-overview and stock-entry menus if present
        if ($allMenus->contains('path', '/admin/stock-overview')) {
            try {
                Menu::where('path', '/admin/stock-overview')->delete();
            } catch (\Throwable $e) {}
            $allMenus = $allMenus->reject(fn($m) => $m->path === '/admin/stock-overview');
        }
        if ($allMenus->contains('path', '/admin/stock-entry')) {
            try {
                Menu::where('path', '/admin/stock-entry')->delete();
            } catch (\Throwable $e) {}
            $allMenus = $allMenus->reject(fn($m) => $m->path === '/admin/stock-entry');
        }

        // Self-healing: Ensure Payments and Settlements menus are present even if DB migration was skipped
        if (!$allMenus->contains('path', '/admin/reports/payments')) {
            $reportMenu = $allMenus->firstWhere('path', '/admin/reports');
            $group = $reportMenu ? $reportMenu->group : 'Overview';
            $baseOrder = $reportMenu ? $reportMenu->order : 4;

            try {
                $createdPayment = Menu::firstOrCreate(
                    ['path' => '/admin/reports/payments'],
                    [
                        'name' => 'Payments',
                        'icon' => 'CreditCard',
                        'group' => $group,
                        'permission_name' => 'manage_reports',
                        'order' => $baseOrder + 1,
                        'is_active' => true,
                    ]
                );
                $allMenus->push($createdPayment);
            } catch (\Throwable $e) {
                $allMenus->push(new Menu([
                    'id' => 9991,
                    'name' => 'Payments',
                    'path' => '/admin/reports/payments',
                    'icon' => 'CreditCard',
                    'group' => $group,
                    'permission_name' => 'manage_reports',
                    'order' => $baseOrder + 1,
                    'is_active' => true,
                ]));
            }
        }

        if (!$allMenus->contains('path', '/admin/reports/settlements')) {
            $reportMenu = $allMenus->firstWhere('path', '/admin/reports');
            $group = $reportMenu ? $reportMenu->group : 'Overview';
            $baseOrder = $reportMenu ? $reportMenu->order : 4;

            try {
                $createdSettlement = Menu::firstOrCreate(
                    ['path' => '/admin/reports/settlements'],
                    [
                        'name' => 'Settlements',
                        'icon' => 'Landmark',
                        'group' => $group,
                        'permission_name' => 'manage_reports',
                        'order' => $baseOrder + 2,
                        'is_active' => true,
                    ]
                );
                $allMenus->push($createdSettlement);
            } catch (\Throwable $e) {
                $allMenus->push(new Menu([
                    'id' => 9992,
                    'name' => 'Settlements',
                    'path' => '/admin/reports/settlements',
                    'icon' => 'Landmark',
                    'group' => $group,
                    'permission_name' => 'manage_reports',
                    'order' => $baseOrder + 2,
                    'is_active' => true,
                ]));
            }
        }

        // Self-healing: Ensure Marketing & Promotions menus are present
        $promoMenus = [
            [
                'path' => '/admin/bundle-offers',
                'name' => 'Bundle Offers',
                'icon' => 'Boxes',
                'group' => 'Marketing & Promotions',
                'permission_name' => 'manage_products',
                'order' => 51,
            ],
            [
                'path' => '/admin/promotions/history',
                'name' => 'Promotion History',
                'icon' => 'ClipboardList',
                'group' => 'Marketing & Promotions',
                'permission_name' => 'manage_products',
                'order' => 52,
            ],
            [
                'path' => '/admin/promotions/reports',
                'name' => 'Campaign Reports',
                'icon' => 'TrendingUp',
                'group' => 'Marketing & Promotions',
                'permission_name' => 'manage_reports',
                'order' => 53,
            ],
        ];

        foreach ($promoMenus as $idx => $pm) {
            if (!$allMenus->contains('path', $pm['path'])) {
                try {
                    $created = Menu::firstOrCreate(
                        ['path' => $pm['path']],
                        array_merge($pm, ['is_active' => true])
                    );
                    $allMenus->push($created);
                } catch (\Throwable $e) {
                    $allMenus->push(new Menu(array_merge(['id' => 9980 + $idx, 'is_active' => true], $pm)));
                }
            }
        }

        $menuModuleMap = [
            'Dashboard' => null, // Always visible to authenticated admin
            'Orders' => 'orders',
            'Returns' => 'returns',
            'Couriers' => 'couriers',
            'Purchase Orders' => 'purchase_orders',
            'Products' => 'products',
            'Categories' => 'categories',
            'Tags' => 'tags',
            'Inventory' => 'inventory',
            'Quick Stock Entry' => 'stock_entry',
            'Stock Inward' => 'inward',
            'Product Reviews' => 'reviews',
            'Colors' => 'colors',
            'Size Master' => 'sizes',
            'Coupons' => 'coupons',
            'Bundle Offers' => 'products',
            'Promotion History' => 'products',
            'Campaign Reports' => 'reports',
            'Insta Reels' => 'reels',
            'Blog' => 'blog',
            'Reports' => 'reports',
            'Payments' => 'payments',
            'Settlements' => 'settlements',
            'Customers' => 'customers',
            'Users' => 'users',
            'Roles & Permissions' => 'roles',
            'Settings' => 'settings',
        ];

        // Gather all user permission strings
        $userPermissions = [];
        if ($user) {
            $userPermissions = $user->roles()
                ->with('permissions')
                ->get()
                ->flatMap(fn($r) => $r->permissions->pluck('name'))
                ->toArray();

            if ($user->role_id) {
                $directRole = Role::with('permissions')->find($user->role_id);
                if ($directRole) {
                    $userPermissions = array_merge($userPermissions, $directRole->permissions->pluck('name')->toArray());
                }
            }
            $userPermissions = array_unique($userPermissions);
        }

        $isSuperAdmin = $user && ($user->hasRole('super_admin') || (int)$user->role_id === 1 || ($user->relationLoaded('role') && $user->role?->name === 'super_admin'));

        $allowedMenus = $allMenus->filter(function ($menu) use ($user, $isSuperAdmin, $menuModuleMap, $userPermissions) {
            // Super admin bypasses all menu restrictions and can view all menus
            if ($isSuperAdmin) {
                return true;
            }

            // Check role constraint if set
            if ($menu->role_id) {
                $hasRole = ($user->role_id == $menu->role_id) || 
                           $user->roles()->where('roles.id', $menu->role_id)->exists();
                if (!$hasRole) {
                    return false;
                }
            }

            $moduleKey = $menuModuleMap[$menu->name] ?? null;

            // Dashboard is always visible
            if ($menu->name === 'Dashboard' || $moduleKey === null) {
                return true;
            }

            // Check if user has permission for reports module family
            $reportModules = ['reports', 'payments', 'settlements'];
            if (in_array($moduleKey, $reportModules)) {
                if (
                    in_array('manage_reports', $userPermissions) ||
                    in_array('reports', $userPermissions) ||
                    in_array('reports.view', $userPermissions)
                ) {
                    return true;
                }
            }

            // For any other menu, user MUST have at least one permission for this module
            $hasModulePermission = false;
            foreach ($userPermissions as $p) {
                if (
                    $p === $moduleKey || 
                    str_starts_with($p, $moduleKey . '.')
                ) {
                    $hasModulePermission = true;
                    break;
                }
            }

            return $hasModulePermission;
        })->values();

        // Group by 'group' field and remove empty groups
        $groupedMenus = $allowedMenus->groupBy('group')->filter(function ($groupItems) {
            return $groupItems->isNotEmpty();
        });

        return response()->json($groupedMenus);
    }
}
