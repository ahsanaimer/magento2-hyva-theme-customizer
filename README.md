# TCM Smart Hyva Theme

This Magento 2 module lets admins change key colors, button corners, and footer text on a Hyvä storefront.


![Hyvä Smart Theme Admin Settings](docs/hyva-smart-theme-admin-settings.jpg)

## Requirements

- Magento Open Source or Adobe Commerce 2.4.x
- Hyvä Theme

## Before You Install

- Test on a staging environment first.
- Back up your code, database, and theme files before installing.

## Installation

Place the module in:

```text
app/code/TCM/SmartHyvaTheme
```

From the Magento project directory, run:

```bash
bin/magento module:enable TCM_SmartHyvaTheme
bin/magento setup:upgrade
bin/magento cache:flush
```

In production mode, also deploy static files:

```bash
bin/magento setup:static-content:deploy -f
```

## Change the theme settings

In the Admin, open:

```text
Stores > Configuration > The Code Mechanics > Hyva Smart Theme
```

The settings are grouped to keep them easy to find:

- **General:** Turn the module on or off.
- **Header:** Set the background, text, and icon colors.
- **Footer:** Set the background, text, and link colors.
- **Buttons & Accents:** Set primary and secondary button colors and text colors, plus the button corner style.
- **Page & Typography:** Set the page background and content link colors.

Use the color picker or enter a six-digit hex value, such as `#FFFFFF` for white. Button corners can be sharp, rounded, or pill-shaped.

The settings can be changed for the whole site, a website, or a store view. After saving, clear the Magento cache if the changes do not appear.
