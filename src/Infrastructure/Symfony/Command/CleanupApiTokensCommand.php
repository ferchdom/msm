<?php

namespace App\Infrastructure\Symfony\Command;

use App\Infrastructure\Persistence\Doctrine\Repository\ApiTokenRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'token:cleanup', description: 'Delete expired and old revoked API tokens')]
class CleanupApiTokensCommand extends Command
{
    public function __construct(
        private readonly ApiTokenRepository $tokenRepository,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption(
            'revoked-days',
            null,
            InputOption::VALUE_OPTIONAL,
            'Delete revoked tokens older than X days',
            30
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $expiredCount = $this->tokenRepository->deleteExpiredTokens();
        $io->info("Deleted {$expiredCount} expired tokens");

        $revokedDays = (int)$input->getOption('revoked-days');
        $revokedCount = $this->tokenRepository->deleteOldRevokedTokens($revokedDays);
        $io->info("Deleted {$revokedCount} revoked tokens older than {$revokedDays} days");

        $io->success('Token cleanup completed!');

        return Command::SUCCESS;
    }
}
