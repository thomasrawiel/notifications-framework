<?php
declare(strict_types=1);

$settingsUtility = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TRAW\NotificationsFramework\Utility\SettingsUtility::class);

$LLL = 'LLL:EXT:notifications_framework/Resources/Private/Language/locallang_tca.xlf:';
if ($settingsUtility->isAutoTranslate()) {
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns(
        \TRAW\NotificationsFramework\Domain\Model\Configuration::TABLE_NAME,
        [
            'autotranslate' => [
                'l10n_mode' => 'exclude',
                'exclude' => true,
                'label' => $LLL . 'configuration.autotranslate',
                'description' => $LLL . 'configuration.autotranslate.description.' . $settingsUtility->getAutoTranslateMode(),
                'config' => [
                    'type' => 'check',
                    'renderType' => 'checkboxToggle',
                    'items' => [
                        [
                            'label' => '',
                        ],
                    ],
                    'default' => 1,
                ],
            ],
        ]);
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addFieldsToPalette(
        \TRAW\NotificationsFramework\Domain\Model\Configuration::TABLE_NAME,
        'language',
        '--linebreak--,autotranslate'
    );
}

$typeClass = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TRAW\NotificationsFramework\Domain\Model\Type::class);
$typesWithRecordFieldList = $typeClass->getTypesWithRecordFieldList();
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns(
    \TRAW\NotificationsFramework\Domain\Model\Configuration::TABLE_NAME,
    [
        'record' => [
            'exclude' => true,
            'label' => $LLL . 'configuration.record',
            'description' => $LLL . 'configuration.record.description',
            'config' => [
                'type' => 'group',
                'allowed' => $settingsUtility->getAllowedTablesList(),
                'minitems' => 1,
                'maxitems' => 1,
                'size' => 1,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
            'displayCond' => 'FIELD:type:IN:' . $typesWithRecordFieldList,
        ],
    ]);
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addFieldsToPalette(
    \TRAW\NotificationsFramework\Domain\Model\Configuration::TABLE_NAME,
    'record',
    'record'
);
