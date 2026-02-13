<?php

namespace Tests\Feature;

use App\Models\Item;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OaiPmhFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_identify_returns_valid_oai_xml(): void
    {
        $this->get('/oai?verb=Identify')
            ->assertOk()
            ->assertHeader('content-type', 'text/xml; charset=UTF-8')
            ->assertSee('<OAI-PMH', false)
            ->assertSee('<Identify>', false)
            ->assertSee('<protocolVersion>2.0</protocolVersion>', false);
    }

    public function test_list_records_returns_oai_dc_records(): void
    {
        $this->get('/oai?verb=ListRecords&metadataPrefix=oai_dc')
            ->assertOk()
            ->assertSee('<ListRecords', false)
            ->assertSee('<record', false)
            ->assertSee('<oai_dc:dc', false)
            ->assertSee('<dc:title>', false);
    }

    public function test_get_record_returns_single_record(): void
    {
        $item = Item::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->firstOrFail();

        $identifier = 'oai:localhost:' . $item->id;

        $this->get('/oai?verb=GetRecord&metadataPrefix=oai_dc&identifier=' . urlencode($identifier))
            ->assertOk()
            ->assertSee('<GetRecord', false)
            ->assertSee($item->title, false);
    }

    public function test_bad_verb_returns_oai_error_code(): void
    {
        $this->get('/oai?verb=UnknownVerb')
            ->assertStatus(400)
            ->assertSee('code="badVerb"', false);
    }

    public function test_invalid_metadata_prefix_returns_error(): void
    {
        $this->get('/oai?verb=ListRecords&metadataPrefix=marc21')
            ->assertStatus(400)
            ->assertSee('code="cannotDisseminateFormat"', false);
    }

    public function test_get_record_with_unknown_identifier_returns_error(): void
    {
        $this->get('/oai?verb=GetRecord&metadataPrefix=oai_dc&identifier=oai%3Alocalhost%3Aunknown-id')
            ->assertStatus(400)
            ->assertSee('code="idDoesNotExist"', false);
    }

    public function test_list_records_with_future_from_returns_no_records_match(): void
    {
        $future = now()->addYears(3)->format('Y-m-d');

        $this->get('/oai?verb=ListRecords&metadataPrefix=oai_dc&from=' . $future)
            ->assertStatus(400)
            ->assertSee('code="noRecordsMatch"', false);
    }
}
