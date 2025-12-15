@extends('layouts.app')

@section('title', $learner->full_name . ' - Progress Details')

@section('content')
<a href="{{ route('dashboard.index') }}" class="back-link">← Back to Dashboard</a>

<div class="card">
    <div class="learner-info">
        <h2>{{ $learner->full_name }}</h2>
        <div class="learner-stats">
            <div class="stat">
                <span class="stat-label">Total Courses</span>
                <span class="stat-value">{{ $courses->count() }}</span>
            </div>
            <div class="stat">
                <span class="stat-label">Average Progress</span>
                <span class="stat-value">{{ number_format($averageProgress, 2) }}%</span>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="header-with-controls">
            <h2>Course Progress</h2>

            <form method="GET" action="{{ route('dashboard.show', $learner->id) }}" class="filter-form" id="sortForm">
                <div class="form-controls">
                    <div class="form-group">
                        <label for="sort">Sort by:</label>
                        <select name="sort" id="sort" class="form-select">
                            <option value="name" {{ $sortBy == 'name' ? 'selected' : '' }}>Course Name</option>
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

                    @if($sortBy != 'name' || $sortOrder != 'asc')
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <a href="{{ route('dashboard.show', $learner->id) }}" class="btn btn-secondary">Reset</a>
                    </div>
                    @endif
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    <td>{{ $course['name'] }}</td>
                    <td>
                        <div class="progress-bar-container">
                            <div class="progress-text">{{ number_format($course['progress'], 2) }}%</div>
                            <div class="progress-bar" style="width: {{ $course['progress'] }}%"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    // Auto-submit form when sort options change
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('sortForm');
        const sort = document.getElementById('sort');
        const order = document.getElementById('order');

        sort.addEventListener('change', function() {
            form.submit();
        });

        order.addEventListener('change', function() {
            form.submit();
        });
    });
</script>
@endsection
