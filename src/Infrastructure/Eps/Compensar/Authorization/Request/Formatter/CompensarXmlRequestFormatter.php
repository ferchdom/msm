<?php

namespace App\Infrastructure\Eps\Compensar\Authorization\Request\Formatter;

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

final readonly class CompensarXmlRequestFormatter
{
    public function __construct(
        private Environment $twig
    ) { }

    /**
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws LoaderError
     */
    public function format(array $data): string
    {
        return $this->twig->render('requests/compensar/authorization.xml.twig', $data);
    }
}
