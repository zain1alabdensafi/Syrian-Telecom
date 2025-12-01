<?php

use App\Http\Controllers\Dashboard\Auth\LoginController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\CustomerReviewController;
use App\Http\Controllers\JobAnnouncementController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\MediaContentController;
use App\Http\Controllers\MediaFileController;
use App\Http\Controllers\MediaOfferController;
use App\Http\Controllers\MediaPageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\PublicComplaintController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SelfCareController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubSectionController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//Route::get('/complaints',[ComplaintController::class,'index']);

Route::prefix('dashboard')->group(function () {

    //Auth
    Route::post('/login', [LoginController::class, 'login']);

    Route::prefix('admin')->middleware(['auth:sanctum'])->group(function () {
    
    // Pages
    Route::prefix('pages')->group(function () {
        Route::post('/', [PageController::class, 'store'])->middleware('permission:pages.store');;
        Route::get('/', [PageController::class, 'index'])->middleware('permission:pages.index');;
        Route::get('/{id}', [PageController::class, 'show'])->middleware('permission:pages.show');;
        Route::put('/{id}', [PageController::class, 'update'])->middleware('permission:pages.update');;
        Route::delete('/{id}', [PageController::class, 'destroy'])->middleware('permission:pages.destroy');;
    });

    // Sections
    Route::prefix('sections')->group(function () {
        Route::post('/', [SectionController::class, 'store']);       // Create section
        Route::get('/', [SectionController::class, 'index']);         // Get all sections
        Route::get('/{id}', [SectionController::class, 'show']);   // Get section by ID
        Route::put('/{id}', [SectionController::class, 'update']); // Update section
        Route::delete('/{id}', [SectionController::class, 'destroy']);
        Route::get('/page/{pageId}', [SectionController::class, 'getByPage']);
    });
    

    //Sub Section
    Route::prefix('subsections')->group(function () {
        Route::get('/', [SubSectionController::class, 'index']); // ?search=&section_id=
        Route::post('/', [SubSectionController::class, 'store']);
        Route::get('/{id}', [SubSectionController::class, 'show']);
        Route::put('/{id}', [SubSectionController::class, 'update']);
        Route::delete('/{id}', [SubSectionController::class, 'destroy']);
        Route::get('/section/{sectionId}', [SubSectionController::class, 'getBySection']);
        Route::get('/page/{pageId}', [SubSectionController::class, 'getByPage']);
    });

    // Contents
    Route::prefix('contents')->group(function (){
        Route::post('/', [ContentController::class, 'store']);        // Create content
        Route::get('/', [ContentController::class, 'index']);          // Get all contents
        Route::get('/{id}', [ContentController::class, 'show']);    // Get content by ID
        Route::get('/contents-by-type', [ContentController::class, 'getContentsByTypeEnum']);
        Route::post('/{id}', [ContentController::class, 'update']);  // Update content
        Route::delete('/{id}', [ContentController::class, 'destroy']); // Delete content
    });

    //CustomerReview
    Route::prefix('customer-reviews')->group(function (){
        Route::get('/', [CustomerReviewController::class, 'index']);
        Route::post('/', [CustomerReviewController::class, 'store']);
        Route::get('/{id}', [CustomerReviewController::class, 'show']);
        Route::put('/{id}', [CustomerReviewController::class, 'update']);
        Route::delete('/{id}', [CustomerReviewController::class, 'destroy']);
        Route::get('/type/{type}', [CustomerReviewController::class, 'getByType']);
    });


    //offers
    Route::prefix('offers')->group(function (){
        Route::get('', [OfferController::class, 'index']);              // عرض جميع العروض
        Route::get('/{id}', [OfferController::class, 'show']);            // عرض عرض واحد
        Route::post('/', [OfferController::class, 'store']);             // إنشاء عرض مع وسائط
        Route::post('/{id}', [OfferController::class, 'update']);          // تحديث عرض
        Route::delete('/{id}', [OfferController::class, 'destroy']);      // حذف عرض
    });

    //media-offers
    Route::prefix('media-offers')->group(function (){
        Route::get('/{offer_id}', [MediaOfferController::class, 'index']);      // عرض وسائط عرض معين
        Route::post('/{id}', [MediaOfferController::class, 'update']);           // تعديل وسائط عرض
        Route::delete('/{id}', [MediaOfferController::class, 'destroy']);       // حذف وسائط عرض
    });
    

    // Media for Pages
    Route::prefix('media-pages')->group(function (){
        Route::post('/{pageId}/media', [MediaPageController::class, 'store']);
        Route::post('/{pageId}/{id}', [MediaPageController::class, 'update']);
        Route::delete('/{pageId}/{id}', [MediaPageController::class, 'destroy']);
        Route::get('/{pageId}', [MediaPageController::class, 'index']);
    });

    Route::post('contents-with-media', [MediaContentController::class, 'storeWithMedia']);
    Route::post('store-with-multiple-files', [MediaContentController::class, 'storeWithMultipleHRFiles']);

    // Media for Contents
    Route::prefix('media-contents')->group(function (){
        Route::post('/{contentId}', [MediaContentController::class, 'store']);
        Route::post('/update/{id}', [MediaContentController::class, 'update']);
        Route::delete('/{id}', [MediaContentController::class, 'destroy']);
        Route::get('/show/{contentId}', [MediaContentController::class, 'show']);
        Route::get('/', [MediaContentController::class, 'index']);
    });


    //services
    Route::prefix('services')->group(function () {
        Route::get('/get_all', [ServiceController::class, 'index']);
        Route::post('/add', [ServiceController::class, 'store']);
        Route::get('/show/{id}', [ServiceController::class, 'show']);
        Route::put('/update/{id}', [ServiceController::class, 'update']);
        Route::delete('/delete/{id}', [ServiceController::class, 'destroy']);
    });


    //Complaints
    Route::prefix('complaints')->group(function () {
        Route::get('/all',[ComplaintController::class,'index'])->middleware('permission:complaints.index');;
        Route::post('/', [ComplaintController::class, 'store']);
        Route::get('/',[ComplaintController::class,'myComplaints']);
        Route::put('/{id}/status', [ComplaintController::class, 'updateStatus']);
        //update Status Complaints

    });
       
    //Public Complaints
    
    Route::prefix('public_complaints')->group(function () {
        Route::post('/', [PublicComplaintController::class, 'store']);
        Route::get('/', [PublicComplaintController::class, 'index']);
        Route::put('/{id}/status', [PublicComplaintController::class, 'updateStatus']);
    });


    //User
    Route::prefix('users')->group(function () {
    Route::get('/',[UserController::class,'getAllUser']);
    });

    //Poll
    Route::prefix('poll')->group(function () {
        Route::get('/', [PollController::class, 'index']);
        Route::get('/{id}', [PollController::class, 'show']);
        Route::post('/', [PollController::class, 'store']);
        Route::put('/{id}', [PollController::class, 'update']);
        Route::delete('/{id}', [PollController::class, 'destroy']);
        Route::get('/get/active', [PollController::class, 'getActivePoll']);
        Route::get('/results/{pollId}', [PollController::class, 'results']);
    });


    //Profile
    Route::get('/profile',[UserController::class,'getProfile']);
    Route::put('/password/update', [UserController::class, 'updatePassword']);

    //Employee And Admin
    Route::prefix('employees')->group(function () {
        Route::post('/', [UserController::class, 'createEmployeeWithPermissions']);
        Route::get('/', [UserController::class, 'listEmployees']);
        Route::delete('/{id}', [UserController::class, 'deleteEmployee']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::get('/{id}', [UserController::class, 'showEmployeeById']);
        Route::get('/get/profile',[UserController::class,'getProfile']);
        Route::put('/password/update', [UserController::class, 'updatePassword']);
    });


    //job-announcements
    Route::prefix('job-announcements')->group(function () {
        Route::post('/', [JobAnnouncementController::class, 'storeWithMedia']);         // POST   /api/job-announcements
        Route::post('/store', [JobAnnouncementController::class, 'store']);
        Route::post('{id}', [JobAnnouncementController::class, 'update']);      // PUT    /api/job-announcements/{id}
        Route::get('/', [JobAnnouncementController::class, 'index']);          // GET    /api/job-announcements
        Route::get('{id}', [JobAnnouncementController::class, 'show']);        // GET    /api/job-announcements/{id}
        Route::delete('{id}', [JobAnnouncementController::class, 'destroy']);  // DELETE /api/job-announcements/{id}
        Route::patch('status/{id}', [JobAnnouncementController::class, 'updateStatus']);
});

    //Media Files For Job
    Route::prefix('media-files')->group(function () {
        Route::get('/', [MediaFileController::class, 'index']);          // GET    /api/job-announcements
        Route::post('/', [MediaFileController::class, 'store']);         // POST   /api/job-announcements
        Route::get('{id}', [MediaFileController::class, 'show']);        // GET    /api/job-announcements/{id}
        Route::post('{id}', [MediaFileController::class, 'update']);      // PUT    /api/job-announcements/{id}
        Route::delete('{id}', [MediaFileController::class, 'destroy']);  // DELETE /api/job-announcements/{id}

});

    //Job Application
    Route::prefix('job-applications')->group(function () {
        Route::get('/', [JobApplicationController::class, 'index']);       // جميع الطلبات
        Route::get('{id}', [JobApplicationController::class, 'show']);     // طلب واحد
        Route::post('/', [JobApplicationController::class, 'store']);      // إنشاء طلب جديد
        Route::put('{id}', [JobApplicationController::class, 'update']);   // تعديل طلب
        Route::delete('{id}', [JobApplicationController::class, 'destroy']); // حذف طلب

});
// routes/api.php

Route::prefix('procurements')->group(function () {
    Route::get('/', [ProcurementController::class, 'index']);
    Route::post('/', [ProcurementController::class, 'store']);
    Route::get('{id}', [ProcurementController::class, 'show']);
    Route::put('{id}', [ProcurementController::class, 'update']);
    Route::delete('{id}', [ProcurementController::class, 'destroy']);
});

});
 });



//tarassul
Route::get('/login', [UserController::class, 'login']);
Route::get('/bundles', [UserController::class, 'index']);
Route::get('/bills', [UserController::class, 'bills']);
Route::get('/usage-log', [UserController::class, 'show']);
Route::get('/package-info', [UserController::class, 'packageInfo']);

//self care
Route::post('/self-care/login', [SelfCareController::class, 'login']);
Route::post('/self-care/services', [SelfCareController::class, 'showServices']);
Route::post('/self-care/bills', [SelfCareController::class, 'showBills']);


Route::post('/cu', [SelfCareController::class, 'store']);



// User Routes
Route::prefix('user')->group(function () {
    
    // Pages
    Route::prefix('pages')->group(function () {
        Route::get('/', [PageController::class, 'index']);
        Route::get('/{id}', [PageController::class, 'show']);
    });

    // Sections
    Route::prefix('sections')->group(function () {
        Route::get('/', [SectionController::class, 'index']);         // Get all sections
        Route::get('/{id}', [SectionController::class, 'show']);   // Get section by ID
        Route::get('/page/{pageId}', [SectionController::class, 'getByPage']);
    });
    
   

    //SubSection
    Route::prefix('subsections')->group(function () {
        Route::get('/', [SubSectionController::class, 'index']); // ?search=&section_id=
        Route::get('/{id}', [SubSectionController::class, 'show']);
        Route::get('/section/{sectionId}', [SubSectionController::class, 'getBySection']);
    });


    // Contents
    Route::prefix('contents')->group(function (){
        Route::get('/', [ContentController::class, 'index']);          // Get all contents
        Route::get('/{id}', [ContentController::class, 'show']);    // Get content by ID
        Route::get('/get/by-type', [ContentController::class, 'getContentsByTypeEnum']);
    });

    //Customer Reviews
    Route::prefix('customer-reviews')->group(function (){
        Route::post('/', [CustomerReviewController::class, 'store']);
        Route::get('/', [CustomerReviewController::class, 'index']);
        Route::get('/{id}', [CustomerReviewController::class, 'show']);
        Route::get('/type/{type}', [CustomerReviewController::class, 'getByType']);
    });

    //offers
    Route::prefix('offers')->group(function (){
        Route::get('', [OfferController::class, 'index']);              // عرض جميع العروض
        Route::get('/{id}', [OfferController::class, 'show']);            // عرض عرض واحد
    });

    //media-offers
    Route::prefix('media-offers')->group(function (){
        Route::get('/{offer_id}', [MediaOfferController::class, 'index']);      // عرض وسائط عرض معين
    });
    
    // Media for Pages
    Route::prefix('media-pages')->group(function (){
        Route::get('/media-pages/{pageId}', [MediaPageController::class, 'index']);
    });


    // Media for Contents
    Route::prefix('media-contents')->group(function (){
        Route::get('/show/{contentId}', [MediaContentController::class, 'show']);
        Route::get('/', [MediaContentController::class, 'index']);
    });


    //services
    Route::prefix('services')->group(function () {
        Route::get('/get_all', [ServiceController::class, 'index']);
        Route::get('/show/{id}', [ServiceController::class, 'show']);
    });


    //Job Announcements
    Route::prefix('job-announcements')->group(function () {
        Route::get('/', [JobAnnouncementController::class, 'index']);          // GET    /api/job-announcements
        Route::get('{id}', [JobAnnouncementController::class, 'show']);        // GET    /api/job-announcements/{id}
    
    });

    //Media Files For Job Announcements
    Route::prefix('media-files')->group(function () {
        Route::get('/', [MediaFileController::class, 'index']);          // GET    /api/job-announcements
        Route::get('{id}', [MediaFileController::class, 'show']);        // GET    /api/job-announcements/{id}

    });

    //Job Applications
    Route::prefix('job-applications')->group(function () {
        Route::post('/', [JobApplicationController::class, 'store']);      // إنشاء طلب جديد    
    });

    //Public Complaint
    Route::prefix('public_complaints')->group(function () {
        Route::post('/', [PublicComplaintController::class, 'store']);
        Route::get('/{id}', [PublicComplaintController::class, 'show']);

    });

    
    //Poll
    Route::prefix('poll')->group(function () {
        Route::get('/{id}', [PollController::class, 'show']);
        Route::get('/get/active', [PollController::class, 'getActivePoll']);
        Route::post('/vote', [PollController::class, 'vote']);
        Route::get('/results/{pollId}', [PollController::class, 'results']);
});

Route::prefix('procurements')->group(function () {
    Route::get('/', [ProcurementController::class, 'index']);
    Route::get('{id}', [ProcurementController::class, 'show']);
});
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/complaints', [ComplaintController::class, 'store']);
        Route::get('/complaints',[ComplaintController::class,'myComplaints']);
    });
});






















