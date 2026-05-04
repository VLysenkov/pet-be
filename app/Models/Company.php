<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Company extends Model
{
    protected $fillable = [
        'name',
        'allowed_email_domains',
    ];

    protected function casts(): array
    {
        return [
            'allowed_email_domains' => 'array',
        ];
    }

    public function emailMatchesAllowedDomain(string $email): bool
    {
        if (empty($this->allowed_email_domains)) {
            return true;
        }

        $domain = Str::after(strtolower($email), '@');
        $allowedDomains = array_map('strtolower', $this->allowed_email_domains);

        return in_array($domain, $allowedDomains, true);
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function skillMatrices(): HasMany
    {
        return $this->hasMany(SkillMatrix::class);
    }
}
