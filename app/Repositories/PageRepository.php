<?php

namespace App\Repositories;

use App\Models\Page;

class PageRepository
{
    public function all()
    {
        return Page::with(['subsections.contents.mediaContents', 'mediaPages'])->get();
    }

// PageRepository.php
public function find($id)
{
    return Page::with([
        'mediaPages',
        'sections',
        'sections.contents.mediaContents',
        'sections.subsection.contents.mediaContents',
    ])->find($id);
}



    public function create(array $data)
    {
        if (!isset($data['page_title']) && (isset($data['page_title_en']) || isset($data['page_title_ar']))) {
            $data['page_title'] = [
                'en' => $data['page_title_en'] ?? '',
                'ar' => $data['page_title_ar'] ?? ''
            ];
        }
        
        return Page::create($data);
    }

    public function update($id, array $data)
    {
        $page = $this->find($id);
        
        if ($page) {
            $page->update($data);
        }
        
        return $page;
    }

   public function delete($id)
{
    $page = $this->find($id);
    return $page ? $page->delete() : false;
}

    public function getPublicPages()
    {
        return Page::with(['subsections.contents.mediaContents', 'mediaPages'])->get();
    }

    public function getPublicPage($id)
{
    return Page::with(['subsections.contents.mediaContents', 'mediaPages'])
        ->where('id', $id)->first();
}
 public function query()
    {
        return Page::query();
    }

    public function getPublicPagesBySearch(?string $search)
{
    $query = Page::with(['subsections.contents.mediaContents', 'mediaPages']);

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('page_title->ar', 'like', "%{$search}%")
              ->orWhere('page_title->en', 'like', "%{$search}%");
        });
    }

    return $query->latest()->get();
}

 public function findStructuredPageWithRelations(int $id)
    {
        return Page::with([
            'sections.subsection.contents.mediaContents',
            'sections.contents.mediaContents'
        ])->find($id);
    }
}
//t5