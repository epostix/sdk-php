<?php

declare(strict_types=1);

namespace Epostix;

use Epostix\Generated\Operations;

final class ContactsResource extends Generated\Resource\ContactsResource
{
    public function downloadContactExport(string $export_id, ?RequestOptions $options = null): RawContent
    {
        $raw = $this->transport->sendOnce(
            Operations::get('downloadContactExport'),
            new ExecuteInput(path: [$export_id]),
            $options,
        );

        return new RawContent(
            $raw->response->getBody(),
            $raw->response->getHeaderLine('Content-Type'),
            $raw->metadata,
        );
    }
}
