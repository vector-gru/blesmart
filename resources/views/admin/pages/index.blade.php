@extends('layouts.admin')

@section('title', 'Manage Pages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Pages</h2>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Page</th>
                    <th>Slug</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                <tr>
                    <td><strong>{{ $page->title }}</strong></td>
                    <td><code class="text-muted">{{ $page->slug }}</code></td>
                    <td>{{ $page->updated_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No pages found. Run <code>php artisan db:seed --class=SitePagesSeeder</code></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
