<?php

namespace App\Livewire\Admin;

use App\Http\Requests\Admin\StatisticRequest;
use App\Livewire\Admin\Concerns\InlineCrud;
use App\Models\Statistic;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('الإحصائيات')]
class Statistics extends Component
{
    use InlineCrud;

    protected function modelClass(): string
    {
        return Statistic::class;
    }

    protected function requestClass(): string
    {
        return StatisticRequest::class;
    }

    protected function defaults(): array
    {
        return ['value' => 0, 'prefix' => '', 'suffix' => '+', 'label_ar' => '', 'label_en' => '', 'icon' => 'chart', 'is_published' => true];
    }

    public function render()
    {
        return view('livewire.admin.statistics', ['statistics' => Statistic::ordered()->get()]);
    }
}
