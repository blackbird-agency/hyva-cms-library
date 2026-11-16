<?php

declare(strict_types=1);

namespace Blackbird\HyvaCmsLibrary\Plugin\TemplateEngine;

use Blackbird\HyvaCmsLibrary\Model\RichTextEscaper;
use Magento\Framework\View\Element\BlockInterface;
use Magento\Framework\View\TemplateEngine\Php;

class UseRichTextEscaper
{
    public function __construct(
        private readonly RichTextEscaper $escaper
    ) {
    }

    /**
     * The rich text field of the Hyvä CMS editor writes its saved value with $escaper: without span, a colour is lost
     * the next time the text is edited. A template variable, not blockVariables, which an area di.xml replaces whole.
     *
     * @param Php $subject
     * @param BlockInterface $block
     * @param string $fileName
     * @param array<string, mixed> $dictionary
     * @return array{0: BlockInterface, 1: string, 2: array<string, mixed>}
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeRender(Php $subject, BlockInterface $block, $fileName, array $dictionary = []): array
    {
        $dictionary['escaper'] = $this->escaper;

        return [$block, $fileName, $dictionary];
    }
}
