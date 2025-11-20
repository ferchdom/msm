<?php

namespace App\Infrastructure\Symfony\Command;

use App\Infrastructure\Persistence\Doctrine\Repository\ApiTokenRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'token:revoke', description: 'Revoke an API token by its prefix')]
class RevokeApiTokenCommand extends Command
{
    public function __construct(
        private readonly ApiTokenRepository     $tokenRepository,
        private readonly EntityManagerInterface $entityManager,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('prefix', InputArgument::REQUIRED, 'Token prefix (first 8 characters)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $prefix = $input->getArgument('prefix');

        $token = $this->tokenRepository->findOneBy(['tokenPrefix' => $prefix]);

        if (!$token) {
            $io->error("Token not found with prefix: {$prefix}");
            return Command::FAILURE;
        }

        if ($token->isRevoked()) {
            $io->warning('Token is already revoked');
            return Command::SUCCESS;
        }

        $token->revoke();
        $this->entityManager->flush();

        $io->success('Token revoked successfully!');

        return Command::SUCCESS;
    }
}
