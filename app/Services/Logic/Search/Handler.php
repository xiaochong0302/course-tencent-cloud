<?php
/**
 * @copyright Copyright (c) 2021 深圳市酷瓜软件有限公司
 * @license https://opensource.org/licenses/GPL-2.0
 * @link https://www.koogua.com
 */

namespace App\Services\Logic\Search;

use App\Services\Logic\Service as LogicService;
use Phalcon\Paginator\RepositoryInterface as PagerRepoInterface;

abstract class Handler extends LogicService
{

    /**
     * 最大查询字节数
     *
     * @var int
     */
    protected int $maxQueryBytes = 100;

    abstract function search(): PagerRepoInterface;

    abstract function getHotQuery(int $limit, string $type): array;

    abstract function getRelatedQuery(string $query, int $limit): array;

    protected function handleKeywords(string $keywords): string
    {
        $maxBytes = $this->maxQueryBytes;

        if (strlen($keywords) > $maxBytes) {
            $keywords = mb_strcut($keywords, 0, $maxBytes, 'UTF-8');
        }

        return $keywords;
    }

}
