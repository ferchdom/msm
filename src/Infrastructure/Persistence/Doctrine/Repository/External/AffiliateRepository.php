<?php

namespace App\Infrastructure\Persistence\Doctrine\Repository\External;

use App\Domain\Affiliate\Entity\Affiliate as AffiliateDomainEntity;
use App\Domain\Affiliate\Exception\AffiliateNotFoundException;
use App\Domain\Affiliate\Repository\AffiliateRepositoryInterface;
use App\Domain\Affiliate\ValueObject\AffiliateId;
use App\Infrastructure\Persistence\Doctrine\Entity\External\Affiliate as AffiliatePersistenceEntity;
use App\Infrastructure\Persistence\Doctrine\Entity\External\Entity as EntityPersistenceEntity;
use App\Infrastructure\Persistence\Doctrine\Entity\External\Municipality as MunicipalityPersistenceEntity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AffiliatePersistenceEntity>
 */
class AffiliateRepository extends ServiceEntityRepository implements AffiliateRepositoryInterface
{
    private EntityManagerInterface $_em;

    public function __construct(ManagerRegistry $registry)
    {
        $this->_em = $registry->getManager('mesmeric');
        parent::__construct($registry, AffiliatePersistenceEntity::class);
    }

    public function create(AffiliateDomainEntity $domain): AffiliateDomainEntity
    {
        $entity = $this->_em->getRepository(EntityPersistenceEntity::class)->findOneBy([
            'documentNumber' => $domain->getIdentificationDocument()->getNumber(),
            'documentTypeId' => $domain->getIdentificationDocument()->getType()->value
        ]) ?? new EntityPersistenceEntity();

        $municipality = $this->_em->getRepository(MunicipalityPersistenceEntity::class)->findOneBy([
            'code' => $domain->getMunicipality()
        ]);

        $entity->setFirstName($domain->getName())
            ->setMiddleName($domain->getMiddleName())
            ->setLastname($domain->getLastname())
            ->setSecondLastname($domain->getSecondLastname())
            ->setDocumentTypeId($domain->getIdentificationDocument()->getType()->value)
            ->setDocumentNumber($domain->getIdentificationDocument()->getNumber());

        $this->_em->persist($entity);

        $affiliate = new AffiliatePersistenceEntity();
        $affiliate->setEntity($entity)
            ->setAffiliateTypeId($domain->getAffiliateType()->value)
            ->setGender($domain->getGender()->value)
            ->setBirthDate($domain->getBirthdate())
            ->setEmail($domain->getEmail())
            ->setLandlinePhoneNumber($domain->getLandlinePhoneNumber())
            ->setMobilePhoneNumber($domain->getPhone())
            ->setAddress($domain->getAddress())
            ->setMunicipalityId($municipality->getId())
            ->setMunicipalityServiceId($municipality->getId())
            ->setHealthRegimeId($domain->getHealthRegime()->value)
            ->setActive(true);

        $this->_em->persist($affiliate);

        $this->_em->flush();

        $domain->setId(
            AffiliateId::fromInt($affiliate->getId())
        );

        return $domain;
    }

    /**
     * @param AffiliateDomainEntity $domain
     * @return AffiliateDomainEntity
     * @throws AffiliateNotFoundException
     */
    public function update(AffiliateDomainEntity $domain): AffiliateDomainEntity
    {
        $entity = $this->_em->getRepository(EntityPersistenceEntity::class)->findOneBy([
            'documentNumber' => $domain->getIdentificationDocument()->getNumber(),
            'documentTypeId' => $domain->getIdentificationDocument()->getType()->value
        ]);

        if (!$entity) {
            throw new AffiliateNotFoundException('El afiliado que se está intentando actualizar no existe');
        }

        $municipality = $this->_em->getRepository(MunicipalityPersistenceEntity::class)->findOneBy([
            'code' => $domain->getMunicipality()
        ]);

        $entity->setFirstName($domain->getName())
            ->setMiddleName($domain->getMiddleName())
            ->setLastname($domain->getLastname())
            ->setSecondLastname($domain->getSecondLastname())
            ->setDocumentTypeId($domain->getIdentificationDocument()->getType()->value)
            ->setDocumentNumber($domain->getIdentificationDocument()->getNumber());

        $this->_em->persist($entity);

        $affiliate = $entity->getAffiliate();

        $affiliate->setAffiliateTypeId($domain->getAffiliateType()->value)
            ->setGender($domain->getGender()->value)
            ->setBirthDate($domain->getBirthdate())
            ->setEmail($domain->getEmail())
            ->setLandlinePhoneNumber($domain->getLandlinePhoneNumber())
            ->setMobilePhoneNumber($domain->getPhone())
            ->setAddress($domain->getAddress())
            ->setMunicipalityId($municipality->getId())
            ->setMunicipalityServiceId($municipality->getId())
            ->setHealthRegimeId($domain->getHealthRegime()->value)
            ->setActive(true);

        $this->_em->persist($affiliate);

        $this->_em->flush();

        $domain->setId(
            AffiliateId::fromInt($affiliate->getId())
        );

        return $domain;
    }
}
