<?php
// app/Repositories/MediaFileRepository.php
namespace App\Repositories;

use App\Models\MediaFile;

class MediaFileRepository
{
    public function all()
    {
        return MediaFile::latest()->get();
    }

    public function find($id)
    {
        return MediaFile::findOrFail($id);
    }

    public function create(array $data)
    {
        return MediaFile::create($data);
    }

    public function update($id, array $data)
    {
        $media = $this->find($id);
        $media->update($data);
        return $media;
    }

    public function delete($id)
    {
        $this->find($id)->delete();
    }
}
//تزبيط الصورة للتخزن بشكل صحيح وتأخذ اكثر من ملف 
//عمل تابع لانشاء اكثر من ميديا دفعة واحدة
//جعل النوع يتخزن تلقائيا
