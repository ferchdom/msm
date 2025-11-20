<?php

namespace App\Infrastructure\Eps\Compensar\Authorization\Request\Builder;

use App\Infrastructure\Eps\Compensar\Authorization\Request\CompensarAuthorizationRequest;

class CompensarAuthorizationRequestBuilder
{
    public static function build(CompensarAuthorizationRequest $request, array $config): array
    {
        $data = $request->data();

        return [
            'application_code' => $config['sApl'],
            'identification' => $config['NitPrestador'],
            'eps' => $config['CodEPS'],
            'pharmacy' => $config['PuntoAtencion'],
            'birth_date' => $data->get('birthDate'),
            'affiliate_document_type' => $data->get('documentType'),
            'affiliate_document_number' => $data->get('documentNumber'),
            'diagnosis' => $data->get('diagnosis'),
            'service' => $data->get('service'),
            'phone' => $data->get('phone'),
            'provider_id' => $data->get('providerId'),
            'provider_type' => $data->get('providerType'),
            'products' => $data->get('products'),
        ];
    }
}
