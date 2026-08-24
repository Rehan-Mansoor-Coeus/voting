<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddCharacterGrading extends Migration
{
    public function up()
    {
        Schema::create('character_points', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('character_id');
            $table->unsignedInteger('candidate_id');
            $table->decimal('punctuality', 8, 2)->default(0);
            $table->decimal('respect_instructions', 8, 2)->default(0);
            $table->decimal('teamwork', 8, 2)->default(0);
            $table->decimal('tidiness', 8, 2)->default(0);
            $table->decimal('initiative_leadership', 8, 2)->default(0);
            $table->decimal('total', 8, 2)->default(0);
            $table->timestamps();
            $table->unique(['character_id', 'candidate_id']);
        });

        if (Schema::hasTable('general_settings') && !Schema::hasColumn('general_settings', 'character_percentage')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $table->integer('character_percentage')->default(10);
            });
        }

        $role = Role::whereRaw('LOWER(name) = ?', ['character'])->first();
        if (!$role) {
            $role = new Role();
            $role->name = 'character';
            $role->guard_name = 'web';
            $role->description = 'Character grader';
            $role->is_active = true;
            $role->save();
        } elseif (!$role->is_active) {
            $role->is_active = true;
            $role->save();
        }

        $perms = [
            'character_point_index',
            'character_point_add',
            'character_point_edit',
            'character_point_delete',
        ];
        foreach ($perms as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $role->givePermissionTo([
            'character_point_index',
            'character_point_add',
            'character_point_edit',
        ]);

        $admin = Role::whereRaw('LOWER(name) = ?', ['admin'])->first();
        if ($admin) {
            $admin->givePermissionTo($perms);
        }

        app('cache')->forget('spatie.permission.cache');
        try {
            \Illuminate\Support\Facades\Cache::flush();
        } catch (\Throwable $e) {
            // Menu permission cache is best-effort; flush should not block migrate.
        }
    }

    public function down()
    {
        $role = Role::whereRaw('LOWER(name) = ?', ['character'])->first();
        if ($role) {
            $role->revokePermissionTo([
                'character_point_index',
                'character_point_add',
                'character_point_edit',
                'character_point_delete',
            ]);
        }

        Schema::dropIfExists('character_points');

        if (Schema::hasTable('general_settings') && Schema::hasColumn('general_settings', 'character_percentage')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $table->dropColumn('character_percentage');
            });
        }
    }
}
