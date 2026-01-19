<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Summary of Bansus
 * @property string $id
 * @property int $member_id
 */

class Bansus extends Model
{
    protected $table = 'bansuses';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = false;
    protected $guarded = [];
    // protected $with = ['member'];
    protected $hidden = [
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = self::generateNewId();
        });

        static::created(function ($model) {
            BansusStatus::create([
                'bansus_id' => $model->id,
                'status' => 'Aktif'
            ]);
        });
        static::created(function ($model) {
            BansusPosition::create([
                'bansus_id' => $model->id,
                'jabatan' => 'Anggota'
            ]);
        });
    }

    public static function joins()
    {
        return self::query()
            ->leftJoin('bansus_statuses_max as bs', 'bansuses.id', '=', 'bs.bansus_id')
            ->leftJoin('bansus_positions_max as bj', 'bansuses.id', '=', 'bj.bansus_id')
            ->select('bansuses.*', 'bs.status_max', 'bj.jabatan_max');
    }

    public function statuses()
    {
        return $this->hasMany(BansusStatus::class, 'bansus_id', 'id')
            ->select('id', 'bansus_id', 'status', );
    }

    public function positions()
    {
        return $this->hasMany(BansusPosition::class, 'bansus_id', 'id')
            ->select('id', 'bansus_id', 'jabatan', );
    }

    private static function thisTable(): string
    {
        return (new self)->getTable();
    }

    public static function joinMember()
    {
        return self::query()->from(self::thisTable() . ' as b')->join('members as m', 'b.member_id', '=', 'm.id')
            ->select('b.id', 'b.member_id', 'm.nama as member_nama', 'm.komisariat as member_komisariat', 'm.kelompok as member_kelompok');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id')
            ->select('id', 'nama', 'komisariat', 'kelompok', );
    }

    private static function generateNewId(): string
    {

        // Get the current short year (2 digits)
        $year = (string) date('y');

        // Get all ids for the year of stopping
        $ids = self::query()
            ->where('id', 'LIKE', $year . '%')
            ->get();
        $ids = $ids->pluck('id');
        // Log::info('Existing IDs for year ' . $member->th_bergabung . ': ' . $ids->toJson());

        // Find the highest number
        $maxNumber = 0;
        foreach ($ids as $id) {
            if (preg_match('/^' . preg_quote($year, '/') . '(\d+)$/', $id, $matches)) {
                // $matches[1] adalah suffix lengkap setelah tahun, tanpa batasan panjang
                $maxNumber = max($maxNumber, (int) $matches[1]);
            }
        }

        // Log::info('Max number for year ' . $member->th_bergabung . ': ' . $maxNumber);

        $next = $maxNumber === 0 ? 1 : $maxNumber + 1;
        // Log::info('Next number for year ' . $member->th_bergabung . ': ' . $next);
        $result = $year . str_pad((string) $next, 2, '0', STR_PAD_LEFT);

        return $result;
    }

    public static function rules()
    {
        return [
            'member_id' => ['required', 'numeric', 'exists:members,id'],
        ];
    }
}