//------------------------------------------------------------------------------------------------
// Route::prefix('dashboard')->group(function () {

//     //Auth
//     Route::post('/login', [LoginController::class, 'login']);

//     Route::prefix('admin')->middleware(['auth:sanctum', 'isAdmin'])->group(function () {
    
//     // Pages
//     Route::prefix('pages')->group(function () {
//         Route::post('/', [PageController::class, 'store']);
//         Route::get('/', [PageController::class, 'index']);
//         Route::get('/{id}', [PageController::class, 'show']);
//         Route::put('/{id}', [PageController::class, 'update']);
//         Route::delete('/{id}', [PageController::class, 'destroy']);
//     });

//     // Sections
//     Route::prefix('sections')->group(function () {
//         Route::post('/', [SectionController::class, 'store']);       // Create section
//         Route::get('/', [SectionController::class, 'index']);         // Get all sections
//         Route::get('/{id}', [SectionController::class, 'show']);   // Get section by ID
//         Route::put('/{id}', [SectionController::class, 'update']); // Update section
//         Route::delete('/{id}', [SectionController::class, 'destroy']);
//         Route::get('/page/{pageId}', [SectionController::class, 'getByPage']);
//     });
    

//     //Sub Section
//     Route::prefix('subsections')->group(function () {
//         Route::get('/', [SubSectionController::class, 'index']); // ?search=&section_id=
//         Route::post('/', [SubSectionController::class, 'store']);
//         Route::get('/{id}', [SubSectionController::class, 'show']);
//         Route::put('/{id}', [SubSectionController::class, 'update']);
//         Route::delete('/{id}', [SubSectionController::class, 'destroy']);
//         Route::get('/section/{sectionId}', [SubSectionController::class, 'getBySection']);
//         Route::get('/page/{pageId}', [SubSectionController::class, 'getByPage']);
//     });

