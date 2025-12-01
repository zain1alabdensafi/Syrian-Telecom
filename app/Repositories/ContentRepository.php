<?php
namespace App\Repositories;

use App\Models\Content;
 use App\Enums\SectionTitleEnum;
use App\Enums\SubSectionTitleEnum;
use App\Models\MediaContent;
use App\Models\Section;
use App\Models\SubSection;
use Illuminate\Support\Facades\DB;

class ContentRepository {
    // في ContentRepository
public function find($id)
{
    return Content::with(['mediaContents', 'subsection'])->findOrFail($id);
}

public function all()
{
    return Content::with(['mediaContents', 'subsection'])->get();
}

public function getBysubsectionTitle($subsectionTitle)
{
    return Content::with(['mediaContents', 'subsection'])
        ->whereHas('subsection', function ($query) use ($subsectionTitle) {
            $query->where('subsection_title->' . app()->getLocale(), $subsectionTitle)
                  ->orWhere('subsection_title->' . config('app.fallback_locale'), $subsectionTitle);
        })
        ->get();
}



public function create(array $data)
{
    // تحويل البيانات إذا أتت بشكل منفصل
    $translatableFields = ['paragraph_title', 'description', 'location','type_number'];
    
    foreach ($translatableFields as $field) {
        if (!isset($data[$field]))  {
            $enField = "{$field}_en";
            $arField = "{$field}_ar";
            
            if (isset($data[$enField])) {
                $data[$field] = [
                    'en' => $data[$enField] ?? '',
                    'ar' => $data[$arField] ?? ''
                ];
            }
        }
    }
    
    return Content::create($data);
}

public function update($id, array $data)
{
    $content = $this->find($id);
    
    if ($content) {
        $content->update($data);
    }
    
    return $content;
}
    public function delete($id) {
        $content = $this->find($id);
        if ($content) {
            $content->mediaContents()->delete();
            $content->delete();
        }
    }



