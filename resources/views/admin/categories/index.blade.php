@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('page_title', 'Product Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted small mb-0">Organize and manage fashion clothing categories (Men, Women, Kids, Accessories)</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm fw-semibold">
        <i class="fa-solid fa-plus me-1"></i> Add Category
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th style="width: 70px;">Image</th>
                        <th>Category Name</th>
                        <th>Code</th>
                        <th>Slug</th>
                        <th class="text-center">Total Products</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                @if($category->image)
                                    <img src="{{ $category->image }}" alt="{{ $category->category_name }}" class="rounded object-fit-cover" style="width: 48px; height: 48px;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $category->category_name }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 280px;">{{ $category->description ?? 'No description' }}</div>
                            </td>
                            <td><span class="badge bg-secondary font-monospace">{{ $category->category_code }}</span></td>
                            <td><span class="text-muted small">{{ $category->slug }}</span></td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill px-3">{{ $category->products_count }} items</span>
                            </td>
                            <td class="text-center">
                                @if($category->status == 1)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-light border text-primary me-1" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No categories created yet. Click "Add Category" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