//     // Contents
//     Route::prefix('contents')->group(function (){
//         Route::post('/', [ContentController::class, 'store']);        // Create content
//         Route::get('/', [ContentController::class, 'index']);          // Get all contents
//         Route::get('/{id}', [ContentController::class, 'show']);    // Get content by ID
//         Route::get('/contents-by-type', [ContentController::class, 'getContentsByTypeEnum']);
//         Route::post('/{id}', [ContentController::class, 'update']);  // Update content
//         Route::delete('/{id}', [ContentController::class, 'destroy']); // Delete content
//     });

//     //CustomerReview
//     Route::prefix('customer-reviews')->group(function (){
//         Route::get('/', [CustomerReviewController::class, 'index']);
//         Route::post('/', [CustomerReviewController::class, 'store']);
//         Route::get('/{id}', [CustomerReviewController::class, 'show']);
//         Route::put('/{id}', [CustomerReviewController::class, 'update']);
//         Route::delete('/{id}', [CustomerReviewController::class, 'destroy']);
//         Route::get('/type/{type}', [CustomerReviewController::class, 'getByType']);
//     });


//     //offers
//     Route::prefix('offers')->group(function (){
//         Route::get('', [OfferController::class, 'index']);              // عرض جميع العروض
//         Route::get('/{id}', [OfferController::class, 'show']);            // عرض عرض واحد
//         Route::post('/', [OfferController::class, 'store']);             // إنشاء عرض مع وسائط
//         Route::post('/{id}', [OfferController::class, 'update']);          // تحديث عرض
//         Route::delete('/{id}', [OfferController::class, 'destroy']);      // حذف عرض
//     });

