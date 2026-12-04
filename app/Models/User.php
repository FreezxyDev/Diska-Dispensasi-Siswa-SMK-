<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function admin()  { return $this->hasOne(Admin::class); }
    public function siswa()  { return $this->hasOne(Siswa::class); }
    public function guru()   { return $this->hasOne(Guru::class); }

    public function profil()
    {
        return match($this->role) {
            'admin' => $this->admin,
            'siswa' => $this->siswa,
            'guru'  => $this->guru,
            default => null,
        };
    }

    public function isAdmin() { return $this->role === 'admin'; }
    public function isSiswa() { return $this->role === 'siswa'; }
    public function isGuru()  { return $this->role === 'guru'; }
}
