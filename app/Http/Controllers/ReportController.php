<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{



    public function index()
    {
        return view('reports.dashboard');
    }



    public function show(Report $report)
    {
        $report->load([
            'reporter',
            'reportable' => function ($morph) {
                $morph->morphWith([
                    Post::class => ['images'],
                    Comment::class => ['user'],
                ]);
            }
        ]);

        return view('reports.show', compact('report'));
    }


    public function resolve(Report $report)
    {
        // حماية اضافية
        if($report->status !== 'pending') {
            return back()->with('error', 'Report already processed.');
        }

        $report->update([
            'status' => 'resolved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            $report->save(),
        ]);

        

        $report->delete();


        return redirect()->route('reports.show', $report)->with('success', 'Report resolved successfully.');
    }




    public function reject(Request $request, Report $report)
    {
        if($report->status !== 'pending') {
            return back()->with('error', 'Report already processed.');
        }

        $request->validate([

            'rejection_reason' => 'required|string|min:5|max:1000',
        ]);

        $report->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $request->rejection_reason,

        ]);

        return redirect()->route('reports.show', $report)->with('success', 'Report rejected.');
    }




    public function action(Request $request, Report $report)
{
    if($report->status !== 'pending') {
        return back()->with('error', 'Report already processed.');
    }

    $request->validate([
        'delete_content' => 'nullable|boolean',
        'ban_user'       => 'nullable|boolean',
    ]);

    $content = $report->reportable;

    if($request->boolean('ban_user') && $content) {
        
        // إذا كان البلاغ ضد مستخدم مباشرة (Profile Report)
        if ($report->reportable_type === 'App\Models\User') {
            $user = $content; 
        } 
        // إذا كان البلاغ ضد منشور أو تعليق (Content Report)
        else {
            $user = $content->user; 
        }

        if($user && $user->role !== 'admin') {
            // تحديث مباشر باستخدام الـ ID لضمان الحفظ
            \App\Models\User::where('id', $user->id)->update(['is_banned' => true]);
        }
    }

    // حذف المحتوى (فقط إذا كان التقرير ليس عن مستخدم، أو إذا أردت حذف حساب المستخدم)
    if($request->boolean('delete_content') && $content) {
        if ($report->reportable_type !== 'App\Models\User') {
            $content->delete();
        }
    }

    // تحديث حالة التقرير
    $report->update([
        'status' => 'resolved',
        'reviewed_by' => auth()->id(),
        'reviewed_at' => now(),
    ]);

    $report->delete();

    return redirect()->route('reports.show', $report)->with('success', 'Action applied successfully.');
   
}
   




    public function create(string $type, int $id)
    {
        $map = [
            'post'    => Post::class,
            'comment' => Comment::class,
            'user'    => User::class,
        ];

        abort_unless(isset($map[$type]), 404);

        $model = $map[$type]::findOrFail($id);

        // منع الإبلاغ عن نفسك
        if ($model instanceof \App\Models\User && $model->id === auth()->id()) {
            abort(403);
        }

        return view('reports.create', [
            'type'  => $type,
            'model' => $model,
        ]);
    }

    public function store(Request $request)

    {
        $request->validate([
            'reportable_type' => 'required|string',
            'reportable_id'   => 'required|integer',
            'reason'          => 'required|string|max:50',
            'details'         => 'nullable|string|max:500',
        ]);

        // منع التكرار
        $exists = Report::where('reporter_id', auth()->id())
            ->where('reportable_id', $request->reportable_id)
            ->where('reportable_type', $request->reportable_type)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'I have already reported'
            ], 422);
        }

        Report::create([
            'reporter_id'     => auth()->id(),
            'reportable_id'   => $request->reportable_id,
            'reportable_type' => $request->reportable_type,
            'reason'          => $request->reason,
            'details'         => $request->details,
        ]);

        return response()->json([
            'message' => 'The report was successfully sent'
        ]);
    }
}
