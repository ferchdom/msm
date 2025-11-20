<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Command;

use App\Infrastructure\Persistence\Doctrine\Entity\User;
use App\Infrastructure\Persistence\Doctrine\Repository\UserRepository;
use App\Infrastructure\Service\ApiTokenGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'token:create', description: 'Create a new API token for a user')]
class CreateApiTokenCommand extends Command
{
    public function __construct(
        private readonly UserRepository    $userRepository,
        private readonly ApiTokenGenerator $tokenGenerator,
        private readonly EntityManagerInterface $entityManager,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'User email')
            ->addOption('description', null, InputOption::VALUE_OPTIONAL, 'Token description')
            ->addOption('expires', null, InputOption::VALUE_OPTIONAL, 'Days until expiration (default: 90, use 0 for permanent)', 90);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user) {
            $user = new User();
            $user->setName("User created by command: $email");
            $user->setPassword("default_password");
            $user->setEmail($email);

            $this->entityManager->persist($user);
            $this->entityManager->flush();
        }

        $expiryDays = (int)$input->getOption('expires');

        if ($expiryDays === 0) {
            $result = $this->tokenGenerator->generatePermanentToken(
                $user,
                $input->getOption('description')
            );
            $io->warning('This token will NEVER expire!');
        } else {
            $result = $this->tokenGenerator->generateTokenWithExpiry(
                $user,
                $expiryDays,
                $input->getOption('description')
            );
            $io->note("Token will expire in {$expiryDays} days");
        }

        $io->success('API Token created successfully!');
        $io->section('Token Details');
        $io->text([
            'User: ' . $user->getEmail(),
            'Token: ' . $result['token'],
            'Prefix: ' . $result['entity']->getTokenPrefix(),
            'Created: ' . $result['entity']->getCreatedAt()->format('Y-m-d H:i:s'),
            'Expires: ' . ($result['entity']->getExpiresAt()?->format('Y-m-d H:i:s') ?? 'Never'),
        ]);

        $io->warning([
            'IMPORTANT: Save this token now!',
            'For security reasons, you will not be able to see it again.',
            'The token is stored hashed in the database.',
        ]);

        return Command::SUCCESS;
    }
}
