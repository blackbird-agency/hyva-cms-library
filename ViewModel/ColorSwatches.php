<?php

declare(strict_types=1);

namespace Blackbird\HyvaCmsLibrary\ViewModel;

use Hyva\CmsTailwindJit\ViewModel\TailwindThemes;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

class ColorSwatches implements ArgumentInterface
{
    /**
     * @param StoreManagerInterface $storeManager
     * @param TailwindThemes $tailwindThemes
     * @param array<string, array{label?: string, value?: string, sort_order?: int, disabled?: bool}|null> $swatches
     */
    public function __construct(
        private readonly StoreManagerInterface $storeManager,
        private readonly TailwindThemes $tailwindThemes,
        private readonly array $swatches = []
    ) {
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public function getSwatches(): array
    {
        $swatches = array_filter(
            $this->swatches,
            static fn ($swatch): bool => is_array($swatch)
                && isset($swatch['label'], $swatch['value'])
                && empty($swatch['disabled'])
        );
        uasort(
            $swatches,
            static fn (array $first, array $second): int => ($first['sort_order'] ?? 0) <=> ($second['sort_order'] ?? 0)
        );

        return array_values(array_map(
            static fn (array $swatch): array => [
                'label' => (string) __($swatch['label']),
                'value' => trim((string) $swatch['value']),
            ],
            $swatches
        ));
    }

    /**
     * @return array<string, string> theme code by store code, e.g. ['default' => 'frontend/Vendor/theme']
     */
    public function getStoreThemes(): array
    {
        $themes = [];
        foreach ($this->tailwindThemes->getStoreIdToTailwindThemeMap() as $storeId => $theme) {
            $themes[$this->storeManager->getStore($storeId)->getCode()] = $theme;
        }

        return $themes;
    }
}
