<?php

use App\Http\Controllers\BlockController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\FollowRequestsController;
use App\Http\Controllers\FollowRequetsController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaveController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\SharepageController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use App\Http\Livewire\CosmosTravelAssistant;
use App\Http\Livewire\HomeFeed;
use App\Models\SuggestionSuppress;
use Illuminate\Routing\ViewController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {


    // Suggestions routes
          Route::post('/ignore-suggestion', [SuggestionController::class, 'ignore'])->name('suggestion.ignore');





         // About TopSpace
            Route::get('/about/tospace' , function () {
                return view('about');
            })->name('about');






            // Middleware ============================================================================================
            // Middleware ============================================================================================

            Route::middleware(["auth" , "checkBanned"])->group(function() {

                Route::get('/posts/search', [App\Http\Controllers\PostController::class, 'search'])->name('posts.search');
            });





       // Welcome Page Main Route
        Route::get('/', function(){
            return view('welcome');
        })->name("welcome");




        // Route::get('/test', function () {
        //     return view('test');
        // })->name("test");


        Route::group(["middleware" => "CheckAdmin","checkBanned"], function () {

            Route::get('/dashboard', [DashboardController::class, "index"])->name('dashboard');


            Route::get('/users/management' , function() {
                return view('Users.usersD');
            })->name("users.management");


         
            Route::get('/users/management', [UserController::class, 'dashboardIndex'])->name('dashboard.users');


            Route::get('/dashboard/posts', [PostController::class, 'index'])->name('posts.index');


            // CRUD USERS

            Route::get("/user/show/{id}", [UserController::class, "show"])->name("user.show");
            Route::get("/user/edit/{id}", [UserController::class, "edit"])->name("user.edit");
            Route::delete("/user/delete/{id}", [UserController::class, "delete"])->name("user.delete");
            Route::get("/user/create", [UserController::class, "create"])->name("user.create");
            Route::post("/user/store", [UserController::class, "store"])->name("user.store");
            Route::post("/user/update", [UserController::class, "update"])->name("user.update");



            // CRUD POSTS

            // عرض منشور في نسخة المستخدمين
            Route::get("/post/show/{id}", [PostController::class, "show"])->name("posttt.show");
            // عرض بوست واحد  في لوحة التحكم 
            Route::get('/posts/{id}', [PostController::class, 'showD'])->name('post.show');
            Route::get("/post/edit/{id}", [PostController::class, "edit"])->name("posttt.edit");
            Route::get("/post/delete/{id}", [PostController::class, "delete"])->name("posttt.delete");
            Route::get("/post/create", [PostController::class, "create"])->name("post.create");
            Route::post("/post/store", [PostController::class, "store"])->name("post.store");
            Route::post("/post/update", [PostController::class, "update"])->name("post.update");


            Route::get('/posts/{id}/edit', [PostController::class, 'editD'])->name('post.edit');
            Route::put('/posts/{id}', [PostController::class, 'updateD'])->name('posts.update');



            // CRUD COMMENTS 

            Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
            Route::get("/comment/show/{id}", [CommentController::class, "show"])->name("comment.show");
            Route::delete("/comment/delete/{id}", [CommentController::class, "delete"])->name("comment.delete.D");
            Route::get("/comment/create", [CommentController::class, "create"])->name("comment.create");
            Route::post("/comment/store", [CommentController::class, "store"])->name("comment.store.D");
            Route::get("/comment/edit/{id}", [CommentController::class, "edit"])->name("comment.edit");
            Route::put("/comment/update/{id}", [CommentController::class, "update"])->name("comment.update.D");









        });





        // =========================================================================================================================
        // =========================================================================================================================







        // Shares page
        Route::get('/shares', function () {

            return view('shares');
        })->name('shares');


        Route::get('/shares', [SharepageController::class, "index"])->name("shares");














       





        // Middelware =============================================================================  FOLLOWS
        // Middelware =============================================================================  FOLLOWS

        Route::middleware(['auth', 'checkBanned'])->group(function () {
            // Follows
    
            Route::post('/follow/{id}', [FollowController::class, 'store'])->name('follow');
            Route::delete('/unfollow/{id}', [FollowController::class, 'destroy'])->name('unfollow');
    
    
    
    
            // followers page
            Route::get('users/{user}/followers', [ProfileController::class, 'followersPage'])->name('profile.followers');
    
    
            // following page
            Route::get('/users/{user}/following', [ProfileController::class, 'followingPage'])->name('profile.following');

        });



        Route::middleware(['auth','checkBanned'])->group(function () {


            // عرض الطلبات
            Route::get('/users/{user}/follow-requests', [FollowRequestsController::class, 'index'])
                ->name('follow.requests.index');

            // قبول الطلب
            Route::post('/follow-requests/{id}/accept', [FollowRequestsController::class, 'accept'])
                ->name('follow.requests.accept');

            // رفض الطلب
            Route::post('/follow-requests/{id}/reject', [FollowRequestsController::class, 'reject'])
                ->name('follow.requests.reject');

            // إلغاء الطلب
            Route::delete('/follow-requests/{id}/cancel', [FollowRequestsController::class, 'cancelRequest'])
                ->name('follow.requests.cancel');

            Route::patch('/settings/privacy', [UserController::class, 'updatePrivacy'])->name('user.updatePrivacy');
        });







    

      
    
      





        // Middleware ==================================================================================== SHARES
        // Middleware ====================================================================================


        Route::middleware(['auth', 'checkBanned'])->group(function () {
            // shares
    
            Route::post('/share/{post}', [\App\Http\Controllers\ShareController::class, 'toggleShare'])
                ->middleware('auth')
                ->name('posts.share');
    
    
             // search shares page
            Route::get('/posts/{post}/shares/search', [ShareController::class, 'sharesPage'])
                ->name('posts.shares');

        });




        

            // Middleware ========================================================================================================
            // Middleware ========================================================================================================

        // Block routes ======

        Route::middleware(['auth', 'checkBanned'])->group(function() {
            Route::post('/block/{userId}', [BlockController::class, 'toggleBlock'])->middleware(["auth" , "checkBanned"]);
        });



        // Users who are blocked list
        Route::middleware(["auth" , "checkBanned"])->group(function () {

            Route::get('/bloked-users', [BlockController::class, 'index'])->name('blocked.index');
            Route::delete('/blocked-users/{id}', [BlockController::class, 'unblock'])->name('blocked.destroy');
        });



        // Posts saved

        Route::middleware(['auth','checkBanned'])->group(function () {

            // حفظ او الغاء المنشور 
            Route::post('/posts/{post}/save', [SaveController::class, "toggle"])->name("posts.save");


            // عرض المنشورات المحفوظة

            Route::get('/save/{user}', [SaveController::class, "index"])->name("posts.saved");
        });









        // Middleware ====================================================================================================
        // Middleware ====================================================================================================


        Route::middleware(["auth" , "checkBanned"])->group(function () {
            // Notifications routes
    
            // Notifications read
            Route::get('/notifications/{id}/read', [NotificationController::class, "markAsRead"])->name("notifications.read");
    
    
            // Notifications delete
            Route::delete('/notifications/{notification}', [NotificationController::class, "destroy"])->name("notifications.destroy");
    
    
            // Clear all notifications
            Route::delete('/notifications/clear/all', [NotificationController::class, "clearAll"])->name("notifications.clearAll");
    
    
    
            // Latest notifications
    
            Route::get('/notifications/latest', [NotificationController::class, 'latest'])
                ->name('notifications.latest');

        });











        // Users page home route

        Route::get('go/home', [HomeController::class, "index"])->name("go.home");












        // Dashboard Setting of ToSpace
        Route::middleware(['auth','checkBanned'])->group(function () {
            Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
            Route::put('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');
        });







        // Middleware ==============================================================================================
        // Middleware ==============================================================================================

        Route::middleware(["auth" , "checkBanned"])->group(function () {
            
            Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
            Route::get('/dashboard/feedback', [FeedbackController::class, 'index'])->name('dashboard.feedback');
        });





        // Profile and Post show routes
        Route::get('/view-post/{post}', [PostController::class, 'showpost'])->name('posttt.show');
        Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');




        Route::middleware(['auth','checkBanned'])->group(function () {
            Route::post('/profile/post', [PostController::class, 'post'])->name('user.post');
            Route::get('/post/edit/{id}', [PostController::class, 'editpost'])->name('posttt.edit');
            Route::post('/post/update/{id}', [PostController::class, 'updatepost'])->name('posttt.update');
           Route::delete('/post/delete/{id}', [PostController::class, 'destroy'])->name('posttt.destroy');
            Route::patch('/profile/{user}/image', [ProfileController::class, 'updateImage'])->name('profile.update.image');
            Route::delete('/profile/{user}/image', [ProfileController::class, 'deleteImage'])->name('profile.delete.image');


            // Comments


            //view the comments
            Route::get('/posts/{post}/comments/view', [CommentController::class, 'viewComments'])
            ->name('Ucomments.view');



            Route::post('/posts/{post}/comments', [CommentController::class, 'storeComment'])->name('comment.store');
            Route::post('/comments/{comment}/reply', [CommentController::class, 'reply'])->name('comments.reply');
            Route::put('/comments/{comment}', [CommentController::class, 'updateComment'])->name('comment.update');
            Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comment.delete');





            // Comment setting 
            Route::patch('/settings/comment-privacy', [UserController::class, 'updateCommentPrivacy'])->name('user.updateCommentPrivacy');
            // web.php
            Route::patch('/posts/{id}/toggle-comments', [PostController::class, 'toggleComments'])
            ->name('posttt.toggleComments');


            // fetch replies with pagination
            Route::get('/comments/{comment}/replies', [CommentController::class, 'loadReplies'])->name('comments.loadReplies');




            // Likes

            Route::post('/like/{type}/{id}', [LikeController::class, 'toggleLike'])
                ->name(name: 'like.toggle')
                ->middleware('auth');


                Route::get('/posts/{post}/likes', [PostController::class,'likesPage'])->name('posts.likes');






              









            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
            Route::patch('/profile/update-bio', [ProfileController::class, 'updateBio'])->name('profile.update.bio');
        });




       Route::middleware(['auth','checkBanned'])->group(function (){

        // صفحة الابلاغ
        Route::get('/report/{type}/{id}', [ReportController::class, 'create'])->name('reports.create');

        // ارسال الابلاغ
        Route::post('/report', [ReportController::class, 'store'])->name('reposts.store');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');

        Route::patch('/reports/{report}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');

        Route::patch('/reports/{report}/reject', [ReportController::class, 'reject'])->name('reports.reject');

        Route::patch('/reports/{report}/action', [ReportController::class, 'action'])->name('reports.action');

       });


       Route::post('/posts/record-view', [PostController::class, 'recordView'])->middleware(["auth" , "checkBanned"]);



    //    Middleware================================================================================
    //    Middleware================================================================================
    //    Middleware================================================================================


    Route::middleware(["auth" , "checkBanned"])->group(function () {

        Route::get('/nova', function(){
            return view('nova');
        })->name("nova.assistant");
    });





        

       Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
       Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);



        require __DIR__ . '/auth.php';
    }

);
