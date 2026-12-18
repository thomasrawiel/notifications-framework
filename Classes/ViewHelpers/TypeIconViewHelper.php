<?php
declare(strict_types=1);

namespace TRAW\NotificationsFramework\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use TRAW\NotificationsFramework\Domain\Model\Configuration;

class TypeIconViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('type', 'string', '', true);
    }

    public function render(): string
    {
        $items = $GLOBALS['TCA'][Configuration::TABLE_NAME]['columns']['type']['config']['items'];

        $type = $this->arguments['type'];

        $result = array_values(array_filter(
            $items,
            static fn(array $item): bool => ($item['value'] ?? null) === $type
        ))[0] ?? null;

        if($result !== null) {
            return $result['icon'];
        }else {
            return 'default-not-found';
        }
    }
}
