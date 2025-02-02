<x-app-layout>
    <x-slot name="header">
        <h2 class=" bg-dark font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            create new Drive
        </h2>
    </x-slot>



<div class="container col-md-6">
<div class="relative overflow-x-auto">
@if (Session::has("done"))
<div class="alert alert-success">
    <h1>{{Session::get("done")}}</h1>
</div>
@endif
<!-- /resources/views/post/create.blade.php -->



<!-- Create Post Form -->

    <form action="{{route('drives.update',$drives->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="" class="form-group my-2 text-light">Title</label>
            <input value="{{$drives->title}}"  class="form-control  @error('title')
is-invalid
            @enderror text-light" name="title" type="text">
            @error('title')
<span class="text-danger"> {{$message}}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="" class="form-group my-2 text-light">drive</label>
            <input value="{{$drives->drive}}"  class="form-control  @error('drive')
is-invalid
            @enderror text-light" name="drive" type="text">
            @error('drive')
<span class="text-danger"> {{$message}}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="" class="form-group  my-2 text-light">Description</label>
            <input value="{{$drives->description}}" class="form-control @error('description')
is-invalid
            @enderror text-light" name="description" type="text">
            @error('description')
<span class="text-danger"> {{$message}}</span>
            @enderror
        </div>
<br>
        <div class="form-group">

            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="large_size">your file:{{$drives->file}}</label>
            <input class="block w-full text-lg text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" id="large_size" type="file" name="file" value="{{$drives->file}}">
        </div>
 <br>

            <label for="countries" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select an category</label>
            <select id="countries" name="Category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
              <option selected>Choose a category</option>
                @foreach ($categoreis as $item)
                    @if ($drives->caregoryTitle == $item->title)
                        <option selected class="text-white" value="{{ $item->id }}">{{ $item->title }} + 'Your Category'</option>
                    @endif
                    <option class="text-white" value="{{ $item->id }}">{{ $item->title }}</option>
                @endforeach

            </select>


          <div class="d-grid gap-2">
            <button class="btn btn-info my-4 " >update</button>

          </div>

    </form>

</div>
</div>


</x-app-layout>

{{-- ======================================= --}}


{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Create Categories
        </h2>
    </x-slot>
    <div class="container col-md-7 mt-3 bg-dark py-3">
        @if (Session::has('done'))
            <div class="alert alert-success">
                {{ session::get('done') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form class="row g-3" action="{{ route('drive.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="col-md-12">
                <label for="title" class="form-label text-light">Enter Title</label>
                <input type="text" id="title" name="title" class="form-control bg-dark text-white"
                    placeholder="Title">
            </div>
            <div class="col-md-12">
                <label for="description" class="form-label text-light">Enter Description</label>
                <input type="text" id="description" name="description" class="form-control bg-dark text-white"
                    placeholder="Description">
            </div>
            <div class="from-group mb-2 col-md-6 bg-dark">
                <select name="category_id" id="category_id" class="form-select bg-dark text-white custom-select">
                    <option class="text-white" value="" selected disabled>Select Category</option>
                    @foreach ($category as $item)
                        <option class="text-white" value="{{ $item->id }}">{{ $item->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6  bg-dark btn btn-secondary">
                <input type="file" id="File" name="file" class="form-control   bg-dark text-white  ">
            </div>

            <div class="text-center">
                <button type="submit" name="send" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form><!-- End No Labels Form -->
    </div>
</x-app-layout> --}}
