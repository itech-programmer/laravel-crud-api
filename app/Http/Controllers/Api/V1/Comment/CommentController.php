<?php

namespace App\Http\Controllers\Api\V1\Comment;

use App\Contracts\ApiResponseServiceInterface;
use App\Contracts\Comment\CommentServiceInterface;
use App\DTO\Comment\StoreCommentDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Http\Resources\Comment\CommentResource;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function __construct(
        private readonly CommentServiceInterface $commentService,
        private readonly ApiResponseServiceInterface $apiResponse
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/comments",
     *     tags={"Comments"},
     *     summary="Get all comments",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Comment"))
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $comments = $this->commentService->getAll();
        return $this->apiResponse->success('List of comments', CommentResource::collection($comments));
    }

    /**
     * @OA\Get(
     *     path="/api/v1/comments/{id}",
     *     tags={"Comments"},
     *     summary="Get comment by ID",
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         description="Comment ID", @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200, description="Comment found",
     *         @OA\JsonContent(ref="#/components/schemas/Comment")
     *     ),
     *     @OA\Response(
     *         response=404, description="Comment not found",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Not found"))
     *     )
     * )
     */
    public function show(int $id): JsonResponse
    {
        $comment = $this->commentService->getById($id);
        return $comment
            ? $this->apiResponse->success('Comment found', new CommentResource($comment))
            : $this->apiResponse->error('Comment not found', [], 404);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/comments",
     *     tags={"Comments"},
     *     summary="Create a new comment",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id", "post_id", "body"},
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="post_id", type="integer", example=1),
     *             @OA\Property(property="body", type="string", example="This is a comment.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201, description="Comment created",
     *         @OA\JsonContent(ref="#/components/schemas/Comment")
     *     )
     * )
     */
    public function store(StoreCommentRequest $request): JsonResponse
    {
        $dto = StoreCommentDTO::fromRequest($request);
        $comment = $this->commentService->create($dto);
        return $this->apiResponse->success('Comment created', new CommentResource($comment), 201);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/comments/{id}",
     *     tags={"Comments"},
     *     summary="Update a comment",
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         description="Comment ID", @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id", "post_id", "body"},
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="post_id", type="integer", example=1),
     *             @OA\Property(property="body", type="string", example="Updated comment body.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200, description="Comment updated",
     *         @OA\JsonContent(ref="#/components/schemas/Comment")
     *     ),
     *     @OA\Response(
     *         response=404, description="Comment not found",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Not found"))
     *     )
     * )
     */
    public function update(StoreCommentRequest $request, int $id): JsonResponse
    {
        $dto = StoreCommentDTO::fromRequest($request);
        $comment = $this->commentService->update($id, $dto);
        return $comment
            ? $this->apiResponse->success('Comment updated', new CommentResource($comment))
            : $this->apiResponse->error('Comment not found', [], 404);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/comments/{id}",
     *     tags={"Comments"},
     *     summary="Delete a comment",
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         description="Comment ID", @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200, description="Comment deleted",
     *         @OA\JsonContent(@OA\Property(property="success", type="boolean", example=true))
     *     )
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->commentService->delete($id);
        return $this->apiResponse->success('Comment deleted', ['success' => $deleted]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/users/{userId}/comments",
     *     tags={"Comments"},
     *     summary="Get comments by user ID",
     *     @OA\Parameter(name="userId", in="path", required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200, description="List of comments by user",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Comment"))
     *     )
     * )
     */
    public function byUser(int $userId): JsonResponse
    {
        $comments = $this->commentService->getByUserId($userId);
        return $this->apiResponse->success('User comments', CommentResource::collection($comments));
    }

    /**
     * @OA\Get(
     *     path="/api/v1/posts/{postId}/comments",
     *     tags={"Comments"},
     *     summary="Get comments by post ID",
     *     @OA\Parameter(name="postId", in="path", required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200, description="List of comments by post",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Comment"))
     *     )
     * )
     */
    public function byPost(int $postId): JsonResponse
    {
        $comments = $this->commentService->getByPostId($postId);
        return $this->apiResponse->success('Post comments', CommentResource::collection($comments));
    }
}
