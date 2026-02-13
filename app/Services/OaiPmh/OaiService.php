<?php

namespace App\Services\OaiPmh;

use App\Models\Item;
use Carbon\CarbonImmutable;
use DOMDocument;
use DOMElement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OaiService
{
    private const OAI_NS = 'http://www.openarchives.org/OAI/2.0/';
    private const OAI_DC_NS = 'http://www.openarchives.org/OAI/2.0/oai_dc/';
    private const DC_NS = 'http://purl.org/dc/elements/1.1/';
    private const XSI_NS = 'http://www.w3.org/2001/XMLSchema-instance';

    public function handle(Request $request): array
    {
        $verb = (string) $request->query('verb', '');

        if ($verb === '') {
            return $this->error($request, 'badVerb', 'Parameter verb wajib diisi.');
        }

        return match ($verb) {
            'Identify' => $this->identify($request),
            'ListRecords' => $this->listRecords($request),
            'GetRecord' => $this->getRecord($request),
            default => $this->error($request, 'badVerb', 'Verb tidak didukung.'),
        };
    }

    private function identify(Request $request): array
    {
        $doc = $this->createBaseDocument($request);
        $root = $doc->documentElement;

        $identify = $doc->createElementNS(self::OAI_NS, 'Identify');
        $identify->appendChild($doc->createElementNS(self::OAI_NS, 'repositoryName', config('app.name', 'INABA Repository')));
        $identify->appendChild($doc->createElementNS(self::OAI_NS, 'baseURL', route('oai')));
        $identify->appendChild($doc->createElementNS(self::OAI_NS, 'protocolVersion', '2.0'));
        $identify->appendChild($doc->createElementNS(self::OAI_NS, 'adminEmail', (string) config('mail.from.address', 'admin@example.com')));
        $identify->appendChild($doc->createElementNS(self::OAI_NS, 'earliestDatestamp', $this->earliestDatestamp()));
        $identify->appendChild($doc->createElementNS(self::OAI_NS, 'deletedRecord', 'no'));
        $identify->appendChild($doc->createElementNS(self::OAI_NS, 'granularity', 'YYYY-MM-DDThh:mm:ssZ'));
        $root->appendChild($identify);

        return ['xml' => $doc->saveXML(), 'status' => 200];
    }

    private function listRecords(Request $request): array
    {
        $metadataPrefix = (string) $request->query('metadataPrefix', '');
        if ($metadataPrefix !== 'oai_dc') {
            return $this->error($request, 'cannotDisseminateFormat', 'metadataPrefix harus oai_dc.');
        }

        $from = $this->parseDateArgument((string) $request->query('from', ''), 'from', $request);
        if (isset($from['error'])) {
            return $from;
        }

        $until = $this->parseDateArgument((string) $request->query('until', ''), 'until', $request);
        if (isset($until['error'])) {
            return $until;
        }

        /** @var CarbonImmutable|null $fromDate */
        $fromDate = $from['value'] ?? null;
        /** @var CarbonImmutable|null $untilDate */
        $untilDate = $until['value'] ?? null;

        $query = $this->publishedPublicItemsQuery()
            ->with(['people', 'subjects', 'files', 'unit'])
            ->orderBy('updated_at')
            ->orderBy('id');

        if ($fromDate) {
            $query->where('updated_at', '>=', $fromDate);
        }

        if ($untilDate) {
            $query->where('updated_at', '<=', $untilDate);
        }

        $items = $query->get();
        if ($items->isEmpty()) {
            return $this->error($request, 'noRecordsMatch', 'Tidak ada record yang cocok.');
        }

        $doc = $this->createBaseDocument($request);
        $root = $doc->documentElement;
        $listRecords = $doc->createElementNS(self::OAI_NS, 'ListRecords');

        foreach ($items as $item) {
            $record = $doc->createElementNS(self::OAI_NS, 'record');
            $this->appendHeader($doc, $record, $item);
            $this->appendMetadata($doc, $record, $item);
            $listRecords->appendChild($record);
        }

        $root->appendChild($listRecords);

        return ['xml' => $doc->saveXML(), 'status' => 200];
    }

    private function getRecord(Request $request): array
    {
        $metadataPrefix = (string) $request->query('metadataPrefix', '');
        if ($metadataPrefix !== 'oai_dc') {
            return $this->error($request, 'cannotDisseminateFormat', 'metadataPrefix harus oai_dc.');
        }

        $identifier = (string) $request->query('identifier', '');
        if ($identifier === '') {
            return $this->error($request, 'badArgument', 'identifier wajib diisi untuk GetRecord.');
        }

        $itemId = $this->extractLocalIdentifier($identifier);
        if ($itemId === null) {
            return $this->error($request, 'idDoesNotExist', 'Identifier tidak ditemukan.');
        }

        if (! Str::isUuid($itemId)) {
            return $this->error($request, 'idDoesNotExist', 'Identifier tidak ditemukan.');
        }

        $item = $this->publishedPublicItemsQuery()
            ->with(['people', 'subjects', 'files', 'unit'])
            ->where('id', $itemId)
            ->first();

        if (! $item) {
            return $this->error($request, 'idDoesNotExist', 'Identifier tidak ditemukan.');
        }

        $doc = $this->createBaseDocument($request);
        $root = $doc->documentElement;
        $getRecord = $doc->createElementNS(self::OAI_NS, 'GetRecord');

        $record = $doc->createElementNS(self::OAI_NS, 'record');
        $this->appendHeader($doc, $record, $item);
        $this->appendMetadata($doc, $record, $item);
        $getRecord->appendChild($record);

        $root->appendChild($getRecord);

        return ['xml' => $doc->saveXML(), 'status' => 200];
    }

    private function error(Request $request, string $code, string $message): array
    {
        $doc = $this->createBaseDocument($request);
        $root = $doc->documentElement;

        $error = $doc->createElementNS(self::OAI_NS, 'error', $message);
        $error->setAttribute('code', $code);
        $root->appendChild($error);

        return ['xml' => $doc->saveXML(), 'status' => 400, 'error' => true];
    }

    private function createBaseDocument(Request $request): DOMDocument
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        $root = $doc->createElementNS(self::OAI_NS, 'OAI-PMH');
        $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:xsi', self::XSI_NS);
        $root->setAttributeNS(
            self::XSI_NS,
            'xsi:schemaLocation',
            'http://www.openarchives.org/OAI/2.0/ http://www.openarchives.org/OAI/2.0/OAI-PMH.xsd'
        );
        $doc->appendChild($root);

        $root->appendChild($doc->createElementNS(self::OAI_NS, 'responseDate', now('UTC')->format('Y-m-d\TH:i:s\Z')));

        $requestNode = $doc->createElementNS(self::OAI_NS, 'request', route('oai'));
        foreach ($request->query() as $key => $value) {
            if (is_scalar($value)) {
                $requestNode->setAttribute((string) $key, (string) $value);
            }
        }
        $root->appendChild($requestNode);

        return $doc;
    }

    private function appendHeader(DOMDocument $doc, DOMElement $record, Item $item): void
    {
        $header = $doc->createElementNS(self::OAI_NS, 'header');
        $header->appendChild($doc->createElementNS(self::OAI_NS, 'identifier', $this->buildOaiIdentifier($item->id)));
        $header->appendChild($doc->createElementNS(self::OAI_NS, 'datestamp', $item->updated_at->utc()->format('Y-m-d\TH:i:s\Z')));
        $record->appendChild($header);
    }

    private function appendMetadata(DOMDocument $doc, DOMElement $record, Item $item): void
    {
        $metadata = $doc->createElementNS(self::OAI_NS, 'metadata');

        $oaiDc = $doc->createElementNS(self::OAI_DC_NS, 'oai_dc:dc');
        $oaiDc->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:dc', self::DC_NS);
        $oaiDc->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:xsi', self::XSI_NS);
        $oaiDc->setAttributeNS(
            self::XSI_NS,
            'xsi:schemaLocation',
            'http://www.openarchives.org/OAI/2.0/oai_dc/ http://www.openarchives.org/OAI/2.0/oai_dc.xsd'
        );

        $this->appendDcNode($doc, $oaiDc, 'title', $item->title);

        foreach ($item->people->where('pivot.role', 'author') as $author) {
            $this->appendDcNode($doc, $oaiDc, 'creator', $author->name);
        }

        foreach ($item->people->where('pivot.role', 'advisor') as $advisor) {
            $this->appendDcNode($doc, $oaiDc, 'contributor', $advisor->name);
        }

        foreach ($item->subjects as $subject) {
            $this->appendDcNode($doc, $oaiDc, 'subject', $subject->term);
        }

        $keywords = $item->metadata_jsonb['keywords'] ?? [];
        if (is_array($keywords)) {
            foreach ($keywords as $keyword) {
                if (is_string($keyword) && trim($keyword) !== '') {
                    $this->appendDcNode($doc, $oaiDc, 'subject', $keyword);
                }
            }
        }

        $this->appendDcNode($doc, $oaiDc, 'description', (string) ($item->abstract ?? ''));
        $this->appendDcNode($doc, $oaiDc, 'publisher', config('app.name', 'INABA Repository'));

        if ($item->issued_at) {
            $this->appendDcNode($doc, $oaiDc, 'date', $item->issued_at->format('Y-m-d'));
        }

        $this->appendDcNode($doc, $oaiDc, 'identifier', route('items.show', $item->slug));
        $this->appendDcNode($doc, $oaiDc, 'language', (string) ($item->language ?? 'id'));

        $openPdf = $item->files->first(fn ($file) => $file->access === 'open');
        if ($openPdf && $openPdf->mime) {
            $this->appendDcNode($doc, $oaiDc, 'format', $openPdf->mime);
        }

        $rights = $item->metadata_jsonb['rights'] ?? null;
        if (is_string($rights) && trim($rights) !== '') {
            $this->appendDcNode($doc, $oaiDc, 'rights', $rights);
        }

        $metadata->appendChild($oaiDc);
        $record->appendChild($metadata);
    }

    private function appendDcNode(DOMDocument $doc, DOMElement $parent, string $tag, string $value): void
    {
        if (trim($value) === '') {
            return;
        }

        $parent->appendChild($doc->createElementNS(self::DC_NS, 'dc:' . $tag, $value));
    }

    private function buildOaiIdentifier(string $itemId): string
    {
        $host = parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST) ?: 'localhost';

        return 'oai:' . $host . ':' . $itemId;
    }

    private function extractLocalIdentifier(string $identifier): ?string
    {
        if (! str_starts_with($identifier, 'oai:')) {
            return null;
        }

        $parts = explode(':', $identifier, 3);
        if (count($parts) !== 3 || trim($parts[2]) === '') {
            return null;
        }

        return $parts[2];
    }

    private function earliestDatestamp(): string
    {
        $date = $this->publishedPublicItemsQuery()
            ->orderBy('updated_at')
            ->value('updated_at');

        if (! $date) {
            return now('UTC')->format('Y-m-d\TH:i:s\Z');
        }

        return CarbonImmutable::parse($date)->utc()->format('Y-m-d\TH:i:s\Z');
    }

    private function parseDateArgument(string $value, string $field, Request $request): array
    {
        if ($value === '') {
            return ['value' => null];
        }

        try {
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
                return ['value' => CarbonImmutable::createFromFormat('Y-m-d', $value, 'UTC')->startOfDay()];
            }

            return ['value' => CarbonImmutable::parse($value)->utc()];
        } catch (\Throwable) {
            return $this->error($request, 'badArgument', "Format parameter {$field} tidak valid.");
        }
    }

    private function publishedPublicItemsQuery(): Builder
    {
        return Item::query()
            ->where('status', 'published')
            ->where('visibility', 'public');
    }
}
