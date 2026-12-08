<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class LibraryItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'type'       => $this->type,
            'user_id'      => $this->user_id,
            'content'    => $this->content,
            'attachment'    => $this->attachment,
            'mime_type'   => $this->attachment ?$this->mime_type:null,
            'size'  => $this->attachment ?$this->size:null,
            'path'       => $this->attachment ? url("/api/v1/library/{$this->id}") : null,
            'notes'      => $this->notes,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}