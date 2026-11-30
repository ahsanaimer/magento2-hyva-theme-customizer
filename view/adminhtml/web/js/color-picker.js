define([], function () {
    'use strict';

    return function (config, element) {
        var textField = element.querySelector('[data-role="color-text"]');
        var colorPicker = element.querySelector('[data-role="color-picker"]');

        if (!textField || !colorPicker) {
            return;
        }

        textField.addEventListener('input', function () {
            if (/^#[0-9a-fA-F]{6}$/.test(textField.value)) {
                colorPicker.value = textField.value;
            }
        });

        colorPicker.addEventListener('input', function () {
            textField.value = colorPicker.value.toUpperCase();
            textField.dispatchEvent(new Event('input', { bubbles: true }));
        });
    };
});
