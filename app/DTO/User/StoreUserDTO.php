<?php

namespace App\DTO\User;

use Illuminate\Http\Request;

class StoreUserDTO
{
    public function __construct(
        public string $name
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->get('name')
        );
    }
}
