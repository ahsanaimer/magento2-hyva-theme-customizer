<?php
declare(strict_types=1);
namespace TCM\SmartHyvaTheme\Block\Adminhtml\System\Config\Fieldset;
use Magento\Config\Block\System\Config\Form\Fieldset;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Info extends Fieldset
{
    
    //show agency info in System Configuration.
    public function render(AbstractElement $element): string
    {
        $html = $this->_getHeaderHtml($element);

        $html .= '<div>
        <p style="margin: 0 0 8px;"><strong>Hyva Smart Theme (v1.0.0)</strong> by
        <a href="https://thecodemechanics.com" target="_blank" rel="noopener noreferrer">The Code Mechanics</a></p>
        <p style="margin: 0 0 8px;">Lightweight brand styling for Magento 2 Hyva storefronts without build steps or theme bloat.</p>
        <p style="margin: 0;">Need custom Hyva theme development, Hyva Checkout customization, or third-party module compatibility? 
        <a href="https://thecodemechanics.com" target="_blank" rel="noopener noreferrer">Get in touch with our team &rarr;</a></p>
        </div>';

        $html .= $this->_getFooterHtml($element);

        return $html;
    }
}