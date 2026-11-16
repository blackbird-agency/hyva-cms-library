# Theme colours

Editor enhancements of the Hyvä CMS liveview editor, so that a content editor colours content with the colours of
the theme, without typing a CSS value:

- **Swatches under every colour field** (background colour, text colour… of any component): a click fills the
  field. Typing a value stays possible.
- **Rich text colour**: a "Text color" button in the rich text toolbar colours part of a selection, with the same
  swatches, a native colour picker and a "Remove color" action.
- **The editor shows the theme colours**: the chip and the native picker of a colour field, and the coloured words of
  a rich text editor, look as they do in the preview.

The swatches are the project's palette: the module ships none. Without a palette, the editor still shows the theme
colours, and the "Text color" popover offers its native picker only.

## Contents

- [Stored values](#stored-values)
- [Configuring the palette](#configuring-the-palette)
- [Where the colours shown come from](#where-the-colours-shown-come-from)
- [Rendering the coloured text](#rendering-the-coloured-text)
- [Requirements and limits](#requirements-and-limits)
- [Entry points](#entry-points)

## Stored values

A swatch stores a CSS variable of the theme, such as `var(--color-primary)`, never a hex code:

- each theme gives it its own shade, so one content shared by several websites takes the colour of each theme;
- a later change of the palette reaches the content already saved.

A swatch with an empty value gives the field back to the default of the component. The "Text color" popover leaves
it out, its "Remove color" action plays that part.

## Configuring the palette

The palette is the `swatches` argument of `Blackbird\HyvaCmsLibrary\ViewModel\ColorSwatches`, empty by default.
A project declares its own in the `etc/adminhtml/di.xml` of one of its modules, with the CSS variables of its themes:

```xml
<type name="Blackbird\HyvaCmsLibrary\ViewModel\ColorSwatches">
    <arguments>
        <argument name="swatches" xsi:type="array">
            <item name="default" xsi:type="array">
                <item name="label" xsi:type="string" translate="true">Default</item>
                <item name="value" xsi:type="string"></item>
                <item name="sort_order" xsi:type="number">0</item>
            </item>
            <item name="primary" xsi:type="array">
                <item name="label" xsi:type="string" translate="true">Brand colour</item>
                <item name="value" xsi:type="string">var(--color-primary)</item>
                <item name="sort_order" xsi:type="number">10</item>
            </item>
            <item name="text" xsi:type="array">
                <item name="label" xsi:type="string" translate="true">Text</item>
                <item name="value" xsi:type="string">var(--color-fg)</item>
                <item name="sort_order" xsi:type="number">20</item>
            </item>
        </argument>
    </arguments>
</type>
```

| Key | Required | |
|---|---|---|
| `label` | yes | name shown on hover and read by screen readers, translated through the project `i18n/` |
| `value` | yes | a CSS colour, a theme variable (`var(--color-primary)`) or an empty string for the default |
| `sort_order` | no | display order, `0` when missing |
| `disabled` | no | `true` hides the swatch, for instance one declared by another module |

Items merge by name across modules: a module loaded later changes a value or a label, or disables a swatch, by
redeclaring the item with only the keys it changes.

Offer only variables that every theme of the project defines: a variable missing from a theme shows as stripes in
the editor and renders no colour on that website.

## Where the colours shown come from

The admin does not load the theme CSS, and it has a palette of its own (its `--color-primary` is a green). The
swatches, the field chips, the native pickers and the rich text editors show the colours of the theme of the store
view being previewed (`___store` of the preview URL):

1. from the theme source CSS that the Tailwind JIT prints in the admin page (`window.tailwindCSS.configForTheme()`):
   with the Tailwind v4 compiler, the `web/tailwind/tailwind.browser-jit.css` of the theme. Its `--color-*`
   declarations are read, chained variables resolved;
2. failing that, from the preview document, when it is readable: a website served on another domain than the admin
   is not;
3. failing both, the swatch shows stripes. It still applies its value.

The colours follow a store view change.

## Rendering the coloured text

The "Text color" button writes `<span style="color: ...">`. Hyvä CMS keeps a fixed list of tags in rich text, without
`span`, in two places: on render, and when the editor fills a rich text field with its saved value. Without `span` in
the second list, the colour shows on the storefront but is lost the next time the text is edited.

`Model\RichTextEscaper` adds `span` whenever a list of allowed tags is given. It is the escaper of
`Hyva\CmsLiveviewEditor\Block\Element` (`etc/di.xml`) and the `$escaper` of the admin templates
(`Plugin\TemplateEngine\UseRichTextEscaper`, `etc/adminhtml/di.xml`): in the admin, every template that passes a
list of allowed tags also keeps `<span>`. Other tags are still stripped, and `span` carries no attribute that the
other allowed tags did not already carry (`style`, `class`, `id`, `title`).

## Requirements and limits

- **Tailwind v4 compiler with a per-theme `tailwind.browser-jit.css`** holding the `@theme` tokens, for the colours
  to show in the editor whatever the domain of the preview. Without it, only a preview on the admin domain gives the
  colours.
- **The variable must exist on the storefront.** Tailwind v4 only prints the theme variables a stylesheet uses: a
  variable offered as a swatch but used nowhere in the theme is missing from its `:root`, and the content renders
  without that colour. Use it in the theme, or declare it with `@theme static`.
- **Native colour picker**: it opens on the current colour when that colour resolves to a hex code.
- **Only the swatches are added** to the native colour field, through the DOM: the field itself, its validation and
  its saving are untouched.

## Entry points

- Palette and theme of each store view: `ViewModel/ColorSwatches.php`
- Swatches, chips, pickers and rich text editors: `view/adminhtml/templates/color-swatches.phtml`
- "Text color" button and popover: `view/adminhtml/web/js/text-color.js`
- Coloured text kept on render and in the editor: `Model/RichTextEscaper.php`,
  `Plugin/TemplateEngine/UseRichTextEscaper.php`, `etc/di.xml`, `etc/adminhtml/di.xml`
