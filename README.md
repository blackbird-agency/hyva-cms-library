# Blackbird_HyvaCmsLibrary

[![Latest Stable Version](https://img.shields.io/packagist/v/blackbird/hyva-cms-library.svg?style=flat-square)](https://packagist.org/packages/blackbird/hyva-cms-library)
[![License: MIT](https://img.shields.io/github/license/blackbird-agency/hyva-cms-library.svg)](./LICENSE)

A reusable Hyvä CMS component library for Magento 2, providing extra custom field types and CMS elements on top of [Hyvä Commerce CMS](https://docs.hyva.io/).

No manipulations required, instant use after installation.

[Components](#components) •
[Installation](#installation) •
[Upgrading](#upgrading) •
[Usage](#usage)

## Components

### Custom field types

- **File uploader** : upload and manage files (e.g. videos) directly from a CMS element configuration.
- **Icon picker** : pick an SVG icon from a modal browsing the project theme's own icons
  (`<theme>/web/svg/`) and a configurable selection of icon sets (Lucide, Heroicons Outline,
  Heroicons Solid), with a name search across all of them. Icons overridden or made
  inconsistent by the theme(s) in context are flagged directly in the picker.

### Editor enhancements

- **Theme colours** : swatches of the project palette under every colour field of the editor, shown in the theme of
  the store view being previewed.
- **Rich text colour** : a "Text color" button in the rich text toolbar colours part of a selection, with the same
  swatches; the coloured text is kept on render.

### CMS elements

- **Incrementer** : an animated counter, with configurable value, unit, label and animation speed.
- **Mosaic** : an image mosaic block with an optional desktop image, link, CTA, icon and clickable overlay.
- **Newsletter** : a newsletter subscription form with configurable title and subtitle, protected by reCAPTCHA when it is
  enabled for `Newsletter Subscription` under `Stores > Configuration > Security > Google reCAPTCHA Storefront`.
- **Video** : a video banner with an optional desktop video, autoplay, loop, lazyload and automatic poster extraction (via FFMpeg).

## Installation

> ### Requirements
>
> - PHP 8.2 or above
> - Magento 2.4 or above
> - [Hyvä Commerce CMS module](https://docs.hyva.io/) 1.2.1 or above
> - FFMpeg and FFProbe installed locally, see [ffmpeg.org/download](https://ffmpeg.org/download.html) (used for video poster auto extraction)

#### **Download the Package:**


```
composer require blackbird/hyva-cms-library
```

### Install the Module

Go to your Magento root directory, then run the following Magento commands:

**If you are in production mode, do not forget to recompile and redeploy the static resources, or to use the `--keep-generated` option.**

```shell
bin/magento module:enable Blackbird_HyvaCmsLibrary
bin/magento setup:upgrade
bin/magento cache:flush
```

## Upgrading

### To 1.5.1

Uploaded videos and their posters are now served from the media URL of the site that displays them, whatever the domain
they were uploaded from. Content already saved needs no change. When you copy content to another environment, copy
`pub/media/hyva_cms/` as well: videos are no longer loaded from the original environment.

### To 1.5.0

Saved content keeps rendering without any migration. Rebuild the CSS of your themes (`npm run build`).

**If your theme overrides `elements/video/default.phtml`, update it.** `Video` is now the required field, used on every
screen, and `Desktop Video` is optional. A template copied from an earlier version renders no video when only `Video` is
filled. Replace the desktop video line with:

```php
$desktopVideo = $videoSourceViewModel->extractVideoData($block->getVideoDesktop() ?: $block->getVideo());
```

**If your theme overrides `elements/mosaic/default.phtml`**, the new `Desktop Image` field (`desktop_image`) is ignored
until the template reads it: `Image` is shown on every screen. `mobile_image` is deprecated: it is still rendered, and
only offered in the editor on the mosaics that already use it.

Without overrides, expect visual changes: the templates now follow the native Hyvä CMS components, most visibly on the
Video and Newsletter elements. Videos are also lazy loaded unless `Lazyload` is disabled, and a video without a link no
longer shows a default button.

## Usage

Once the module is installed, the CMS elements described in [Components](#components) become available directly in the Hyvä CMS builder, each under its own category, with no further configuration required.

The file uploader and icon picker are custom field types made available for use by any CMS element configuration, in this module or in your own.

### Icon picker

A custom field type that lets a content editor pick an SVG icon from a modal, and resolves the
chosen value when a CMS component renders it.

The modal offers a `Recommended icons` section when the component defines any, then
`Theme icons`, then one section per icon set enabled in the configuration:

| Section | Value | Read from |
|---|---|---|
| `Theme icons` | `theme/my-icon` | `<theme>/web/svg/`, theme inheritance included |
| `Lucide` | `lucide/settings` | `Hyva_Theme`, `view/base/web/svg/lucide` |
| `Heroicons Outline` | `heroicons/outline/star` | `Hyva_Theme`, `view/frontend/web/svg/heroicons/outline` |
| `Heroicons Solid` | `heroicons/solid/star` | `Hyva_Theme`, `view/frontend/web/svg/heroicons/solid` |

Which sets are offered is set under `Stores > Configuration > Hyvä Commerce > Hyvä CMS > Icon
Picker`, `Lucide` only by default. The setting filters the picker, never the rendering.

The icons bundled with this module are deliberately not offered, but a stored `library/star`, or
a bare legacy value such as `star`, keeps resolving and rendering.

After adding, removing or overriding an SVG:

```shell
bin/magento cache:clean hyva_cms
```

**[docs/icon_picker.md](docs/icon_picker.md)** covers the rest: using the field in a component,
theme icons and overrides, declaring your own icon sets, the multi-theme badges, graceful
degradation, and cache behaviour.

### Theme colours

The module ships no palette: each project declares its swatches, CSS variables of its themes such as
`var(--color-primary)`, in the `etc/adminhtml/di.xml` of one of its modules. The editor shows the colours of the
previewed theme, read from its `web/tailwind/tailwind.browser-jit.css` (Tailwind v4 compiler of Hyvä CMS).

**[docs/theme_colors.md](docs/theme_colors.md)** covers the palette configuration, where the colours shown come
from, the rendering of coloured text, and the requirements.

## Support

For further information, contact us:
- by email: hello@bird.eu
- or by form: [https://black.bird.eu/en/contacts/](https://black.bird.eu/contacts/)

---

## Authors

- **Blackbird Team** - *Maintainer* - [They're awesome!](https://github.com/blackbird-agency)

---

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

***That's all folks!***
