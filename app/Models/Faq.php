<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'question', 'question_en', 'question_ko', 'question_ja', 'question_zh_cn', 'question_zh_tw',
        'answer', 'answer_en', 'answer_ko', 'answer_ja', 'answer_zh_cn', 'answer_zh_tw',
        'category', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    private function getTranslatedField(string $base): string
    {
        $locale = app()->getLocale();
        $field = match($locale) {
            'en' => "{$base}_en",
            'ko' => "{$base}_ko",
            'ja' => "{$base}_ja",
            'zh-cn' => "{$base}_zh_cn",
            'zh-tw' => "{$base}_zh_tw",
            default => $base,
        };
        return $this->{$field} ?? $this->{$base} ?? '';
    }

    public function getTranslatedQuestion(): string { return $this->getTranslatedField('question'); }
    public function getTranslatedAnswer(): string { return $this->getTranslatedField('answer'); }

    public function scopeActive($query) { return $query->where('is_active', true)->orderBy('sort_order'); }
}
