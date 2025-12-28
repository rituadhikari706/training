@extends('backend.layout')

@section('title')
category list
@endsection

@section('style')

@endsection


@section('content')
<div class="table-responsive">
   <table class="table table-bordered table-striped">
<thead>
<tr>
   <th>sn</th>
   <th>Name</th>
   <th>Thumbnail</th>
   <th>Categories</th>
   <th>Products</th>
   <th>Action</th>
</tr>
</thead>

<tbody>
   @foreach ($categories as $value)
   
 
<tr>
   <td>{{ $loop->index+1 }}</td>
   <td>{{ $value->name }}</td>
   <td>
      @if($value->thumbnail)
      <img src="{{ asset($value->thumbnail) }}" alt="asfsdfds" style="max-width:100px;" /> 
      @endif
   </td>
   <td>{{ count($value->subCategories) }}</td>
   <td>{{ count($value->products) }}</td>
   
   <td>
     <a href="{{ route('categoryEdit',['id'=>$value->id]) }}" class="btn btn-success btn-sm"> Edit</a>
      <a href="{{ route('deleteCategory',['id'=>$value->id]) }}" class="btn btn-danger btn-sm"> Delete</a> </td>
</tr>
  @endforeach
</tbody>
   </table>
</div>
@endsection

@section('script')

@endsection