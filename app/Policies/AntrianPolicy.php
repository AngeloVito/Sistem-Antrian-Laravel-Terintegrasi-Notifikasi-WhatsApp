<?php

namespace App\Policies;

use App\Models\Antrian;
use App\Models\User;

class AntrianPolicy
{
    // Pengecekan agar Semua Operasi Hanya Dapat diakses oleh Petugas yang Memiliki ID yang Terhubung Sesuai Loket
    public function before(User $user, string $ability): bool|null
    {
        if (is_null($user->id_loket)) {
            return false;   // (id = is_null) atau Admin tidak dapat mengoperasikan antrian
        }

        return null;
    }

    // Pengecekan Policy Petugas untuk Mengelola Antrian berdasarkan Loket
    public function call(User $user, Antrian $antrian): bool
    {
        return $user->id_loket === $antrian->id_loket;
    }

    public function service(User $user, Antrian $antrian): bool
    {
        return $user->id_loket === $antrian->id_loket;
    }

    public function finish(User $user, Antrian $antrian): bool
    {
        return $user->id_loket === $antrian->id_loket;
    }

    public function skip(User $user, Antrian $antrian): bool
    {
        return $user->id_loket === $antrian->id_loket;
    }

    public function canceled(User $user, Antrian $antrian): bool
    {
        return $user->id_loket === $antrian->id_loket;
    }

    public function delete(User $user, Antrian $antrian): bool
    {
        return $user->id_loket === $antrian->id_loket;
    }
}