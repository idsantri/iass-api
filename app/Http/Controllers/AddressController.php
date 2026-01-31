<?php

namespace App\Http\Controllers;

use Exception;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AddressController extends Controller
{
    // DB::unprepared("UPDATE lists_kecamatan SET kecamatan = 'Ayamaru Timur Selatan' WHERE id='921018'");
    // DB::unprepared("UPDATE lists_kecamatan SET kecamatan = 'Waigeo Barat Kepulauan' WHERE id='920515'");

    // UNIQUE DESA
    // banyak desa tidak unique
    // $kecamatan_id = ["110206", "110716", "120110", "140706", "150408", "150605", "180502", "357825", "530106", "530320", "630810", "710113", "710517", "740236", "810308", "817101", "817101", "910701", "910703", "917105"];
    // "SELECT * FROM lists_desa WHERE kecamatan_id ='110206' ORDER BY desa;"

    private $table;
    public function __construct()
    {
        $url = url()->current();
        $types = ['provinsi', 'kabupaten', 'kecamatan', 'desa'];
        foreach ($types as $type) {
            if (stripos($url, "address/$type")) {
                $this->table = "lists_$type";
                break;
            }
        }
    }

    private function model()
    {
        if (!$this->table) {
            throw new NotFoundHttpException("tidak ditemukan rute dan tabel yang sesuai");
        }
        return DB::table($this->table);
    }

    /**
     * Index
     *
     * Display a listing of the resource.
     */
    public function index(string $wilayah, Request $request)
    {
        $params = $request->query();

        if ($wilayah == 'provinsi') {
            $result = $this->model()->get();
            return ResponseSuccess::successFound([
                $wilayah => $result,
                "lists_$wilayah" => $result->pluck($wilayah)
            ]);
        } elseif ($wilayah == 'kabupaten') {
            $key = 'provinsi_id';
            $id = $params[$key] ?? null;
            if (!$id) {
                return ResponseFail::fail("Tentukan $key!");
            }
            $provinsi = DB::table('lists_provinsi')->find($id);
            if (!$provinsi) {
                return ResponseFail::failNotFound("$key tidak ditemukan!");
            }
            $result = $this->model()->where([$key => $id])->get();
            return ResponseSuccess::successFound([
                'provinsi' => $provinsi,
                $wilayah => $result,
                "lists_$wilayah" => $result->pluck($wilayah)
            ]);
        } elseif ($wilayah == 'kecamatan') {
            $key = 'kabupaten_id';
            $id = $params[$key] ?? null;
            if (!$id) {
                return ResponseFail::fail("Tentukan $key!");
            }
            $kabupaten = DB::table('lists_kabupaten')->find($id);
            if (!$kabupaten) {
                return ResponseFail::failNotFound("$key tidak ditemukan!");
            }
            $result = $this->model()->where([$key => $id])->get();
            return ResponseSuccess::successFound([
                'kabupaten' => $kabupaten,
                $wilayah => $result,
                "lists_$wilayah" => $result->pluck($wilayah)
            ]);
        } elseif ($wilayah == 'desa') {
            $key = 'kecamatan_id';
            $id = $params[$key] ?? null;
            if (!$id) {
                return ResponseFail::fail("Tentukan $key!");
            }
            $kecamatan = DB::table('lists_kecamatan')->find($id);
            if (!$kecamatan) {
                return ResponseFail::failNotFound("$key tidak ditemukan!");
            }
            $result = $this->model()->where([$key => $id])->get();
            return ResponseSuccess::successFound([
                'kecamatan' => $kecamatan,
                $wilayah => $result,
                "lists_$wilayah" => $result->pluck($wilayah)
            ]);
        } else {
            return ResponseFail::failNotFound(message: "alamat $wilayah tidak valid!");
        }
    }

    /**
     * Show
     *
     * Display the specified resource.
     */
    public function show(string $wilayah, string $id)
    {
        $found = $this->model()->find($id);
        if (!$found) {
            return ResponseFail::failNotFound();
        }

        $result = [];
        if ($wilayah == 'provinsi') {
            $result = DB::table('lists_kabupaten')->where(['provinsi_id' => $id])->get();
            return ResponseSuccess::successUpdated(data: [
                $wilayah => $found,
                'kabupaten' => $result,
                'kabupaten_lists' => $result->pluck('kabupaten')
            ]);
        } elseif ($wilayah == 'kabupaten') {
            $result = DB::table('lists_kecamatan')->where(['kabupaten_id' => $id])->get();
            return ResponseSuccess::successUpdated(data: [
                $wilayah => $found,
                'kecamatan' => $result,
                'kecamatan_lists' => $result->pluck('kecamatan')
            ]);
        } elseif ($wilayah == 'kecamatan') {
            $result = DB::table('lists_desa')->where(['kecamatan_id' => $id])->get();
            return ResponseSuccess::successUpdated(data: [
                $wilayah => $found,
                'desa' => $result,
                'desa_lists' => $result->pluck('desa')
            ]);
        } elseif ($wilayah == 'desa') {
            return ResponseSuccess::successUpdated(data: [
                $wilayah => $found,
            ]);
        } else {
            return ResponseFail::failNotFound(message: "alamat $wilayah tidak valid!");
        }
    }

    /**
     * Store
     *
     * Store a newly created resource in storage.
     */
    public function store(string $wilayah, Request $request)
    {
        $input = $request->all();
        $conditions = match ($wilayah) {
            'provinsi' => ['provinsi' => $input['provinsi'] ?? null],
            'kabupaten' => ['provinsi_id' => $input['provinsi_id'] ?? null, 'kabupaten' => $input['kabupaten'] ?? null],
            'kecamatan' => ['kabupaten_id' => $input['kabupaten_id'] ?? null, 'kecamatan' => $input['kecamatan'] ?? null],
            'desa' => ['kecamatan_id' => $input['kecamatan_id'] ?? null, 'desa' => $input['desa'] ?? null],
            default => [],
        };
        if (!$conditions) {
            return ResponseFail::failNotFound(message: "alamat $wilayah tidak valid!");
        }

        $count = $this->model()->where(column: $conditions)->count();
        if ($count > 0) {
            return ResponseFail::failNotUnique(message: "Data $wilayah sudah ada!");
        }

        try {
            $this->model()->insert($input);
        } catch (Exception $e) {
            return ResponseFail::exception(e: $e);
        }

        return ResponseSuccess::successCreated(data: [$wilayah => $input]);
    }

    /**
     * Update
     *
     * Update the specified resource in storage.
     */
    public function update(string $wilayah, string $id, Request $request)
    {
        $found = $this->model()->find($id);
        if (!$found) {
            return ResponseFail::failNotFound();
        }

        $input = $request->all();
        $conditions = match ($wilayah) {
            'provinsi' => ['provinsi' => $input['provinsi'] ?? null],
            'kabupaten' => ['provinsi_id' => $input['provinsi_id'] ?? null, 'kabupaten' => $input['kabupaten'] ?? null],
            'kecamatan' => ['kabupaten_id' => $input['kabupaten_id'] ?? null, 'kecamatan' => $input['kecamatan'] ?? null],
            'desa' => ['kecamatan_id' => $input['kecamatan_id'] ?? null, 'desa' => $input['desa'] ?? null],
            default => [],
        };
        if (!$conditions) {
            return ResponseFail::failNotFound(message: "alamat $wilayah tidak valid!");
        }

        $count = $this->model()->where(column: $conditions)->where('id', '<>', $id)->count();
        if ($count > 0) {
            return ResponseFail::failNotUnique(message: "Data $wilayah sudah ada!");
        }

        try {
            $this->model()->where(['id' => $id])->update($input);
        } catch (Exception $e) {
            return ResponseFail::exception(e: $e);
        }

        return ResponseSuccess::successUpdated(data: [$wilayah => $input]);
    }

    /**
     * Destroy
     *
     * Remove the specified resource from storage.
     */
    public function destroy(string $wilayah, string $id)
    {
        $found = $this->model()->find($id);
        if (!$found) {
            return ResponseFail::failNotFound();
        }
        try {
            $this->model()->where(['id' => $id])->delete();
        } catch (Exception $e) {
            return ResponseFail::exception(e: $e);
        }
        return ResponseSuccess::successDeleted("Data $wilayah berhasil dihapus!");
    }

    /**
     * Search
     *
     * @param Request $request
     */
    public function search(Request $request)
    {
        $provinsi = $request->query('provinsi');
        $kabupaten = $request->query('kabupaten');
        $kecamatan = $request->query('kecamatan');
        try {
            if (!$provinsi) {
                // get provinsi
                $results = DB::table('lists_provinsi')->orderBy('provinsi')->get();
                return ResponseSuccess::successFound(
                    [
                        'provinsi' => $results,
                        'provinsi_lists' => $results->pluck('provinsi'),
                    ]
                );
            } elseif (!$kabupaten) {
                // get kabupaten
                $results = DB::table('lists_alamat')
                    ->select(['kabupaten_id as id', 'kabupaten', 'provinsi_id', 'provinsi'])
                    ->where('provinsi', '=', $provinsi)
                    ->groupBy('kabupaten_id')
                    ->get();
                $pro = ['id' => $results[0]->provinsi_id, 'provinsi' => $results[0]->provinsi];
                return ResponseSuccess::successFound([
                    'provinsi' => $pro,
                    'kabupaten' => $results,
                    'kabupaten_lists' => $results->pluck('kabupaten'),
                ]);
            } elseif (!$kecamatan) {
                // get kecamatan
                $results = DB::table('lists_alamat')
                    ->select(['kecamatan_id as id', 'kecamatan', 'kabupaten_id', 'kabupaten', 'provinsi_id', 'provinsi'])
                    ->where('provinsi', '=', $provinsi)
                    ->where('kabupaten', '=', $kabupaten)
                    ->groupBy('kecamatan')
                    ->orderBy('kecamatan')
                    ->get();

                if (!$results || count($results) == 0) {
                    return ResponseFail::failNotFound("Kecamatan tidak ditemukan!");
                }
                $pro = ['id' => $results[0]->provinsi_id, 'provinsi' => $results[0]->provinsi];
                $kab = ['id' => $results[0]->kabupaten_id, 'kabupaten' => $results[0]->kabupaten];
                return ResponseSuccess::successFound([
                    'provinsi' => $pro,
                    'kabupaten' => $kab,
                    'kecamatan' => $results,
                    'kecamatan_lists' => $results->pluck('kecamatan')
                ]);
            } else {
                // get desa
                $results = DB::table('lists_alamat')
                    ->select(['desa_id as id', 'desa', 'kecamatan_id', 'kecamatan', 'kabupaten_id', 'kabupaten', 'provinsi_id', 'provinsi'])
                    ->where('provinsi', '=', $provinsi)
                    ->where('kabupaten', '=', $kabupaten)
                    ->where('kecamatan', '=', $kecamatan)
                    ->orderBy('desa')
                    ->get();

                if (!$results || count($results) == 0) {
                    return ResponseFail::failNotFound("Desa tidak ditemukan!");
                }

                $pro = ['id' => $results[0]->provinsi_id, 'provinsi' => $results[0]->provinsi];
                $kab = ['id' => $results[0]->kabupaten_id, 'kabupaten' => $results[0]->kabupaten];
                $kec = ['id' => $results[0]->kecamatan_id, 'kecamatan' => $results[0]->kecamatan];
                return ResponseSuccess::successFound([
                    'provinsi' => $pro,
                    'kabupaten' => $kab,
                    'kecamatan' => $kec,
                    'desa' => $results,
                    'desa_lists' => $results->pluck('desa')
                ]);
            }
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Kabupaten/Kota
     *
     * @param Request $request
     */
    public function listsKabupatenKota(Request $request)
    {
        $query = $request->query('q');
        $kotaLahir = null;

        $kotaLahir = DB::table('lists_kabupaten_kota')->select('kabupaten_kota');
        if ($query) {
            $kotaLahir = $kotaLahir->where('kabupaten_kota', 'LIKE', '%' . $query . '%');
        }
        $kotaLahir = $kotaLahir->orderBy('kabupaten_kota')->get();

        return ResponseSuccess::successFound(['query' => $query, 'kabupaten_kota' => $kotaLahir->pluck('kabupaten_kota')]);
    }
}
