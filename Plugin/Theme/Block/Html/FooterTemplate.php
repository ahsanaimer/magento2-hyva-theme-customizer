<?php

declare(strict_types=1);

namespace TCM\SmartHyvaTheme\Plugin\Theme\Block\Html;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

class FooterTemplate
{
    private const XML_PATH_REPLACE_COPYRIGHT = 'tcm_smarthyvatheme/footer/replace_copyright';
    private const COPYRIGHT_BLOCK_NAME = 'footer-copyright';
    private const FOOTER_BLOCK_NAME = 'footer-content';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    // Intercept the getTemplate method of the Template block to conditionally replace the footer/copyright templates 
    // based on configuration settings.
    public function afterGetTemplate(Template $subject, ?string $template): ?string
    {
        $blockName = $subject->getNameInLayout();
        if (
            !in_array($blockName, [self::COPYRIGHT_BLOCK_NAME, self::FOOTER_BLOCK_NAME], true)
            || !$this->scopeConfig->isSetFlag(
                self::XML_PATH_REPLACE_COPYRIGHT,
                ScopeInterface::SCOPE_STORE
            )
        ) {
            return $template;
        }

        return $blockName === self::FOOTER_BLOCK_NAME
            ? 'TCM_SmartHyvaTheme::html/footer.phtml'
            : 'TCM_SmartHyvaTheme::html/footer/copyright.phtml';
    }
}
