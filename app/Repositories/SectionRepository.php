<?php

namespace App\Repositories;

use App\Models\Section;

class SectionRepository
{
    public function all($pageId = null)
{
    $query = Section::query();

    if ($pageId !== null) {
        $query->where('page_id', $pageId);
    }

    return $query->get();
}

    public function find($id)
    {
        return Section::findOrFail($id);
    }

    public function create(array $data)
    {
        return Section::create($data);
    }

    public function update($id, array $data)
    {
        $section = $this->find($id);
        $section->update($data);
        return $section;
    }

    public function delete($id)
    {
        $section = $this->find($id);
        return $section->delete();
    }

    public function getByPageId($pageId)
    {
        return Section::where('page_id', $pageId)->get();
    }
}
//t5