//     //media-offers
//     Route::prefix('media-offers')->group(function (){
//         Route::get('/{offer_id}', [MediaOfferController::class, 'index']);      // عرض وسائط عرض معين
//         Route::post('/{id}', [MediaOfferController::class, 'update']);           // تعديل وسائط عرض
//         Route::delete('/{id}', [MediaOfferController::class, 'destroy']);       // حذف وسائط عرض
//     });
    

//     // Media for Pages
//     Route::prefix('media-pages')->group(function (){
//         Route::post('/{pageId}/media', [MediaPageController::class, 'store']);
//         Route::post('/{pageId}/{id}', [MediaPageController::class, 'update']);
//         Route::delete('/{pageId}/{id}', [MediaPageController::class, 'destroy']);
//         Route::get('/{pageId}', [MediaPageController::class, 'index']);
//     });

//     Route::post('contents-with-media', [MediaContentController::class, 'storeWithMedia']);
//     Route::post('store-with-multiple-files', [MediaContentController::class, 'storeWithMultipleHRFiles']);

//     // Media for Contents
//     Route::prefix('media-contents')->group(function (){
//         Route::post('/{contentId}', [MediaContentController::class, 'store']);
//         Route::post('/update/{id}', [MediaContentController::class, 'update']);
//         Route::delete('/{id}', [MediaContentController::class, 'destroy']);
//         Route::get('/show/{contentId}', [MediaContentController::class, 'show']);
//         Route::get('/', [MediaContentController::class, 'index']);
//     });


