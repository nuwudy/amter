<?php

namespace App\Filament\Resources\UnitResource\Pages;

use App\Filament\Resources\UnitResource;
use Filament\Resources\Pages\CreateRecord;
use Livewire\Attributes\Url;

class CreateUnit extends CreateRecord
{
    protected static string $resource = UnitResource::class;

    #[Url]
    public ?string $session_id = null;

    #[Url]
    public ?int $insert_order = null;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }

    protected function preserveFormDataWhenCreatingAnother(array $data): array
    {
        $sessionId = $data['course_session_id'] ?? $this->session_id;
        $nextOrder = $sessionId
            ? ((\App\Models\Unit::where('course_session_id', $sessionId)->max('sort_order') ?? 0) + 1)
            : (((int) ($data['sort_order'] ?? 0)) + 1);

        $preservedBlocks = [];
        foreach ((array) ($data['content_blocks'] ?? []) as $block) {
            if (($block['type'] ?? '') === 'story_page') {
                $bData = is_array($block['data'] ?? null) ? $block['data'] : [];
                $preservedBlocks[] = [
                    'type' => 'story_page',
                    'data' => [
                        'book_title' => $bData['book_title'] ?? 'By the Waters of Paradise',
                        'chapter_label' => $bData['chapter_label'] ?? null,
                        'story_text' => '',
                        'meaning_malayalam' => '',
                        'practice_prompt' => '',
                        'enable_speak_practice' => $bData['enable_speak_practice'] ?? true,
                    ],
                ];
                break;
            }
        }

        return [
            'course_session_id' => $sessionId,
            'sort_order' => $nextOrder,
            'title' => (string) $nextOrder,
            'is_published' => $data['is_published'] ?? true,
            'is_free_sample' => $data['is_free_sample'] ?? false,
            'is_registered_only' => $data['is_registered_only'] ?? false,
            'content_blocks' => $preservedBlocks,
        ];
    }

    public function getBreadcrumbs(): array
    {
        $breadcrumbs = [
            '/admin' => 'Dashboard',
            UnitResource::getUrl('index') => 'All Courses',
        ];

        if ($this->session_id) {
            $session = \App\Models\CourseSession::find($this->session_id);
            if ($session) {
                $sessionUrl = UnitResource::getUrl('index') . '?tableFilters[course_session_id][value]=' . $this->session_id;
                $breadcrumbs[$sessionUrl] = $session->title;
            }
        }

        $breadcrumbs['#'] = 'Create';

        return $breadcrumbs;
    }
}
