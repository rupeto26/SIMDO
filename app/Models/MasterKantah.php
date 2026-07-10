<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterKantah extends Model
{
    use SoftDeletes;

    protected $table = 'master_kantah';

    protected $fillable = ['kanwil_id', 'kode', 'nama'];

    public function kanwil(): BelongsTo
    {
        return $this->belongsTo(MasterKanwil::class, 'kanwil_id');
    }
}