//     //services
//     Route::prefix('services')->group(function () {
//         Route::get('/get_all', [ServiceController::class, 'index']);
//         Route::post('/add', [ServiceController::class, 'store']);
//         Route::get('/show/{id}', [ServiceController::class, 'show']);
//         Route::put('/update/{id}', [ServiceController::class, 'update']);
//         Route::delete('/delete/{id}', [ServiceController::class, 'destroy']);
//     });


//     //Complaints
//     Route::prefix('complaints')->group(function () {
//         Route::get('/',[ComplaintController::class,'index']);
//         Route::post('/', [ComplaintController::class, 'store']);
//         Route::get('/',[ComplaintController::class,'myComplaints']);
//         Route::put('/{id}/status', [ComplaintController::class, 'updateStatus']);
//         //update Status Complaints

//     });

//     //Public Complaints
    
//     Route::prefix('public_complaints')->group(function () {
//         Route::post('/', [PublicComplaintController::class, 'store']);
//         Route::get('/', [PublicComplaintController::class, 'index']);
//         Route::put('/{id}/status', [PublicComplaintController::class, 'updateStatus']);
//     });
    

//     //User
//     Route::prefix('users')->group(function () {
//     Route::get('/',[UserController::class,'getAllUser']);
//     });

//     //Poll
//     Route::prefix('poll')->group(function () {
//         Route::get('/', [PollController::class, 'index']);
//         Route::get('/{id}', [PollController::class, 'show']);
//         Route::post('/', [PollController::class, 'store']);
//         Route::put('/{id}', [PollController::class, 'update']);
//         Route::delete('/{id}', [PollController::class, 'destroy']);
//     });


//     //Profile
//     Route::get('/profile',[UserController::class,'getProfile']);
//     Route::put('/password/update', [UserController::class, 'updatePassword']);

