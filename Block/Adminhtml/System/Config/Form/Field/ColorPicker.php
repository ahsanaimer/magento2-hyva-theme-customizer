<?php

declare(strict_types=1);

namespace TCM\SmartHyvaTheme\Block\Adminhtml\System\Config\Form\Field;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class ColorPicker extends Field
{
    // Render a color picker input field in the System Configuration form.
    protected function _getElementHtml(AbstractElement $element): string
    {
        $element->setData('data-role', 'color-text');
        $textField = $element->getElementHtml();

        $value = $element->getValue();
        $color = is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)
            ? $value
            : '#000000';
        $disabled = $element->getDisabled() || $element->getReadonly()
            ? ' disabled="disabled"'
            : '';

        return sprintf(
            '<div '
            . 'data-mage-init=\'{"TCM_SmartHyvaTheme/js/color-picker":{}}\'>'
            . '%s<input type="color" id="%s" value="%s"%s '
            . 'data-role="color-picker" aria-label="Choose a color" /></div>',
            $textField,
            $this->escapeHtmlAttr($element->getHtmlId() . '-picker'),
            $this->escapeHtmlAttr($color),
            $disabled
        );
    }
}
