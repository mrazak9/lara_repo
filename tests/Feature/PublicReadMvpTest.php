<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Item;
use App\Models\Person;
use App\Models\Subject;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicReadMvpTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_routes_return_success(): void
    {
        [$item, $file, $unit, $subject, $author] = $this->seedSinglePublishedItem();

        $this->get('/')->assertOk();
        $this->get('/browse/year/' . now()->year)->assertOk();
        $this->get('/browse/unit/' . $unit->slug)->assertOk();
        $this->get('/browse/subject/' . $subject->slug)->assertOk();
        $this->get('/browse/author/' . $author->slug)->assertOk();
        $this->get('/items/' . $item->slug)->assertOk();
    }

    public function test_embargo_file_is_blocked(): void
    {
        [$item, $file] = $this->seedSinglePublishedItem();

        $file->update([
            'access' => 'embargo',
            'embargo_until' => now()->addDays(7),
        ]);

        $this->get('/items/' . $item->slug . '/download/' . $file->id)
            ->assertStatus(423)
            ->assertSee('File Masih Embargo');
    }

    public function test_open_file_can_be_downloaded(): void
    {
        [$item, $file] = $this->seedSinglePublishedItem();

        Storage::disk('local')->put($file->path, 'dummy pdf content');

        $this->get('/items/' . $item->slug . '/download/' . $file->id)
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition');
    }

    private function seedSinglePublishedItem(): array
    {
        $unit = Unit::query()->create([
            'id' => (string) Str::uuid(),
            'name' => 'Teknik Informatika',
            'slug' => 'teknik-informatika',
        ]);

        $subject = Subject::query()->create([
            'id' => (string) Str::uuid(),
            'term' => 'Data Mining',
            'scheme' => 'local',
            'slug' => 'data-mining',
        ]);

        $author = Person::query()->create([
            'id' => (string) Str::uuid(),
            'name' => 'Penulis Satu',
            'slug' => 'penulis-satu',
            'identifiers' => ['orcid' => '0000-0000-0000-0001'],
        ]);

        $item = Item::query()->create([
            'id' => (string) Str::uuid(),
            'slug' => 'karya-ilmiah-contoh',
            'title' => 'Karya Ilmiah Contoh',
            'abstract' => 'Abstrak contoh',
            'issued_at' => now()->subDay(),
            'language' => 'id',
            'metadata_jsonb' => ['keywords' => ['contoh']],
            'unit_id' => $unit->id,
            'status' => 'published',
            'visibility' => 'public',
        ]);

        $item->people()->attach($author->id, ['role' => 'author', 'order' => 1]);
        $item->subjects()->attach($subject->id);

        $file = File::query()->create([
            'id' => (string) Str::uuid(),
            'item_id' => $item->id,
            'path' => 'items/karya-ilmiah-contoh/fulltext.pdf',
            'mime' => 'application/pdf',
            'size' => 123456,
            'checksum' => hash('sha256', 'karya-ilmiah-contoh'),
            'access' => 'open',
            'embargo_until' => null,
            'label' => 'primary',
        ]);

        return [$item, $file, $unit, $subject, $author];
    }
}
