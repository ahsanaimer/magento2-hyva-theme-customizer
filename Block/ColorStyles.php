<?php

declare(strict_types=1);

namespace TCM\SmartHyvaTheme\Block;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\ScopeInterface;

class ColorStyles extends Template
{
    private const XML_PATH_ENABLED = 'tcm_smarthyvatheme/general/enabled';
    private const XML_PATH_HEADER_BACKGROUND = 'tcm_smarthyvatheme/colors/header';
    private const XML_PATH_HEADER_TEXT = 'tcm_smarthyvatheme/header/text_color';
    private const XML_PATH_HEADER_ICON = 'tcm_smarthyvatheme/header/icon_color';
    private const XML_PATH_FOOTER_BACKGROUND = 'tcm_smarthyvatheme/colors/footer';
    private const XML_PATH_FOOTER_TEXT = 'tcm_smarthyvatheme/footer/text_color';
    private const XML_PATH_FOOTER_LINK = 'tcm_smarthyvatheme/footer/link_color';
    private const XML_PATH_PRIMARY_BUTTON = 'tcm_smarthyvatheme/colors/button';
    private const XML_PATH_PRIMARY_BUTTON_TEXT = 'tcm_smarthyvatheme/buttons/primary_button_text_color';
    private const XML_PATH_SECONDARY_BUTTON = 'tcm_smarthyvatheme/buttons/secondary_button_color';
    private const XML_PATH_SECONDARY_BUTTON_TEXT = 'tcm_smarthyvatheme/buttons/secondary_button_text_color';
    private const XML_PATH_BUTTON_CORNER_STYLE = 'tcm_smarthyvatheme/buttons/corner_style';
    private const XML_PATH_PAGE_BACKGROUND = 'tcm_smarthyvatheme/page/background_color';
    private const XML_PATH_CONTENT_LINK = 'tcm_smarthyvatheme/page/content_link_color';

