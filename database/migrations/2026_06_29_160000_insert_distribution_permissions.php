<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $permissions = [
            ['name' => 'Xem danh sách cửa hàng', 'canonical' => 'distribution.index'],
            ['name' => 'Thêm mới cửa hàng', 'canonical' => 'distribution.create'],
            ['name' => 'Cập nhật cửa hàng', 'canonical' => 'distribution.update'],
            ['name' => 'Xóa cửa hàng', 'canonical' => 'distribution.destroy'],
        ];

        foreach ($permissions as $perm) {
            $existing = DB::table('permissions')->where('canonical', $perm['canonical'])->first();
            if ($existing) {
                $id = $existing->id;
            } else {
                $id = DB::table('permissions')->insertGetId(array_merge($perm, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }

            // Attach to administrator role (id = 1) if it exists and not already attached
            $adminRole = DB::table('user_catalogues')->where('id', 1)->first();
            if ($adminRole) {
                $attached = DB::table('user_catalogue_permission')
                    ->where('user_catalogue_id', 1)
                    ->where('permission_id', $id)
                    ->exists();
                if (!$attached) {
                    DB::table('user_catalogue_permission')->insert([
                        'user_catalogue_id' => 1,
                        'permission_id' => $id,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Don't delete if we didn't check who created it, but for revert:
        $canonicals = [
            'distribution.index',
            'distribution.create',
            'distribution.update',
            'distribution.destroy',
        ];

        $ids = DB::table('permissions')->whereIn('canonical', $canonicals)->pluck('id');

        DB::table('user_catalogue_permission')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
    }
};
