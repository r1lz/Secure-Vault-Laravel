<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'storage_limit', 'global_max_upload_mb', 'global_total_server_storage_mb'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    protected static function booted()
    {
        static::deleting(function ($user) {
            foreach ($user->vaultFiles as $file) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete('vault/' . $file->stored_name);
            }
        });
    }

    public function vaultFiles()
    {
        return $this->hasMany(VaultFile::class);
    }
}
