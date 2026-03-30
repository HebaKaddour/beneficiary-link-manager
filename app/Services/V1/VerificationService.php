<?php
namespace App\Services\V1;

use App\Models\Link;
use Illuminate\Support\Str;

class VerificationService{
        public function createSingleUseLink(string $phone): Link
    {
        return Link::create([
            'token'      => (string) Str::uuid(),
            'phone'      => $phone,
            'is_used'    => false,
            'expires_at' => now()->addHours(24),
        ]);
    }

}
