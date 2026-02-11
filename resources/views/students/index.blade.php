@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')

    @include('partials.message')

    <x-alert-card type="info">
        This is the student dashboard. Use this page to view student status.
    </x-alert-card>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">Students</h5>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr class="{{ !$student['active'] ? 'table-secondary' : '' }}">
                            <td>{{ $student['name'] }}</td>
                            <td>
                                @if ($student['active'])
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <!-- Bonus: Delete button (non-functional placeholder) -->
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
