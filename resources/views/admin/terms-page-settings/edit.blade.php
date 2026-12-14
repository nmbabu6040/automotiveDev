 @extends('layouts.admin')

 @section('title', 'Terms & Conditions Settings')

 @section('content')
     <div class="container-fluid">

         <div class="d-flex justify-content-between align-items-center mb-3">
             <h4>Terms & Conditions Settings</h4>
         </div>

         <div class="card">
             <div class="card-header">
                 <h5 class="mb-0">Manage Terms & Conditions Page</h5>
             </div>

             <div class="card-body">

                 <form action="{{ route('terms-page-settings.update') }}" method="POST">
                     @csrf
                     @method('PUT')

                     <h5 class="mb-3">Page Banner Settings</h5>

                     <div class="row">
                         <div class="col-md-6 mb-3">
                             <label class="form-label">Banner Title</label>
                             <input type="text" name="banner_title"
                                 class="form-control @error('banner_title') is-invalid @enderror"
                                 value="{{ old('banner_title', $termsPage->banner_title) }}">

                             @error('banner_title')
                                 <div class="invalid-feedback">{{ $message }}</div>
                             @enderror
                         </div>

                         <div class="col-md-6 mb-3">
                             <label class="form-label">Banner Description</label>
                             <input type="text" name="banner_description" class="form-control"
                                 value="{{ old('banner_description', $termsPage->banner_description) }}">
                         </div>
                     </div>

                     <hr>

                     <h5 class="mb-3">Page Content Settings</h5>

                     <div class="mb-3">
                         <label class="form-label">Page Heading</label>
                         <input type="text" name="page_title"
                             class="form-control @error('page_title') is-invalid @enderror"
                             value="{{ old('page_title', $termsPage->page_title) }}">

                         @error('page_title')
                             <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="mb-3">
                         <label class="form-label">Page Description</label>
                         <textarea name="page_description" class="form-control" rows="3">{{ old('page_description', $termsPage->page_description) }}</textarea>
                     </div>

                     <div class="mb-3">
                         <label class="form-label">Terms & Conditions Content</label>
                         <textarea name="content" class="form-control summernote">{{ old('content', $termsPage->content) }}</textarea>

                         @error('content')
                             <div class="text-danger small mt-1">{{ $message }}</div>
                         @enderror
                     </div>

                     <hr>

                     <div class="form-check form-switch mb-3">
                         <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                             {{ old('status', $termsPage->status) ? 'checked' : '' }}>

                         <label class="form-check-label" for="status">
                             Active
                         </label>
                     </div>

                     <div class="d-flex gap-2">
                         <button type="submit" class="btn btn-primary">
                             <i class="fas fa-save"></i> Update Page
                         </button>

                         <a href="{{ route('terms-page-settings.edit') }}" class="btn btn-secondary">
                             Cancel
                         </a>
                     </div>

                 </form>
             </div>
         </div>
     </div>
 @endsection
