<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'vault_file_id',
        'accessed_by',
        'action',
        'ip_address',
        'user_agent',
    ];

    public function vaultFile()
    {
        return $this->belongsTo(VaultFile::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'accessed_by');
    }
}
