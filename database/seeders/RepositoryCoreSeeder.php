<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\WorkflowState;
use App\Models\File;
use App\Models\Item;
use App\Models\Person;
use App\Models\Subject;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RepositoryCoreSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $depositor = User::query()->firstOrCreate(
            ['email' => 'depositor@example.com'],
            [
                'name' => 'Depositor User',
                'password' => 'password',
                'role' => UserRole::Depositor,
                'email_verified_at' => now(),
            ]
        );

        $units = collect([
            ['name' => 'Teknik Informatika', 'slug' => 'teknik-informatika'],
            ['name' => 'Sistem Informasi', 'slug' => 'sistem-informasi'],
            ['name' => 'Manajemen', 'slug' => 'manajemen'],
            ['name' => 'Akuntansi', 'slug' => 'akuntansi'],
        ])->map(fn (array $unit) => Unit::query()->firstOrCreate(['slug' => $unit['slug']], $unit));

        $subjects = collect([
            ['term' => 'Data Mining', 'scheme' => 'local', 'slug' => 'data-mining'],
            ['term' => 'Machine Learning', 'scheme' => 'local', 'slug' => 'machine-learning'],
            ['term' => 'Sistem Informasi', 'scheme' => 'local', 'slug' => 'sistem-informasi'],
            ['term' => 'Manajemen Risiko', 'scheme' => 'local', 'slug' => 'manajemen-risiko'],
            ['term' => 'Akuntansi Keuangan', 'scheme' => 'local', 'slug' => 'akuntansi-keuangan'],
            ['term' => 'Perpustakaan Digital', 'scheme' => 'local', 'slug' => 'perpustakaan-digital'],
        ])->map(fn (array $subject) => Subject::query()->firstOrCreate(['slug' => $subject['slug']], $subject));

        $people = collect(range(1, 30))->map(function (int $index) {
            $name = sprintf('Penulis %02d', $index);

            return Person::query()->firstOrCreate(
                ['slug' => 'penulis-' . $index],
                [
                    'name' => $name,
                    'identifiers' => [
                        'orcid' => sprintf('0000-0002-%04d-%04d', 1000 + $index, 2000 + $index),
                    ],
                ]
            );
        });

        foreach (range(1, 25) as $index) {
            $title = 'Karya Ilmiah ' . $index;
            $slug = Str::slug($title . '-' . $index);

            $item = Item::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'abstract' => 'Abstrak contoh untuk item ' . $index . '.',
                    'issued_at' => now()->subDays($index),
                    'language' => 'id',
                    'metadata_jsonb' => [
                        'keywords' => ['repository', 'laravel', 'oai-pmh'],
                        'rights' => 'open access',
                    ],
                    'unit_id' => $units->random()->id,
                    'owner_user_id' => $depositor->id,
                    'workflow_state' => WorkflowState::Published,
                    'submitted_at' => now()->subDays($index + 2),
                    'published_at' => now()->subDays($index),
                    'withdrawn_at' => null,
                    'is_slug_locked' => true,
                    'status' => 'published',
                    'visibility' => 'public',
                ]
            );

            $authors = $people->random(2)->values();
            $advisor = $people->random();

            $item->people()->syncWithoutDetaching([
                $authors[0]->id => ['role' => 'author', 'order' => 1],
                $authors[1]->id => ['role' => 'author', 'order' => 2],
                $advisor->id => ['role' => 'advisor', 'order' => 1],
            ]);

            $item->subjects()->syncWithoutDetaching($subjects->random(2)->pluck('id')->all());

            File::query()->updateOrCreate(
                ['item_id' => $item->id, 'label' => 'primary'],
                [
                    'path' => 'items/' . $item->slug . '/fulltext.pdf',
                    'mime' => 'application/pdf',
                    'size' => random_int(1000000, 5000000),
                    'checksum' => hash('sha256', $item->slug),
                    'access' => 'open',
                    'embargo_until' => null,
                ]
            );
        }

        foreach (range(1, 5) as $index) {
            $title = 'Draft Karya Ilmiah ' . $index;
            $slug = Str::slug($title . '-' . $index);

            Item::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'abstract' => 'Draft item belum dipublikasikan.',
                    'issued_at' => now()->subDays(40 + $index),
                    'language' => 'id',
                    'metadata_jsonb' => [
                        'keywords' => ['draft'],
                        'rights' => 'restricted',
                    ],
                    'unit_id' => $units->random()->id,
                    'owner_user_id' => $depositor->id,
                    'workflow_state' => WorkflowState::Draft,
                    'submitted_at' => null,
                    'published_at' => null,
                    'withdrawn_at' => null,
                    'is_slug_locked' => false,
                    'status' => 'draft',
                    'visibility' => 'private',
                ]
            );
        }
    }
}
