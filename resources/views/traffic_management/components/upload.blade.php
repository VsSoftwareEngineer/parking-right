<h5>Upload Traffic Excel</h5>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('auth.traffic.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="input-group mb-3 mt-3">
        <input type="file" name="file" class="form-control" required>
        <button class="btn btn-primary px-3" type="submit">Upload Excel</button>
    </div>
</form>
