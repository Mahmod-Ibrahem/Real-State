<?php

namespace Modules\Property\Http\Resources\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** The public compound page header: never anything an admin only sees. */
class CompoundResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->plainText((string) $this->description),
            'image' => $this->image,
            'gallery' => $this->whenLoaded('images', fn () => $this->images->pluck('image')),
            'developer' => $this->whenLoaded('developer', fn () => [
                'slug' => $this->developer->slug,
                'name' => $this->developer->name,
                'logo' => $this->developer->logo,
            ]),
            'location' => $this->whenLoaded('area', fn () => "{$this->area->name}, {$this->area->city->name}"),
        ];
    }

    /** Rich text as paragraphs of plain text, shown with whitespace-pre-line. */
    private function plainText(string $html): string
    {
        $text = preg_replace('#<br\s*/?>|</(p|h[1-6]|li)>#i', "\n", $html);

        return trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5));
    }
}
