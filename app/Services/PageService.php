<?php

namespace App\Services;

use App\Repositories\Interfaces\PageRepositoryInterface;
use Illuminate\Support\Str;

class PageService
{
    protected $pageRepository;

    public function __construct(PageRepositoryInterface $pageRepository)
    {
        $this->pageRepository = $pageRepository;
    }

    public function getAllPages()
    {
        return $this->pageRepository->all();
    }

    public function getPageBySlug(string $slug)
    {
        return $this->pageRepository->findBySlug($slug);
    }

    public function storePage(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        return $this->pageRepository->create($data);
    }

    public function updatePage(int $id, array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        return $this->pageRepository->update($id, $data);
    }

    public function deletePage(int $id)
    {
        return $this->pageRepository->delete($id);
    }
}
