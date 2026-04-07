<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Status;
class UserCollection extends ResourceCollection
{

    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $status = Status::SUCCESS;
         return [
            'data' => $this->collection,
            'status' => $status->value,
            'message' => $status->message(),
            'meta_data' => ['author' => 'kashif jhanjaria'  ]
        ];
    }
}
