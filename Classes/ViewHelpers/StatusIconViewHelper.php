<?php
declare(strict_types=1);

namespace TRAW\NotificationsFramework\ViewHelpers;

use TRAW\NotificationsFramework\Utility\RecordIconOverlayUtility;
use TYPO3\CMS\Core\Imaging\IconFactory;
use TYPO3\CMS\Core\Imaging\IconSize;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class StatusIconViewHelper extends AbstractViewHelper
{
    public function __construct(private readonly IconFactory $iconFactory)
    {

    }

    public function initializeArguments(): void
    {
        $this->registerArgument('configuration', 'array', 'The configuration', true);
    }

    public function render(): string
    {
        $configuration = $this->arguments['configuration'];

        $icon = RecordIconOverlayUtility::getRecordIconOverlay($configuration);

        return $this->iconFactory->getIcon($icon, IconSize::SMALL)->render();
    }
}
