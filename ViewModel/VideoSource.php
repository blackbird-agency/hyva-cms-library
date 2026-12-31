<?php

declare(strict_types=1);

namespace Blackbird\HyvaCmsLibrary\ViewModel;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

class VideoSource implements ArgumentInterface
{
    const DESKTOP_BREAKPOINT = 1024;

    protected const UPLOADED_FILE_PATTERN = '~(?:^|/)(hyva_cms/(?:files|posters)/.+)$~';

    public function __construct(
        protected readonly StoreManagerInterface $storeManager,
    ) {}

    /**
     * @return array{url: string, type: string, poster: string}
     */
    public function extractVideoData(mixed $video): array
    {
        if (!\is_array($video)) {
            return ['url' => '', 'type' => '', 'poster' => ''];
        }

        $extension = (string)($video['extension'] ?? '');

        return [
            'url'    => $this->resolveMediaUrl((string)($video['url'] ?? '')),
            'type'   => $extension ? "video/{$extension}" : '',
            'poster' => $this->resolveMediaUrl((string)($video['poster_url'] ?? '')),
        ];
    }

    /**
     * The file uploader stores the full URL of the environment and site the file was uploaded from.
     */
    public function resolveMediaUrl(string $url): string
    {
        if (!\preg_match(self::UPLOADED_FILE_PATTERN, $url, $matches)) {
            return $url;
        }

        try {
            $mediaUrl = $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
        } catch (NoSuchEntityException) {
            return $url;
        }

        return \rtrim($mediaUrl, '/') . '/' . $matches[1];
    }
}
