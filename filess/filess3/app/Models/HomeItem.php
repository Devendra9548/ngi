<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeItem extends Model
{
    /** Real DB columns. Baaki har field 'meta' (JSON) me save hota hai. */
    public const REAL_COLUMNS = [
        'title', 'subtitle', 'description', 'image', 'image_mobile', 'link', 'button_text',
    ];

    protected $fillable = [
        'section', 'title', 'subtitle', 'description', 'image', 'image_mobile',
        'link', 'button_text', 'meta', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'meta' => 'array'];

    public function field(string $col)
    {
        if (in_array($col, self::REAL_COLUMNS, true)) {
            return $this->getAttribute($col);
        }
        return ($this->meta ?? [])[$col] ?? null;
    }

    public function setField(string $col, $value): void
    {
        if (in_array($col, self::REAL_COLUMNS, true)) {
            $this->setAttribute($col, $value);
            return;
        }
        $meta = $this->meta ?? [];
        $meta[$col] = $value;
        $this->meta = $meta;
    }
}
