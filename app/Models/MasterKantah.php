<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterKantah extends Model
{
    use SoftDeletes;

    protected $table = 'master_kantah';

    protected $fillable = ['kanwil_id', 'kabupaten_id', 'kode', 'nama'];

    public function kanwil(): BelongsTo
    {
        return $this->belongsTo(MasterKanwil::class, 'kanwil_id');
    }

    public function kabupaten(): BelongsTo
    {
        return $this->belongsTo(MasterKabupaten::class, 'kabupaten_id');
    }
}