//     //Employee And Admin
//     Route::prefix('employees')->group(function () {
//         Route::post('/', [UserController::class, 'storeEmployee']);
//         Route::get('/', [UserController::class, 'listEmployees']);
//         Route::delete('/{id}', [UserController::class, 'deleteEmployee']);
//         Route::put('/{id}/job', [UserController::class, 'updateJobId']);
//         Route::get('/{id}', [UserController::class, 'showEmployeeById']);

//     });


//     //job-announcements
//     Route::prefix('job-announcements')->group(function () {
//         Route::post('/', [JobAnnouncementController::class, 'storeWithMedia']);         // POST   /api/job-announcements
//         Route::post('/store', [JobAnnouncementController::class, 'store']);
//         Route::post('{id}', [JobAnnouncementController::class, 'update']);      // PUT    /api/job-announcements/{id}
//         Route::get('/', [JobAnnouncementController::class, 'index']);          // GET    /api/job-announcements
//         Route::get('{id}', [JobAnnouncementController::class, 'show']);        // GET    /api/job-announcements/{id}
//         Route::delete('{id}', [JobAnnouncementController::class, 'destroy']);  // DELETE /api/job-announcements/{id}
//         Route::patch('status/{id}', [JobAnnouncementController::class, 'updateStatus']);
// });

//     //Media Files For Job
//     Route::prefix('media-files')->group(function () {
//         Route::get('/', [MediaFileController::class, 'index']);          // GET    /api/job-announcements
//         Route::post('/', [MediaFileController::class, 'store']);         // POST   /api/job-announcements
//         Route::get('{id}', [MediaFileController::class, 'show']);        // GET    /api/job-announcements/{id}
//         Route::post('{id}', [MediaFileController::class, 'update']);      // PUT    /api/job-announcements/{id}
//         Route::delete('{id}', [MediaFileController::class, 'destroy']);  // DELETE /api/job-announcements/{id}

// });

//     //Job Application
//     Route::prefix('job-applications')->group(function () {
//         Route::get('/', [JobApplicationController::class, 'index']);       // جميع الطلبات
//         Route::get('{id}', [JobApplicationController::class, 'show']);     // طلب واحد
//         Route::post('/', [JobApplicationController::class, 'store']);      // إنشاء طلب جديد
//         Route::put('{id}', [JobApplicationController::class, 'update']);   // تعديل طلب
//         Route::delete('{id}', [JobApplicationController::class, 'destroy']); // حذف طلب

// });

// });

// //Employee Call Center
// Route::prefix('callcenter')->middleware(['auth:sanctum', 'callcenter'])->group(function () {
    

//     //Complaints
//     Route::prefix('complaints')->group(function () {
//         Route::get('/',[ComplaintController::class,'index']);
//         Route::put('/{id}/status', [ComplaintController::class, 'updateStatus']);
//         //update Status Complaints

//     });


//     //Public Complaints
//     Route::prefix('public_complaints')->group(function(){
//         Route::get('/', [PublicComplaintController::class, 'index']);
//         Route::put('/{id}/status', [PublicComplaintController::class, 'updateStatus']);
//     });

//     //Profile
//     Route::prefix('employees')->group(function (){
//         Route::get('/profile',[UserController::class,'getProfile']);
//         Route::put('/password/update', [UserController::class, 'updatePassword']);
//     });
// });


// //Employee HR
// Route::prefix('HR')->middleware(['auth:sanctum', 'HR'])->group(function () {
    
//     Route::prefix('job-applications')->group(function () {
//         Route::get('/', [JobApplicationController::class, 'index']);       // جميع الطلبات
//         Route::get('{id}', [JobApplicationController::class, 'show']);     // طلب واحد

//     });

//     //Profile
//     Route::prefix('employees')->group(function (){
//         Route::get('/profile',[UserController::class,'getProfile']);
//         Route::put('/password/update', [UserController::class, 'updatePassword']);
//     });
// });
// });




// //tarassul
// Route::get('/login', [UserController::class, 'login']);
// Route::get('/bundles', [UserController::class, 'index']);
// Route::get('/bills', [UserController::class, 'bills']);
// Route::get('/usage-log', [UserController::class, 'show']);
// Route::get('/package-info', [UserController::class, 'packageInfo']);

// //self care
// Route::post('/self-care/login', [SelfCareController::class, 'login']);
// Route::post('/self-care/services', [SelfCareController::class, 'showServices']);
// Route::post('/self-care/bills', [SelfCareController::class, 'showBills']);