    public function create1(array $data)
    {
        return Content::create($data);
    }

public function getAll(string $lang = null, $sectionId = null, $subsectionId = null, $typeNumber = null, $search = null, $perPage = 10)
{
    $query = Content::with(['section', 'subsection', 'mediaContents']);

    if ($sectionId) {
        $query->where('section_id', $sectionId);
    }

    if ($subsectionId) {
        $query->where('subsection_id', $subsectionId);
    }

    if ($typeNumber) {
        $query->where('type_number', $typeNumber);
    }

    if ($search) {
        $query->where(function ($q) use ($search) {
            $fields = ['paragraph_title', 'description', 'location', 'country', 'capital'];

            foreach (['ar', 'en'] as $locale) {
                foreach ($fields as $field) {
                    $q->orWhere("{$field}->{$locale}", 'LIKE', "%{$search}%");
                }
            }

            $q->orWhere('phone_number', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('callingCodes', 'LIKE', "%{$search}%")
              ->orWhere('branch', 'LIKE', "%{$search}%")
              ->orWhere('type_number', 'LIKE', "%{$search}%")
              ->orWhere('work_time', 'LIKE', "%{$search}%");
        });
    }

    /** @var \Illuminate\Pagination\LengthAwarePaginator $paginated */
$paginated = $query->paginate($perPage)->appends([
    'lang' => $lang,
    'section_id' => $sectionId,
    'subsection_id' => $subsectionId,
    'type_number' => $typeNumber,
    'search' => $search,
    'per_page' => $perPage,
]);

    $paginated->getCollection()->transform(function ($content) use ($lang) {
        $getTranslations = function ($field) use ($content, $lang) {
            if ($lang) {
                $value = $content->getTranslation($field, $lang, false);
                return $value !== null && $value !== '' ? $value : null;
            }

            return collect(['ar', 'en'])->mapWithKeys(function ($locale) use ($content, $field) {
                $value = $content->getTranslation($field, $locale, false);
                return $value !== null && $value !== '' ? [$locale => $value] : [];
            })->toArray();
        };

        $response = ['id' => $content->id];

        $translatedFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];
        foreach ($translatedFields as $field) {
            $val = $getTranslations($field);
            if (!empty($val)) {
                $response[$field] = $val;
            }
        }

        $fields = ['date', 'special', 'email', 'phone_number', 'callingCodes', 'type_number','branch','work_time'];
        foreach ($fields as $field) {
            if (!empty($content->$field)) {
                $response[$field] = $content->$field;
            }
        }

        if ($content->section) {
            $response['section'] = [
                'id' => $content->section->id,
                'section_title' => $content->section->section_title,
            ];
        }

        if ($content->subsection) {
            $response['subsection'] = [
                'id' => $content->subsection->id,
                'subsection_title' => $content->subsection->subsection_title,
            ];
        }

       if ($content->mediaContents && $content->mediaContents->isNotEmpty()) {
    $response['media'] = $content->mediaContents->map(function ($media) use ($lang) {
        $mediaItem = [
            'id' => $media->id,
            'type' => $media->type,
        ];

        // إذا كان من نوع صورة/فيديو نستخدم حقل file
        if ($media->type === 'image' || $media->type === 'video') {
            $mediaItem['file'] = $media->file;
        }

        // إذا كان ملف مخصص للموارد البشرية (document مثلاً)
        if ($media->type === 'document') {
            $mediaItem['file_for_hr'] = $media->files_for_hr;

            // ترجمة العنوان حسب اللغة المطلوبة أو جميع اللغات
            if ($lang) {
                $mediaItem['title'] = $media->getTranslation('title', $lang, false);
            } else {
                $mediaItem['title'] = collect(['ar', 'en'])->mapWithKeys(function ($locale) use ($media) {
                    $val = $media->getTranslation('title', $locale, false);
                    return $val !== null && $val !== '' ? [$locale => $val] : [];
                })->toArray();
            }
        }

        return $mediaItem;
    })->values();
}


        return $response;
    });

    return $paginated;
}


public function getContentsByTypeEnum(string $type, string $lang = null, $typeNumber = null, $branch = null, $search = null, $perPage = 10)
{
    $sectionsEnumValues = SectionTitleEnum::values();
    $subsectionEnumValues = SubSectionTitleEnum::values();

    $cleanEmptyFields = function(array $arr) {
        return array_filter($arr, function ($value) {
            if (is_array($value)) {
                return !empty($value);
            }
            return $value !== null && $value !== '';
        });
    };

    $buildContentResponse = function ($content) use ($lang, $cleanEmptyFields) {
        $response = ['id' => $content->id];

        $translatedFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];
        foreach ($translatedFields as $field) {
            $response[$field] = $lang
                ? $content->getTranslation($field, $lang)
                : $content->getTranslations($field);
        }

        $fields = ['date', 'special', 'email', 'phone_number', 'callingCodes', 'type_number', 'branch'];
        foreach ($fields as $field) {
            $response[$field] = $content->$field ?? null;
        }

        if ($content->mediaContents && $content->mediaContents->isNotEmpty()) {
            // فلترة الوسائط حسب المنطق المطلوب:
            $filteredMedia = $content->mediaContents->filter(function ($media) {
                // حالة 1: ملف مملوء (media)
                if (!empty($media->file)) {
                    // في هذه الحالة نتجاهل title و files_for_hr
                    return true;
                }

                // حالة 2: title و files_for_hr مملوئين مع بعض
                if (!empty($media->title) && !empty($media->files_for_hr)) {
                    return true;
                }

                // خلاف ذلك تجاهل السجل
                return false;
            });

            $response['media'] = $filteredMedia->map(function ($media) use ($lang) {
                // في حالة وجود ملف (media)
                if (!empty($media->file)) {
                    return [
                        'id' => $media->id,
                        'file' => $media->file,
                        'type' => $media->type,
                    ];
                }

                // في حالة وجود title و files_for_hr
                return [
                    'id' => $media->id,
                    'title' => $lang ? $media->getTranslation('title', $lang) : $media->getTranslations('title'),
                    'files_for_hr' => $media->files_for_hr,
                    'type' => $media->type,
                ];
            })->values();
        }

        // نظف الحقول الفارغة قبل الإرجاع
        return $cleanEmptyFields($response);
    };

    $applyFilters = function ($query) use ($typeNumber, $branch, $search) {
        if ($typeNumber) {
            $query->where('type_number', $typeNumber);
        }

        if ($branch) {
            $query->where('branch', $branch);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $translatedFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];
                foreach (['ar', 'en'] as $locale) {
                    foreach ($translatedFields as $field) {
                        $q->orWhere("{$field}->{$locale}", 'LIKE', "%{$search}%");
                    }
                }

                $q->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone_number', 'LIKE', "%{$search}%")
                  ->orWhere('callingCodes', 'LIKE', "%{$search}%")
                  ->orWhere('type_number', 'LIKE', "%{$search}%")
                  ->orWhere('branch', 'LIKE', "%{$search}%");
            });
        }
    };

    if (in_array($type, $sectionsEnumValues)) {
        $section = Section::where('section_title', $type)->first();
        if (!$section) return collect();

        $query = $section->contents()->with(['mediaContents', 'subsection']);
        $applyFilters($query);
        $paginator = $query->paginate($perPage);
        $paginator->appends(request()->query());

        $paginator->getCollection()->transform(function ($content) use ($lang, $section, $buildContentResponse) {
            $res = $buildContentResponse($content);
            $res['section_title'] = $section->section_title;

            if ($content->subsection) {
                $res['subsection'] = [
                    'id' => $content->subsection->id,
                    'subsection_title' => $content->subsection->subsection_title,
                ];
            }

            return $res;
        });

        return $paginator;
    }

    if (in_array($type, $subsectionEnumValues)) {
        $subsection = SubSection::where('subsection_title', $type)->first();
        if (!$subsection) return collect();

        $query = $subsection->contents()->with(['mediaContents', 'section']);
        $applyFilters($query);
        $paginator = $query->paginate($perPage);
        $paginator->appends(request()->query());

        $paginator->getCollection()->transform(function ($content) use ($lang, $subsection, $buildContentResponse) {
            $res = $buildContentResponse($content);
            $res['subsection_title'] = $subsection->subsection_title;

            if ($content->section) {
                $res['section'] = [
                    'id' => $content->section->id,
                    'section_title' => $content->section->section_title,
                ];
            }

            return $res;
        });

        return $paginator;
    }

    return collect();
}





