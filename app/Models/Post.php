<?php

namespace App\Models;

use App\Enums\PostStatus;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['status' => PostStatus::class];
    }

    public function excerpt(): string
    {
        return mb_substr($this->body, 0, 100);
    }
}
