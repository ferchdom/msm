<?php

namespace App\Presentation\Controller;

use App\Application\Affiliate\Process\AffiliateManagementProcess;
use App\Application\Authorization\UseCase\CreateAuthorizationUseCase;
use App\Application\Product\Command\HomologateProductsByDciCommand;
use App\Application\Product\DataTransfer\ProductDciRequest;
use App\Application\Product\UseCase\HomologateProductsByDciUseCase;
use App\Application\Shared\Service\RequestAssertionInterface;
use App\Domain\Affiliate\Criteria\AffiliateSearchCriteria;
use App\Domain\Affiliate\Exception\AffiliateNotFoundException;
use App\Presentation\DataTransfer\Request\CreatePrescriptionRequest;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v2/prescriptions', name: 'prescription.')]
class CreatePrescriptionController extends AbstractController
{
    public function __construct(
        private readonly SerializerInterface       $serializer,
        private readonly RequestAssertionInterface $validator,
        private readonly AffiliateManagementProcess $affiliateManagementProcess,
        private readonly HomologateProductsByDciUseCase $homologateProductsByDciUseCase,
        private readonly CreateAuthorizationUseCase $createAuthorizationUseCase
    ) { }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ExceptionInterface|AffiliateNotFoundException
     */
    #[IsGranted('ROLE_USER')]
    #[Route('/create', name: 'create', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        /** @var CreatePrescriptionRequest $dto */
        $dto = $this->serializer->deserialize($request->getContent(), CreatePrescriptionRequest::class, 'json');

        $this->validator->validate($dto)->throw();

        $criteria = new AffiliateSearchCriteria(strtolower($dto->eps));

        $criteria
            ->addFilter('documentNumber', $dto->patientIdNumber)
            ->addFilter('documentType', $dto->patientIdType);

        $affiliate = $this->affiliateManagementProcess->run($criteria);

        $homologate = $this->homologateProductsByDciUseCase->execute(
            new HomologateProductsByDciCommand(
                products: array_map(
                    fn($product) => new ProductDciRequest(
                        $product['name'],
                        $product['presentation'],
                        $product['dosage'],
                        $product['administrationFrequency'],
                        $product['quantity']
                    ),
                    $dto->medicaments
                ),
                contractId: $affiliate->getContractId()
            )
        );

        $this->createAuthorizationUseCase->execute($affiliate, $homologate);

        return $this->json(['success' => true]);
    }
}
