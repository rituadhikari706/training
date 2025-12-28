@extends('backend.layout')

@section('title')
category list
@endsection

@section('style')

@endsection


@section('content')
<div class="container">
    
   <form class="mx-auto p-4 shadow mt-4 rounded bg-white text-center"
    style="max-width:420px;" action="{{ route('addUpdateCategory') }}" method="post" enctype="multipart/form-data">
    @csrf
    <h4 class="mb-4">{{ isset($data)?'Update':'Upload' }} Details</h4>

    <!-- Name -->

    <div class="mb-3 text-start">
        <label class="form-label">Categories</label>

          <select name="category_id" id="category_id" class="form-control form-select">
            <option value="">Select Category</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ isset($data)?($category->id==$data->id?'selected':''):'' }}>{{ $category->name }}</option>
            
            @endforeach
          </select>
    </div>

    <div class="mb-3 text-start">
        <label class="form-label">sub category</label>
        <input type="text" name="name" value="{{ isset($data)?$data->name:'' }}" class="form-control" placeholder="Enter category">
    </div>

    <!-- Thumbnail -->
    <div class="mb-3 text-start">
        <label class="form-label">Thumbnail</label>
        <input type="file" name="thumbnail" class="form-control" accept="image/*">
    </div>
 <input type="hidden" name="id" value="{{ isset($data)?$data->id:'' }}">
    <button type="submit" class="btn btn-primary w-100">
        Submit
    </button>

</form>

</div>
@endsection

@section('script')

@endsection