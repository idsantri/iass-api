<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bansus extends Model
{
    protected $table = 'bansuses';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = false;
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = self::generateNewId();
        });

        // static::created(function ($model) {
        //     BansusStatus::create([
        //         'bansus_id' => $model->id,
        //         'status' => 'Aktif'
        //     ]);
        // });
        // static::created(function ($model) {
        //     BansusPosition::create([
        //         'bansus_id' => $model->id,
        //         'position' => 'Anggota'
        //     ]);
        // });
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id');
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
}