public function storeWithMedia(array $data, ?array $mediaFiles = [])
{
    return DB::transaction(function () use ($data, $mediaFiles) {
        $translatableFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];

        foreach ($translatableFields as $field) {
            if (!isset($data[$field])) {
                $data[$field] = [
                    'ar' => $data["{$field}_ar"] ?? '',
                    'en' => $data["{$field}_en"] ?? '',
                ];
            }
        }

        $content = Content::create($data);

        $media = [];

        // 🟩 معالجة media[]
        if (!empty($mediaFiles['media'])) {
            foreach ($mediaFiles['media'] as $file) {
                $extension = strtolower($file->getClientOriginalExtension());

                $mediaType = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']) ? 'image' :
                            (in_array($extension, ['mp4', 'mov', 'avi', 'mkv', 'wmv']) ? 'video' : 'other');

                $path = $file->store('public/uploads/contents');
                $fileUrl = asset('storage/uploads/contents/' . basename($path));

                $media[] = [
                    'content_id' => $content->id,
                    'type' => $mediaType,
                    'file' => $fileUrl,
                    'files_for_hr' => null,
                    'title' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // 🟦 معالجة file_for_hr[]
        if (!empty($mediaFiles['file_for_hr'])) {
            $title = [
                'ar' => $data['title']['ar'] ?? '',
                'en' => $data['title']['en'] ?? '',
            ];

            foreach ($mediaFiles['file_for_hr'] as $fileHR) {
                $extension = strtolower($fileHR->getClientOriginalExtension());

                $mediaType = in_array($extension, ['pdf', 'doc', 'docx', 'txt']) ? 'document' : 'other';

                $hrPath = $fileHR->store('public/uploads/hr');
                $fileHRUrl = asset('storage/uploads/hr/' . basename($hrPath));

                $media[] = [
                    'content_id' => $content->id,
                    'type' => $mediaType,
                    'file' => null,
                    'files_for_hr' => $fileHRUrl,
                    'title' => json_encode($title, JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        MediaContent::insert($media);

        return [
            'content' => $content,
            'media' => $media,
        ];
    });
}
public function find1($id)
{
    return Content::with(['mediaContents', 'subsection'])->find($id); // ❗️ استخدم find بدل findOrFail لتتحكم بالخطأ يدوياً
}



public function storeWithMultipleHRFiles(array $data, array $mediaFiles = [], array $items = [])
{
    return DB::transaction(function () use ($data, $mediaFiles, $items) {
        $translatableFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];

        foreach ($translatableFields as $field) {
            if (!isset($data[$field])) {
                $data[$field] = [
                    'ar' => $data["{$field}_ar"] ?? '',
                    'en' => $data["{$field}_en"] ?? '',
                ];
            }
        }

        $content = Content::create($data);

        $media = [];

        // 🟩 معالجة media[]
        if (!empty($mediaFiles['media'])) {
            foreach ($mediaFiles['media'] as $file) {
                $extension = strtolower($file->getClientOriginalExtension());

                $mediaType = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']) ? 'image' :
                            (in_array($extension, ['mp4', 'mov', 'avi', 'mkv', 'wmv']) ? 'video' : 'other');

                $path = $file->store('public/uploads/contents');
                $fileUrl = asset('storage/uploads/contents/' . basename($path));

                $media[] = [
                    'content_id' => $content->id,
                    'type' => $mediaType,
                    'file' => $fileUrl,
                    'files_for_hr' => null,
                    'title' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // 🟦 معالجة العناصر items[] (كل عنصر يمثل ملف HR مع عنوان)
        foreach ($items as $item) {
            $title = [
                'ar' => $item['title']['ar'] ?? '',
                'en' => $item['title']['en'] ?? '',
            ];

            if (!empty($item['file_for_hr']) && is_array($item['file_for_hr'])) {
                foreach ($item['file_for_hr'] as $fileHR) {
                    $extension = strtolower($fileHR->getClientOriginalExtension());

                    $mediaType = in_array($extension, ['pdf', 'doc', 'docx', 'txt']) ? 'document' : 'other';

                    $hrPath = $fileHR->store('public/uploads/hr');
                    $fileHRUrl = asset('storage/uploads/hr/' . basename($hrPath));

                    $media[] = [
                        'content_id' => $content->id,
                        'type' => $mediaType,
                        'file' => null,
                        'files_for_hr' => $fileHRUrl,
                        'title' => json_encode($title, JSON_UNESCAPED_UNICODE),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        MediaContent::insert($media);

        return [
            'content' => $content,
            'media' => $media,
        ];
    });
}


public function updateWithMultipleHRFiles(int $contentId, array $data, array $mediaFiles = [], array $items = [])
{
    return DB::transaction(function () use ($contentId, $data, $mediaFiles, $items) {
        $content = Content::findOrFail($contentId);

        // الحقول القابلة للترجمة
        $translatableFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];
        foreach ($translatableFields as $field) {
            if (!isset($data[$field])) {
                $data[$field] = [
                    'ar' => $data["{$field}_ar"] ?? $content->{$field}['ar'] ?? '',
                    'en' => $data["{$field}_en"] ?? $content->{$field}['en'] ?? '',
                ];
            }else {
        unset($data[$field]); // لا يتم تحديثه إذا لم يُرسل
    }
            
        }

        $content->update($data);

        $existingMedia = MediaContent::where('content_id', $content->id)->get()->keyBy('id');
        $updatedMediaIds = [];

        $newMedia = [];

        // 🟩 تحديث أو إضافة media[] الجديدة
        if (!empty($mediaFiles['media'])) {
    foreach ($mediaFiles['media'] as $mediaItem) {
        $file = $mediaItem['file'];
        $extension = strtolower($file->getClientOriginalExtension());
        $mediaType = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']) ? 'image' :
                     (in_array($extension, ['mp4', 'mov', 'avi', 'mkv', 'wmv']) ? 'video' : 'other');

        $path = $file->store('public/uploads/contents');
        $fileUrl = asset('storage/uploads/contents/' . basename($path));

        if (isset($mediaItem['id'])) {
            $existing = MediaContent::where('id', $mediaItem['id'])
                ->where('content_id', $content->id)
                ->first();

            if ($existing) {
                $existing->update([
                    'file' => $fileUrl,
                    'type' => $mediaType,
                ]);
                $updatedMediaIds[] = $existing->id;
            } else {
                throw new \Exception('محاولة تعديل وسائط غير مرتبطة بالمحتوى.');
            }
        } else {
            $newMedia[] = [
                'content_id' => $content->id,
                'type' => $mediaType,
                'file' => $fileUrl,
                'files_for_hr' => null,
                'title' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }
}


        // 🟦 معالجة HR Files داخل items[]
        foreach ($items as $item) {
    $title = [
        'ar' => $item['title']['ar'] ?? '',
        'en' => $item['title']['en'] ?? '',
    ];

    if (!empty($item['file_for_hr']) && is_array($item['file_for_hr'])) {
        if (isset($item['id'])) {
            // تحقق من وجود العنصر وارتباطه بالمحتوى
            $existing = MediaContent::where('id', $item['id'])
                ->where('content_id', $content->id)
                ->first();

            if ($existing) {
                // حذف الملف القديم
                $existing->delete();
            } else {
                throw new \Exception('محاولة تعديل ملف HR غير مرتبط بالمحتوى.');
            }
        }

        foreach ($item['file_for_hr'] as $fileHR) {
            $extension = strtolower($fileHR->getClientOriginalExtension());
            $mediaType = in_array($extension, ['pdf', 'doc', 'docx', 'txt']) ? 'document' : 'other';

            $hrPath = $fileHR->store('public/uploads/hr');
            $fileHRUrl = asset('storage/uploads/hr/' . basename($hrPath));

            $newMedia[] = [
                'content_id' => $content->id,
                'type' => $mediaType,
                'file' => null,
                'files_for_hr' => $fileHRUrl,
                'title' => json_encode($title, JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }
}


        if (!empty($newMedia)) {
            MediaContent::insert($newMedia);
        }

        // 🟥 حذف الوسائط التي لم يتم إرسالها (اختياري)
        // MediaContent::where('content_id', $content->id)->whereNotIn('id', $updatedMediaIds)->delete();

        return [
            'content' => $content,
            'media' => MediaContent::where('content_id', $content->id)->get(),
        ];
    });
}


}
//t5