// Route::post('/cu', [SelfCareController::class, 'store']);



// // User Routes
// Route::prefix('user')->group(function () {
    
//     // Pages
//     Route::prefix('pages')->group(function () {
//         Route::get('/', [PageController::class, 'index']);
//         Route::get('/{id}', [PageController::class, 'show']);
//     });

//     // Sections
//     Route::prefix('sections')->group(function () {
//         Route::get('/', [SectionController::class, 'index']);         // Get all sections
//         Route::get('/{id}', [SectionController::class, 'show']);   // Get section by ID
//         Route::get('/page/{pageId}', [SectionController::class, 'getByPage']);
//     });
    
   

//     //SubSection
//     Route::prefix('subsections')->group(function () {
//         Route::get('/', [SubSectionController::class, 'index']); // ?search=&section_id=
//         Route::get('/{id}', [SubSectionController::class, 'show']);
//         Route::get('/section/{sectionId}', [SubSectionController::class, 'getBySection']);
//     });


//     // Contents
//     Route::prefix('contents')->group(function (){
//         Route::get('/', [ContentController::class, 'index']);          // Get all contents
//         Route::get('/{id}', [ContentController::class, 'show']);    // Get content by ID
//         Route::get('/contents-by-type', [ContentController::class, 'getContentsByTypeEnum']);
//     });

//     //Customer Reviews
//     Route::prefix('customer-reviews')->group(function (){
//         Route::post('/', [CustomerReviewController::class, 'store']);
//         Route::get('/', [CustomerReviewController::class, 'index']);
//         Route::get('/{id}', [CustomerReviewController::class, 'show']);
//         Route::get('/type/{type}', [CustomerReviewController::class, 'getByType']);
//     });

//     //offers
//     Route::prefix('offers')->group(function (){
//         Route::get('', [OfferController::class, 'index']);              // عرض جميع العروض
//         Route::get('/{id}', [OfferController::class, 'show']);            // عرض عرض واحد
//     });

//     //media-offers
//     Route::prefix('media-offers')->group(function (){
//         Route::get('/{offer_id}', [MediaOfferController::class, 'index']);      // عرض وسائط عرض معين
//     });
    
//     // Media for Pages
//     Route::prefix('media-pages')->group(function (){
//         Route::get('/media-pages/{pageId}', [MediaPageController::class, 'index']);
//     });


//     // Media for Contents
//     Route::prefix('media-contents')->group(function (){
//         Route::get('/show/{contentId}', [MediaContentController::class, 'show']);
//         Route::get('/', [MediaContentController::class, 'index']);
//     });


//     //services
//     Route::prefix('services')->group(function () {
//         Route::get('/get_all', [ServiceController::class, 'index']);
//         Route::get('/show/{id}', [ServiceController::class, 'show']);
//     });


//     //Job Announcements
//     Route::prefix('job-announcements')->group(function () {
//         Route::get('/', [JobAnnouncementController::class, 'index']);          // GET    /api/job-announcements
//         Route::get('{id}', [JobAnnouncementController::class, 'show']);        // GET    /api/job-announcements/{id}
    
//     });

//     //Media Files For Job Announcements
//     Route::prefix('media-files')->group(function () {
//         Route::get('/', [MediaFileController::class, 'index']);          // GET    /api/job-announcements
//         Route::get('{id}', [MediaFileController::class, 'show']);        // GET    /api/job-announcements/{id}

//     });

//     //Job Applications
//     Route::prefix('job-applications')->group(function () {
//         Route::post('/', [JobApplicationController::class, 'store']);      // إنشاء طلب جديد    
//     });

//     //Public Complaint
//     Route::prefix('public_complaints')->group(function () {
//         Route::post('/', [PublicComplaintController::class, 'store']);
//         Route::get('/{id}', [PublicComplaintController::class, 'show']);

//     });

    
//     //Poll
//     Route::prefix('poll')->group(function () {
//         Route::get('/{id}', [PollController::class, 'show']);
//         Route::get('/active', [PollController::class, 'getActivePoll']);
//         Route::post('/vote', [PollController::class, 'vote']);
//         Route::get('/results/{pollId}', [PollController::class, 'results']);
// });

//     Route::middleware('auth:sanctum')->group(function () {
//         Route::post('/complaints', [ComplaintController::class, 'store']);
//         Route::get('/complaints',[ComplaintController::class,'myComplaints']);
//     });
// });
