<div>
    <form action="{{ $action }}" method ="POST"  enctype="multipart/form-data">
        @csrf
        @if($category)
        @method('PUT')
        <input type = "hidden" name="id" value="{{ $category->id }}">
        <div>
            <img src="{{ $category->image }}" alt="{{ $category->name }}"class="img-fluid">
        </div>
        
        @endif
        <div class="form-group my-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" class="form-control" name="category_name" id="category_name" class="form-label" value="{{$category->category_name ?? old('category->name') }}">
            @error('category_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group my-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" class="form-control" name="image" id="image" class="form-label">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div>
            <button typ="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>