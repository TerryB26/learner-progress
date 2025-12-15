@extends('layouts.app')

@section('title', 'Learner Progress Dashboard')

@section('content')
<div class="card">
    <div class="table-container">
        <div class="header-with-controls">
            <h2>All Learners</h2>

            <form method="GET" action="{{ route('dashboard.index') }}" class="filter-form" id="filterForm">
                <div class="form-controls">
                    <div class="form-group form-group-search">
                        <label for="search">Search:</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-input"
                            placeholder="Search by learner name..."
                            value="{{ $search ?? '' }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="course">Filter by Course:</label>
                        <select name="course" id="course" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ $courseFilter == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="sort">Sort by:</label>
                        <select name="sort" id="sort" class="form-select">
                            <option value="name" {{ $sortBy == 'name' ? 'selected' : '' }}>Name</option>
                            <option value="progress" {{ $sortBy == 'progress' ? 'selected' : '' }}>Progress</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="order">Order:</label>
                        <select name="order" id="order" class="form-select">
                            <option value="asc" {{ $sortOrder == 'asc' ? 'selected' : '' }}>Ascending</option>
                            <option value="desc" {{ $sortOrder == 'desc' ? 'selected' : '' }}>Descending</option>
                        </select>
                    </div>

                    @if($courseFilter || $sortBy != 'name' || $sortOrder != 'asc' || $search)
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">Remove All Filters</a>
                    </div>
                    @endif
                </div>
            </form>
        </div>

        <div class="results-info">
            @if($courseFilter)
                <p>Showing learners enrolled in: <strong>{{ $courses->firstWhere('id', $courseFilter)->name }}</strong></p>
            @endif
            @if($search)
                <p>Search: <strong>{{ $search }}</strong></p>
            @endif
            <p>Total learners: <strong>{{ $paginatedLearners->total() }}</strong> | Showing {{ $paginatedLearners->firstItem() ?? 0 }} - {{ $paginatedLearners->lastItem() ?? 0 }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Learner Name</th>
                    <th>Number of Courses</th>
                    <th>{{ $courseFilter ? 'Course Progress' : 'Average Progress' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paginatedLearners as $learner)
                <tr>
                    <td>
                        <a href="{{ route('dashboard.show', $learner['id']) }}">
                            {{ $learner['full_name'] }}
                        </a>
                    </td>
                    <td>{{ $learner['courses_count'] }}</td>
                    <td>
                        <div class="progress-bar-container">
                            <div class="progress-text">{{ number_format($learner['average_progress'], 2) }}%</div>
                            <div class="progress-bar" style="width: {{ $learner['average_progress'] }}%"></div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; padding: 30px;">
                        No learners found with the selected filters.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrapper">
            @if($paginatedLearners->hasPages())
            <div class="pagination">
                {{-- Previous Button --}}
                @if($paginatedLearners->onFirstPage())
                    <span class="pagination-btn disabled">Previous</span>
                @else
                    <a href="{{ $paginatedLearners->previousPageUrl() }}" class="pagination-btn">Previous</a>
                @endif

                {{-- Page Numbers --}}
                <span class="pagination-info">
                    Page {{ $paginatedLearners->currentPage() }} of {{ $paginatedLearners->lastPage() }}
                </span>

                {{-- Next Button --}}
                @if($paginatedLearners->hasMorePages())
                    <a href="{{ $paginatedLearners->nextPageUrl() }}" class="pagination-btn">Next</a>
                @else
                    <span class="pagination-btn disabled">Next</span>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    // Auto-submit form when filters change
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filterForm');
        const course = document.getElementById('course');
        const sort = document.getElementById('sort');
        const order = document.getElementById('order');
        const search = document.getElementById('search');

        let searchTimeout;

        // Submit on dropdown change
        course.addEventListener('change', function() {
            form.submit();
        });

        sort.addEventListener('change', function() {
            form.submit();
        });

        order.addEventListener('change', function() {
            form.submit();
        });

        // Submit on search with debounce (wait 500ms after user stops typing)
        search.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                form.submit();
            }, 500);
        });
    });
</script>
@endsection
