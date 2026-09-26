<?php

namespace App\Livewire\Admin\Blog;

use App\Livewire\Admin\Concerns\Toasts;
use App\Models\BlogCategory;
use App\Models\Post;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('المدونة')]
class Index extends Component
{
    use Toasts, WithPagination;

    #[Url(except: '')]
    public string $search = '';

    /** '', published, scheduled, draft */
    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $category = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Post::class);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status', 'category'], true)) {
            $this->resetPage();
        }
    }

    public function togglePublished(int $id): void
    {
        $post = Post::findOrFail($id);
        $this->authorize('update', $post);
        $post->update([
            'is_published' => ! $post->is_published,
            'published_at' => $post->published_at ?? now(),
        ]);
        $this->toast($post->is_published ? 'تم النشر.' : 'تم تحويل المقال إلى مسودة.');
    }

    public function delete(int $id): void
    {
        $post = Post::findOrFail($id);
        $this->authorize('delete', $post);
        $post->delete();
        $this->toast(__('admin.deleted'));
    }

    public function render()
    {
        $posts = Post::query()
            ->with(['category', 'image', 'author'])
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title_ar', 'like', "%{$this->search}%")
                ->orWhere('title_en', 'like', "%{$this->search}%")
                ->orWhere('slug', 'like', "%{$this->search}%")))
            ->when($this->status === 'published', fn ($q) => $q->visible())
            ->when($this->status === 'scheduled', fn ($q) => $q->where('is_published', true)->where('published_at', '>', now()))
            ->when($this->status === 'draft', fn ($q) => $q->where('is_published', false))
            ->when($this->category !== '', fn ($q) => $q->where('blog_category_id', $this->category))
            ->orderByRaw('published_at is null desc')
            ->latestFirst()
            ->paginate(15);

        return view('livewire.admin.blog.index', [
            'posts' => $posts,
            'categories' => BlogCategory::ordered()->get(),
        ]);
    }
}