    public function __construct(
        Context $context,
        private readonly ScopeConfigInterface $scopeConfig,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    // Get the CSS styles based on the configuration values and return them as a string.
    public function getStyles(): string
    {
        if (!$this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE)) {
            return '';
        }

        $headerBackground = $this->getColor(self::XML_PATH_HEADER_BACKGROUND);
        $headerText = $this->getColor(self::XML_PATH_HEADER_TEXT);
        $headerIcon = $this->getColor(self::XML_PATH_HEADER_ICON);
        $footerBackground = $this->getColor(self::XML_PATH_FOOTER_BACKGROUND);
        $footerText = $this->getColor(self::XML_PATH_FOOTER_TEXT);
        $footerLink = $this->getColor(self::XML_PATH_FOOTER_LINK);
        $primaryButton = $this->getColor(self::XML_PATH_PRIMARY_BUTTON);
        $primaryButtonText = $this->getColor(self::XML_PATH_PRIMARY_BUTTON_TEXT);
        $secondaryButton = $this->getColor(self::XML_PATH_SECONDARY_BUTTON);
        $secondaryButtonText = $this->getColor(self::XML_PATH_SECONDARY_BUTTON_TEXT);
        $pageBackground = $this->getColor(self::XML_PATH_PAGE_BACKGROUND);
        $contentLink = $this->getColor(self::XML_PATH_CONTENT_LINK);
        $buttonCornerRadius = $this->getButtonCornerRadius();

        $variableDeclarations='';
        $styleFlag=false;

        if($headerBackground) {
            $variableDeclarations .= "--tcm-hyva-header-background: {$headerBackground};\n";
            $styleFlag=true;
        }
        if($headerText) {
            $variableDeclarations .= "--tcm-hyva-header-text: {$headerText};\n";
            $styleFlag=true;
        }
        if($headerIcon) {
            $variableDeclarations .= "--tcm-hyva-header-icon: {$headerIcon};\n";
            $styleFlag=true;
        }
        if($footerBackground) {
            $variableDeclarations .= "--tcm-hyva-footer-background: {$footerBackground};\n";
            $styleFlag=true;    
        }
        if($footerText) {
            $variableDeclarations .= "--tcm-hyva-footer-text: {$footerText};\n";
            $styleFlag=true;
        }
        if($footerLink) {
            $variableDeclarations .= "--tcm-hyva-footer-link: {$footerLink};\n";
            $styleFlag=true;
        }
        if($primaryButton) {
            $variableDeclarations .= "--tcm-hyva-primary-button: {$primaryButton};\n";
            $styleFlag=true;
        }
        if($primaryButtonText) {
            $variableDeclarations .= "--tcm-hyva-primary-button-text: {$primaryButtonText};\n";
            $styleFlag=true;
        }
        if($secondaryButton) {
            $variableDeclarations .= "--tcm-hyva-secondary-button: {$secondaryButton};\n";
            $styleFlag=true;
        }
        if($secondaryButtonText) {
            $variableDeclarations .= "--tcm-hyva-secondary-button-text: {$secondaryButtonText};\n";
            $styleFlag=true;
        }
        if($pageBackground) {
            $variableDeclarations .= "--tcm-hyva-page-background: {$pageBackground};\n";
            $styleFlag=true;
        }
        if($contentLink) {
            $variableDeclarations .= "--tcm-hyva-content-link: {$contentLink};\n";
            $styleFlag=true;
        }
        if($buttonCornerRadius) {
            $variableDeclarations .= "--tcm-hyva-button-radius: {$buttonCornerRadius};\n";
            $styleFlag=true;
        }

        if(!$styleFlag){
            return '';
        }

        $cssVariables = sprintf(
            ':root { %s }',
            $variableDeclarations
        );

        $cssRules = '
            body, #maincontent, main#maincontent {
                background-color: var(--tcm-hyva-page-background) !important;
            }
            header.page-header #header, #header {
                background-color: var(--tcm-hyva-header-background) !important;
                color: var(--tcm-hyva-header-text) !important;
            }
            header.page-header #header *:not(svg):not(path):not(button):not(a),
            header.page-header #header a:not(.btn):not(.btn-primary):not(.btn-secondary):not(.action),
            #header *:not(svg):not(path):not(button):not(a),
            #header a:not(.btn):not(.btn-primary):not(.btn-secondary):not(.action) {
                color: var(--tcm-hyva-header-text) !important;
            }
            header.page-header #header .navigation svg {
                color: var(--tcm-hyva-header-icon) !important;
            }                
            header.page-header #header svg {
                color: var(--tcm-hyva-header-text) !important;
            }
            footer.page-footer .footer, footer.page-footer .footer div:first-child, .page-footer .footer .border-gray-300 {
                background-color: var(--tcm-hyva-footer-background) !important;
            }
            footer.page-footer, footer.page-footer *:not(svg):not(path):not(a) {
                color: var(--tcm-hyva-footer-text) !important;
            }
            footer.page-footer a {
                color: var(--tcm-hyva-footer-link) !important;
            }
            #maincontent a:not(.btn):not(.btn-primary):not(.btn-secondary):not(.action) {
                color: var(--tcm-hyva-content-link) !important;
            }
            button.btn-primary, button.action.primary, a.btn-primary, .btn-primary, .action.primary {
                background-color: var(--tcm-hyva-primary-button) !important;
                color: var(--tcm-hyva-primary-button-text) !important;
                border-color: var(--tcm-hyva-primary-button) !important;
                border-radius: var(--tcm-hyva-button-radius) !important;
            }
            button.btn-secondary, button.action.secondary, a.btn-secondary, .btn-secondary, .action.secondary {
                background-color: var(--tcm-hyva-secondary-button) !important;
                color: var(--tcm-hyva-secondary-button-text) !important;
                border-color: var(--tcm-hyva-secondary-button) !important;
                border-radius: var(--tcm-hyva-button-radius) !important;
            }
        ';

        return $cssVariables . $cssRules;

    }

    private function getButtonCornerRadius(): string
    {
        return match ($this->scopeConfig->getValue(
            self::XML_PATH_BUTTON_CORNER_STYLE,
            ScopeInterface::SCOPE_STORE
        )) {
            'sharp' => '0',
            'pill' => '9999px',
            default => '0.375rem',
        };
    }


    private function getColor(string $path): ?string{
        $color = $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE);
        // Config can be changed outside the admin form, so validate it again before CSS output.
        return is_string($color) && preg_match('/^#[0-9a-fA-F]{6}$/', $color)
            ? $color
            : null;
    }
    
}
