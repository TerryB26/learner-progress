<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Learner;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $courseFilter = $request->input('course');
        $sortBy = $request->input('sort', 'name');
        $sortOrder = $request->input('order', 'asc');
        $search = $request->input('search');

        $query = Learner::with(['courses' => function ($query) {
            $query->orderBy('name');
        }]);

        if ($courseFilter) {
            $query->whereHas('courses', function ($q) use ($courseFilter) {
                $q->where('courses.id', $courseFilter);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                    ->orWhere('lastname', 'LIKE', "%{$search}%");
            });
        }

        $learners = $query->get()
            ->map(function ($learner) use ($courseFilter) {
                if ($courseFilter) {
                    $course = $learner->courses->firstWhere('id', $courseFilter);
                    $progress = $course ? $course->pivot->progress : 0;
                } else {
                    $progress = $learner->courses->avg('pivot.progress') ?? 0;
                }

                return [
                    'id' => $learner->id,
                    'full_name' => $learner->full_name,
                    'courses_count' => $learner->courses->count(),
                    'average_progress' => $progress,
                ];
            });

        if ($sortBy === 'progress') {
            $learners = $sortOrder === 'desc'
                ? $learners->sortByDesc('average_progress')
                : $learners->sortBy('average_progress');
        } else {
            $learners = $sortOrder === 'desc'
                ? $learners->sortByDesc('full_name')
                : $learners->sortBy('full_name');
        }

        $learners = $learners->values();

        $perPage = 10;
        $currentPage = $request->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;

        $paginatedLearners = new LengthAwarePaginator(
            $learners->slice($offset, $perPage)->values(),
            $learners->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $courses = Course::orderBy('name')->get();

        return view('dashboard.index', compact('paginatedLearners', 'courses', 'courseFilter', 'sortBy', 'sortOrder', 'search'));
    }

    public function show(Request $request, Learner $learner): View
    {
        $sortBy = $request->input('sort', 'name');
        $sortOrder = $request->input('order', 'asc');

        $learner->load(['courses' => function ($query) {
            $query->orderBy('name');
        }]);

        $courses = $learner->courses->map(function ($course) {
            return [
                'name' => $course->name,
                'progress' => $course->pivot->progress ?? 0,
            ];
        });

        if ($sortBy === 'progress') {
            $courses = $sortOrder === 'desc'
                ? $courses->sortByDesc('progress')
                : $courses->sortBy('progress');
        } else {
            $courses = $sortOrder === 'desc'
                ? $courses->sortByDesc('name')
                : $courses->sortBy('name');
        }

        $courses = $courses->values();

        $averageProgress = $courses->avg('progress');

        return view('dashboard.show', compact('learner', 'courses', 'averageProgress', 'sortBy', 'sortOrder'));
    }
}
