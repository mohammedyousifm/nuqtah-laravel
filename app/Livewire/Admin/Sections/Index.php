<?php

namespace App\Livewire\Admin\Sections;

use App\Models\Section;
use App\Support\SectionConfig;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('نصوص الأقسام')]
class Index extends Component
{
    public function mount(): void
    {
        $this->authorize('viewAny', Section::class);
    }

    public function render()
    {
        return view('livewire.admin.sections.index', [
            'sections' => Section::whereIn('key', array_keys(SectionConfig::SECTIONS))->get()->keyBy('key'),
            'config' => SectionConfig::SECTIONS,
        ]);
    }
}
