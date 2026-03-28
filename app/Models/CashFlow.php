<?php

namespace App\Models;

use App\Policies\CashFlowPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
/**
 * @property int $id
 * @property string $rekening
 * @property string $keterangan
 * @property string $flag
 * @property int $nominal
 * @property string|null $atas_nama
 * @property string $catatan
 */

#[UsePolicy(CashFlowPolicy::class)]
class CashFlow extends Model
{
    use HideFieldsTrait, UserByTrait;

    protected $table = 'cash_flows';
    protected $guarded = [];
    public $incrementing = true;
    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $casts = [
        'id' => 'integer',
        'nominal' => 'integer',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'rekening', 'slug');
    }

    public static function CashFlowSum()
    {
        return DB::table('cash_flows_sum');
    }

    public static function rules()
    {
        return [
            'rekening' => 'required|string|min:4|max:50',
            'keterangan' => 'required|string|max:255',
            'flag' => 'required|in:in,out',
            'nominal' => 'required|numeric',
            'atas_nama' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:255',
        ];
    }
}
