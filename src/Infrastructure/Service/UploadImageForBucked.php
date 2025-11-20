<?php

namespace App\Infrastructure\Service;

use App\DataTransfer\RequirementDataTransfer;
use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class UploadImageForBucked
{
    public function __construct(
        private HttpClientInterface $client,
        private array $config
    ) { }

    public function upload(RequirementDataTransfer $dto, int $prescriptionId): ?string
    {
        $concept = uniqid('documento_de_identidad_');
        if ($dto->concept === 'prescription') {
            $concept = uniqid('ordenoriginal_');
        }

        $response = $this->client->request('POST', $this->config['bucket'], [
            'headers' => [
                'Content-Type' => 'application/json',
                'token' => $this->config['token'],
            ],
            'body' => json_encode([
                'filePath' => sprintf('%s/%s/%s.jpeg', date('Y/m/d'), $prescriptionId, $concept),
                'base64Data' => $dto->data,
                'overwriteIfExists' => true
            ])
        ]);

        if ($response->getStatusCode() !== 200) {
            return null;
        }

        return $response->getContent();
    }
}
