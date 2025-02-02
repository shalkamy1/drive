<x-app-layout>
    <x-slot name="header">
        <h2 class=" bg-dark font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{$drivecategory->title}}
        </h2>

    </x-slot>



<div class="container col-md-3 text-center">
<div class="relative overflow-x-auto">
@if (Session::has("done"))
<div class="alert alert-success">
    <h1>{{Session::get("done")}}</h1>
</div>
@endif
<!-- /resources/views/post/create.blade.php -->
<a href="{{Route('drives.index')}}" class="btn btn-info my-5  float-left">Back</a>

<div class="py-3">
    <div class="container col-8">
    <div class="card">
        @if ($drivecategory->file_ext=='PNG'|| $drivecategory->file_ext=='JPEG'||$drivecategory->file_ext=='JPG')
    <img class="img-top" width="200" src="{{asset("upload/$drivecategory->file")}}" alt="">
    @else

   <img src="{{asset('183832532-folder-with-electronic-document-vector-file-icon.jpg')}}" width='200' class="img-top">
    @endif
        <div class="card-body">
            <h3>Title:{{$drivecategory->title}}</h3>
            <br>
            <hr>
            <h3>description:{{$drivecategory->description}}</h3>
            <br>
            <hr>
            <h3>category_title:{{$drivecategory->categoryTitle}}</h3>
<hr>
<br>
<div class="row">
    <div class="col-6">
        <div class="d-grid">
            <a href="{{route('drives.download',$drivecategory->id)}}" class="btn btn-success">Download</a>
            <hr>
            @if(Auth::user()->id==$drivecategory->user_id)
                <br>
                <a href="{{route('drives.edit',$drivecategory->id)}}" class="btn btn-info">edit</a>
            @endif

        </div>

</div>
</div>
        </div>
    </div>

    </div>


</x-app-layout>

{{-- ======================================= --}}
{{--
<div class="card my-3">
    @if ($drivecategory->file_ext='png'||$drivecategory->file_ext='JPEG'||$drivecategory->file_ext='JPG')
    <img class="img-top" width="200" src="{{asset("upload/$drivecategory->file")}}" alt="">
    @else
    <i class="fa-thin fa-file"></i>
    @endi
    <div class="card-body">

      <h3>Title:{{$drivecategory->title}}</h3>
      <br>
      <hr>
      <h3>drive:{{$drivecategory->drive}}</h3>
      <br>
      <hr>
      <h3>description:{{$drivecategory->description}}</h3>
      <br>
      <hr>
      <h3>category_title:{{$drivecategory->caregoryTitle}}</h3>
    </div>
</div>

    </div>
</div>

</div>
</div>
</div> --}}
