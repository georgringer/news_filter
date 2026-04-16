<?php

namespace GeorgRinger\NewsFilter\Domain\Repository;

class CategoryRepository extends \GeorgRinger\News\Domain\Repository\CategoryRepository
{
    /**
     * Delegates to {@see \GeorgRinger\News\Domain\Repository\CategoryRepository::findByIdList()}.
     *
     * Retained for callers that use this name; behaviour matches the parent (including language
     * overlay of category UIDs when overlays apply).
     *
     * @param array<int, int> $idList Category UIDs
     * @param array<string, string> $ordering Property name => `ASC` or `DESC`
     * @param string|null $startingPoint Optional comma-separated storage page ids (same as parent)
     * @return \TYPO3\CMS\Extbase\Persistence\QueryResultInterface<\GeorgRinger\News\Domain\Model\Category>
     */
    public function findByIdListWithLanguageSupport(array $idList, array $ordering = [], $startingPoint = null)
    {
        return $this->findByIdList($idList, $ordering, $startingPoint);
    }
}
