<?php

namespace App\Repositories\Eloquent;

use App\Models\Page;
use App\Repositories\Interfaces\PageRepositoryInterface;

class PageRepository implements PageRepositoryInterface
{
    public function all()
    {
        return Page::all();
    }

    public function find(int $id)
    {
        return Page::findOrFail($id);
    }

    public function findBySlug(string $slug)
    {
        return Page::where('slug', $slug)->first();
    }

    public function create(array $data)
    {
        return Page::create($data);
    }

    public function update(int $id, array $data)
    {
        $page = $this->find($id);
        $page->update($data);
        return $page;
    }

    public function delete(int $id)
    {
        $page = $this->find($id);
        return $page->delete();
    }
}
