@extends('layouts.subject-layout')

@section('page')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Subject Files</h5>
                </div>

                <div class="card-body">
                    @if (Auth::user()->is_teacher)
                    <div class="mb-3">
                        <form action="{{ route('subjects.files.store', $subject) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                            @csrf
                            <div class="input-group">
                                <input type="file" name="file" class="form-control">
                                <button type="submit" class="btn btn-primary">Upload</button>
                            </div>
                        </form>
                    </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subject->files as $file)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $file->name }}</td>
                                    <td>
                                        <a href="{{ route('files.download', ['file' => $file]) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-download mr-1"></i> Download</a>
                                        <form action="{{ route('subjects.files.destroy', [$subject, $file]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this file?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">No files uploaded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    // Handle the response from the upload form
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '{{ session('
        success ') }}',
        showConfirmButton: false,
        timer: 2500
    });
    @endif
</script>
@endsection