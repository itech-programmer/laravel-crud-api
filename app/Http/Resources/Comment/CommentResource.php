<?php

namespace App\Http\Resources\Comment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * @OA\Schema(
     *     schema="Comment",
     *     type="object",
     *     title="Comment",
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(property="user_id", type="integer", example=1),
     *     @OA\Property(property="post_id", type="integer", example=1),
     *     @OA\Property(property="body", type="string", example="This is a comment."),
     *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-08-06T12:00:00Z")
     * )
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'user_id' => $this->user_id,
            'post_id' => $this->post_id,
            'body'    => $this->body,
            'created_at' => $this->created_at,
        ];
    }
}
