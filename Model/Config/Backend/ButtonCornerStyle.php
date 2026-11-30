<?php
declare(strict_types=1);
namespace TCM\SmartHyvaTheme\Model\Config\Backend;
use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\LocalizedException;

class ButtonCornerStyle extends Value
{
    private const ALLOWED_STYLES = ['sharp', 'rounded', 'pill'];

    // Validate the button corner style before saving to ensure it is one of the allowed values.
    public function beforeSave(): static
    {
        if (!in_array($this->getValue(), self::ALLOWED_STYLES, true)) {
            throw new LocalizedException(__('Please select a valid button corner style.'));
        }

        return parent::beforeSave();
    }
}
