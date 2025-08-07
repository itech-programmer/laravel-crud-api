<?php

namespace App\DTO\Post;

use Illuminate\Http\Request;

class StorePostDTO
{
    public function __construct(
        public int $user_id,
        public string $body,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            user_id: $request->get('user_id'),
            body: $request->get('body'),
        );
    }
}
