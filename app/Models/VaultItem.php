<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaultItem extends Model
{
    protected $table = 'vault_items';

    protected $fillable = ['item', 'why', 'heir', 'checked_on'];

    protected $casts = ['checked_on' => 'date'];
}
