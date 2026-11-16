<?php

declare(strict_types=1);

namespace Blackbird\HyvaCmsLibrary\Model;

use Magento\Framework\Escaper;

// Hyvä CMS rich text drops <span>, which carries the colour written by the "Text color" button
class RichTextEscaper extends Escaper
{
    private const ADDITIONAL_ALLOWED_TAGS = ['span'];

    /**
     * @param string|string[] $data
     * @param string[]|null $allowedTags
     * @return string|string[]
     */
    public function escapeHtml($data, $allowedTags = null)
    {
        if (is_array($allowedTags) && $allowedTags !== []) {
            $allowedTags = array_values(array_unique([...$allowedTags, ...self::ADDITIONAL_ALLOWED_TAGS]));
        }

        return parent::escapeHtml($data, $allowedTags);
    }
}
