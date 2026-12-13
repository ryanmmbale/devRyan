<?php

namespace App\Livewire\Admin;

use App\Actions\PublicFileUrl;
use Illuminate\Support\Arr;
use App\Models\Setting;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('Pages')]
class Pages extends Component
{
    use WithFileUploads;

    #[Url(except: 'hero')]
    public string $tab = 'hero';

    /** @var array<string, string> */
    public array $text = [];

    /** @var list<string> */
    public array $tools = [];

    /** @var list<string> */
    public array $stack = [];

    /** @var list<array{label: string, url: string}> */
    public array $socials = [];

    /** @var list<string> */
    public array $about = [];

    /**
     * A pending portrait upload, held until it is saved or discarded.
     */
    public ?TemporaryUploadedFile $photo = null;

    /**
     * Plain string settings, in the order they appear in the form.
     */
    private const TEXT_KEYS = [
        'hero.headline', 'hero.accent', 'hero.intro',
        'profile.role', 'profile.location', 'profile.timezone',
        'profile.now_building', 'profile.open_to',
        'contact.headline', 'contact.accent',
        'profile.email', 'profile.name', 'profile.tagline',
        'about.cv_url',
    ];

    public function mount(): void
    {
        // wire:model="text.hero.headline" binds $text['hero']['headline'], so
        // the form state is nested and only flattened back to dotted setting
        // keys on save. Writing flat keys here would be shadowed by binding.
        foreach (self::TEXT_KEYS as $key) {
            data_set($this->text, $key, (string) Setting::value($key, ''));
        }

        $this->tools = Setting::list('tools');
        $this->stack = Setting::list('stack');
        $this->about = Setting::list('about.paragraphs');
        $this->socials = Setting::list('socials');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'tools' => ['array'],
            'tools.*' => ['required', 'string', 'max:40'],
            'stack' => ['array'],
            'stack.*' => ['required', 'string', 'max:40'],
            'about' => ['array'],
            'about.*' => ['required', 'string', 'max:600'],
            'socials' => ['array'],
            'socials.*.label' => ['required', 'string', 'max:40'],
            'socials.*.url' => ['required', 'string', 'max:255'],
        ];

        foreach (self::TEXT_KEYS as $key) {
            $rules['text.'.$key] = ['nullable', 'string', 'max:400'];
        }

        $rules['text.profile.email'] = ['nullable', 'email', 'max:255'];
        $rules['text.about.cv_url'] = ['nullable', 'url', 'max:500'];

        return $rules;
    }

    /**
     * The portrait shown at the top of the About section.
     */
    public function photoUrl(): ?string
    {
        return app(PublicFileUrl::class)(Setting::value('about.photo'));
    }

    public function savePhoto(): void
    {
        $this->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $previous = Setting::value('about.photo');

        Setting::put('about.photo', $this->photo->store('site', 'public'));

        if (filled($previous)) {
            Storage::disk('public')->delete($previous);
        }

        $this->reset('photo');

        Flux::toast(text: __('Photo updated.'), variant: 'success');
    }

    public function removePhoto(): void
    {
        if (filled($path = Setting::value('about.photo'))) {
            Storage::disk('public')->delete($path);
        }

        Setting::put('about.photo', null);
        $this->reset('photo');

        Flux::toast(text: __('Photo removed.'), variant: 'success');
    }

    public function addTool(): void
    {
        $this->tools[] = '';
    }

    public function removeTool(int $index): void
    {
        unset($this->tools[$index]);
        $this->tools = array_values($this->tools);
    }

    public function addStack(): void
    {
        $this->stack[] = '';
    }

    public function removeStack(int $index): void
    {
        unset($this->stack[$index]);
        $this->stack = array_values($this->stack);
    }

    public function addParagraph(): void
    {
        $this->about[] = '';
    }

    public function removeParagraph(int $index): void
    {
        unset($this->about[$index]);
        $this->about = array_values($this->about);
    }

    public function addSocial(): void
    {
        $this->socials[] = ['label' => '', 'url' => ''];
    }

    public function removeSocial(int $index): void
    {
        unset($this->socials[$index]);
        $this->socials = array_values($this->socials);
    }

    public function save(): void
    {
        $this->validate();

        Setting::putMany([
            ...Arr::dot($this->text),
            'tools' => array_values(array_filter($this->tools, filled(...))),
            'stack' => array_values(array_filter($this->stack, filled(...))),
            'about.paragraphs' => array_values(array_filter($this->about, filled(...))),
            'socials' => array_values($this->socials),
        ]);

        Flux::toast(text: __('Saved. The site is updated.'), variant: 'success');
    }

    public function render(): mixed
    {
        return view('livewire.admin.pages');
    }
}
