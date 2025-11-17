 @extends('backend.layouts.admin')
 @section('title', 'Services - Edit')
 @section('content')
     <main>
         <div class="container-fluid">
             <h1 class="mt-4">Edit</h1>
             <ol class="breadcrumb mb-4">
                 <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                 <li class="breadcrumb-item active">Edit</li>
             </ol>
             <form action="{{ route('admin.services.update', $services->id) }}" method="POST" enctype="multipart/form-data">
                 @csrf
                 {{ method_field('PUT') }}
                 <div class="row">
                     <div class="table-responsive">
                         <div class="form-group col-md-6 mt-3">
                             <div class="mb-3">
                                 <label for="icon">
                                     <h4>Font Awesome Icon</h4>
                                 </label>
                                 <input type="text" class="form-control" id="icon" name="icon"
                                     value="{{ $services->icon }}">
                             </div>
                             <div class="mb-3">
                                 <label for="title">
                                     <h4>Title</h4>
                                 </label>
                                 <input type="text" class="form-control" id="title" name="title"
                                     value="{{ $services->title }}">
                             </div>
                             <div class="mb-3">
                                 <label for="description">
                                     <h4>Description</h4>
                                 </label>
                                 <textarea type="text" class="form-control" id="description" name="description" rows="3">{{ $services->description }}</textarea>
                             </div>
                         </div>
                          <input type="submit" name="submit" class="btn btn-primary" value="Update">
                     </div>
                 </div>
         </div>
         </form>
     </main>
 @endsection
