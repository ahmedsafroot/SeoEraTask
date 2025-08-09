<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->when(
                !auth()->user() || $this->user_id !== auth()->id(),
                str()->limit($this->description, 512, '...'),
                $this->description
            ),
            'contact_mobile_number'=>$this->contact_mobile_number,
            'user' => new UserResource($this->user),
            'created_at' => $this->created_at->format('d/m/Y h:i A'),
        ];
    }
}
