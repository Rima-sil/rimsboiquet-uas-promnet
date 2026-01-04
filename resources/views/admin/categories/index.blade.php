@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Kelola Kategori</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if(count($categories) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>
                                        @if($category->gambar_kategori)
                                            <img src="{{ asset('storage/' . $category->gambar_kategori) }}" width="60" class="rounded">
                                        @else
                                            <div style="width:60px;height:60px;background:#FFD1DC;" class="rounded"></div>
                                        @endif
                                    </td>
                                    <td>{{ $category->nama_kategori }}</td>
                                    <td>{{ Str::limit($category->deskripsi_kategori, 50) }}</td>
                                    <td>
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus kategori ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $categories->links() }}
            @else
                <p class="text-center text-muted">Belum ada kategori</p>
            @endif
        </div>
    </div>
@endsection