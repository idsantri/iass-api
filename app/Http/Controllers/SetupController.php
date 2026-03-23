<?php

namespace App\Http\Controllers;

use Exception;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Role;

class SetupController extends Controller
{
    private ?string $db = null;

    public function __construct()
    {
        $this->db = env('DB_DATABASE');
        if (!$this->db) {
            throw new Exception("Tentukan database pada .env", 404);
        }
    }

    public function createRoles()
    {
        $user = User::first();
        if (!$user) {
            return ResponseFail::failNotFound('Belum ada user!');
        }

        // confirm user first
        try {
            $user->update(['confirmed_at' => now()]);
        } catch (Exception $e) {
            return ResponseFail::failSave('Konfirmasi user gagal');
        }

        $roles = [
            'Admin',
            'Pengurus Wilayah',
            'Pengurus Komisariat',
            'Admin Anggota',
            'Bansus',
        ];

        try {
            foreach ($roles as $role) {
                Role::firstOrCreate(['name' => $role]);
            }

            // assign role
            $user->assignRole('Admin');
        } catch (\Throwable $th) {
            return ResponseFail::failSave($th->getMessage());
        }

        $message = 'Role berhasil dibuat';
        return ResponseSuccess::successCreated(['roles' => $roles], $message);
    }

    public function startMigrations(Request $request)
    {
        $token = $request->query('token');
        $today = Carbon::now()->format('Y-m-d');

        if ($token !== $today) {
            return response()->json(['message' => 'Token tidak valid'], 400);
        }

        try {
            Artisan::call('migrate');
            $last =
                DB::table('migrations')->limit(1)->orderBy('id', 'desc')->first()->migration;
        } catch (\Throwable $th) {
            throw $th;
        }

        return response()->json(['message' => "Migrasi $this->db berhasil dijalankan", 'last' => $last]);
    }

    public function startMigrationsFresh(Request $request)
    {
        $token = $request->query('token');
        $today = Carbon::now()->format('Y-m-d');
        $seed = $request->query('seed');

        if ($token !== $today) {
            return response()->json(['message' => 'Token tidak valid'], 400);
        }
        $message = "FRESH Migrasi berhasil dijalankan";
        try {
            Artisan::call('migrate:fresh');
            if ($seed) {
                Artisan::call('db:seed');
                $message = "FRESH Migrasi dan SEED berhasil dijalankan";
            }
        } catch (\Throwable $th) {
            throw $th;
        }

        return response()->json(['message' => $message]);
    }

    public function createViews()
    {

        // jalankan procedure
        // try {
        //     DB::statement("CALL `drop_all_views`('$this->db');");
        // } catch (\Throwable $th) {
        //     return ResponseFail::failSave('Procedure gagal dijalankan');
        // }

        $views = [
            'lists_alamat',
            'lists_kabupaten_kota',
            'statuses_max',
            'activity_absences_by_komisariat',
            'activity_absences_by_members',
            // 'activity_absences_nks_by_komisariat',
            // 'activity_absences_nks_by_members',
            'bansus_statuses_max',
            'bansus_positions_max',
            'cash_flows_sum',
        ];

        foreach ($views as $view) {
            try {
                DB::unprepared(file_get_contents(database_path('views/' . $view . '.sql')));
            } catch (Exception $e) {
                return ResponseFail::failSave([$view, $e->getMessage()]);
            }
        }

        return ResponseSuccess::successCreated(['views' => $views], 'view berhasil dibuat!');
    }

    public function createTriggers()
    {

        // jalankan procedure
        try {
            DB::statement("CALL `drop_all_triggers`('$this->db');");
        } catch (\Throwable $th) {
            return ResponseFail::failSave('Procedure gagal dijalankan');
        }

        $triggers = [];

        foreach ($triggers as $trigger) {
            try {
                DB::unprepared(file_get_contents(database_path('triggers/' . $trigger . '.sql')));
            } catch (Exception $e) {
                // return ResponseFail::failSave($e->getMessage());
                return ResponseFail::failSave($trigger);
            }
        }

        return ResponseSuccess::successCreated(['triggers' => $triggers], 'trigger berhasil dibuat!');
    }

    public function createFunctions()
    {
        // var_dump(getenv('DB_DATABASE'));
        // exit;
        $functions = [
            'get_th_ajaran_h'
        ];

        foreach ($functions as $function) {
            try {
                DB::unprepared(file_get_contents(database_path('functions/' . $function . '.sql')));
            } catch (Exception $e) {
                return ResponseFail::failSave($e->getMessage());
                // return ResponseFail::failSave($function);
            }
        }

        return ResponseSuccess::successCreated(['functions' => $functions], 'function berhasil dibuat!');
    }

    public function createProcedures()
    {
        $procedures = [];

        foreach ($procedures as $procedure) {
            try {
                DB::unprepared(file_get_contents(database_path('procedures/' . $procedure . '.sql')));
            } catch (Exception $e) {
                return ResponseFail::failSave($e->getMessage());
                // return ResponseFail::failSave($function);
            }
        }

        return ResponseSuccess::successCreated(['procedures' => $procedures], 'procedure berhasil dibuat!');
    }
}
