<?php


namespace App\Repositories;

use App\Enums\SubSectionTitleEnum;
use App\Models\CustomerReview;
use App\Models\Offer;
use App\Models\SubSection;

class SubSectionRepository
{
    public function all()
    {
        return SubSection::with('contents.mediaContents')->get();
    }

   

public function find($id)
{
    $subsection = SubSection::with(['contents.mediaContents'])->find($id);

    if (!$subsection) {
        return null;
    }

    // في حالة القسم الفرعي هو "CustomerReviews"، نضيف العلاقة
    if ($subsection->subsection_title === 'CustomerReviews') {
        $subsection->CustomerReviews = $subsection->customerReviews;
    }

    return $subsection;
}



    public function create(array $data)
    {
        return SubSection::create($data);
    }

    public function update($id, array $data)
    {
        $subsection = $this->find($id);
        if ($subsection) {
            $subsection->update($data);
        }
        return $subsection;
    }

    public function delete($id)
    {
        $subsection = $this->find($id);
        if ($subsection) {
            return $subsection->delete();
        }
        return false;
    }

    public function query()
    {
        return SubSection::query();
    }

    public function getBySectionId($sectionId)
{
    return SubSection::where('section_id', $sectionId)->get();
}

}
//t5