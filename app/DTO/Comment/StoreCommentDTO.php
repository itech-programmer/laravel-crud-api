<?php

namespace App\DTO\Comment;

use Illuminate\Http\Request;

class StoreCommentDTO
{
    public function __construct(
        public int $user_id,
        public int $post_id,
        public string $body
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            user_id: $request->get('user_id'),
            post_id: $request->get('post_id'),
            body: $request->get('body')
        );
    }
}
