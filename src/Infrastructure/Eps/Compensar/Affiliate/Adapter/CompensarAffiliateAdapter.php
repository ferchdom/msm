<?php

namespace App\Infrastructure\Eps\Compensar\Affiliate\Adapter;

use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Affiliate\Enum\AffiliateType;
use App\Domain\Affiliate\Enum\HealthRegime;
use App\Domain\Affiliate\ValueObject\CollectDetailId;
use App\Domain\Pharmacy\Entity\PharmacyLocation;
use App\Domain\Shared\Enum\Eps;
use App\Domain\Shared\Enum\Gender;
use App\Domain\Shared\ValueObject\ContractId;
use App\Domain\Shared\ValueObject\DocumentType;
use App\Domain\Shared\ValueObject\IdentificationDocument;
use DateMalformedStringException;
use DateTimeImmutable;

class CompensarAffiliateAdapter
{
    /**
     * @param array $raw
     * @param Eps $eps
     * @return Affiliate
     * @throws DateMalformedStringException
     */
    public function toDomain(array $raw, Eps $eps): Affiliate
    {
        return new Affiliate(
            id: null,
            epsCode: $eps,
            name: $raw['DatosBasicos'][0]['PrimerNombre'],
            middleName: $raw['DatosBasicos'][0]['SegundoNombre'],
            lastname: $raw['DatosBasicos'][0]['PrimerApellido'],
            secondLastname: $raw['DatosBasicos'][0]['SegundoApellido'],
            identificationDocument: new IdentificationDocument(
                DocumentType::fromExternal($raw['DatosBasicos'][0]['TIDAfiliado'], $eps),
                $raw['DatosBasicos'][0]['IDAfiliado']
            ),
            gender: Gender::fromExternal($raw['DatosBasicos'][0]['Genero'], $eps),
            birthdate: new DateTimeImmutable($raw['DatosBasicos'][0]['FecNacimiento']),
            email: $raw['DatosBasicos'][0]['CorreoElectroAfiliado'],
            phone: $raw['DatosBasicos'][0]['CelAfiliado'],
            landlinePhoneNumber: $raw['DatosBasicos'][0]['TelAfiliado'],
            address: $raw['DatosBasicos'][0]['DirAfiliado'],
            healthRegime: HealthRegime::fromExternal($raw['DatosBasicos'][0]['TipoUsuario'], $eps),
            affiliateType: AffiliateType::fromExternal($raw['DatosBasicos'][0]['TipoAfiliado'], $eps),
            municipality: $raw['DatosBasicos'][0]['CodCiudad'],
            municipalityService: $raw['DatosBasicos'][0]['CodCiudad'],
            active: true,
            contractId: ContractId::fromInt(99992),
            collectDetailId: CollectDetailId::fromInt(100069),
            pharmacyLocation: new PharmacyLocation(
                $raw['Ubicacion'][0]['CodigoSede'],
                $raw['Ubicacion'][0]['SedeCapita'],
                $raw['Ubicacion'][0]['SedeCapitaGeneral'],
            )
        );
    }
}
