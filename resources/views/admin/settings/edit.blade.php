@extends('layouts.admin')

@section('title', 'Website Settings')

@section('content')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Website Settings</h4>
                <p class="text-muted mb-0">Manage your website information and configurations.</p>
            </div>
            <div>
                <span class="badge bg-primary px-3 py-2">Settings</span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                {{-- General Settings --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-globe me-2 text-primary"></i>
                                General Settings
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Site Name</label>
                                <input type="text" name="site_name"
                                    class="form-control @error('site_name') is-invalid @enderror"
                                    value="{{ old('site_name', $settings->site_name ?? '') }}"
                                    placeholder="Enter site name">
                                @error('site_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Site Title</label>
                                <input type="text" name="site_title" class="form-control"
                                    value="{{ old('site_title', $settings->site_title ?? '') }}"
                                    placeholder="Enter site title">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Site Description</label>
                                <textarea name="site_description" rows="3" class="form-control" placeholder="Enter site description">{{ old('site_description', $settings->site_description ?? '') }}</textarea>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Site Keywords</label>
                                <textarea name="site_keywords" rows="2" class="form-control" placeholder="keyword 1, keyword 2, keyword 3">{{ old('site_keywords', $settings->site_keywords ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Logo Settings --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-image me-2 text-primary"></i>
                                Logo & Favicon
                            </h5>
                        </div>

                        <div class="card-body">

                            @php
                                $imageFields = [
                                    'header_logo' => 'Header Logo',
                                    'footer_logo' => 'Footer Logo',
                                    'site_favicon' => 'Site Favicon',
                                ];
                            @endphp

                            @foreach ($imageFields as $field => $label)
                                <div class="mb-4">
                                    <label class="form-label">{{ $label }}</label>

                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        @if (!empty($settings->$field))
                                            <img src="{{ asset('storage/' . $settings->$field) }}"
                                                id="preview_{{ $field }}"
                                                style="width:100px;height:65px;object-fit:contain;border:1px solid #ddd;padding:5px;border-radius:5px;">
                                        @else
                                            <img src="" id="preview_{{ $field }}"
                                                style="width:100px;height:65px;object-fit:contain;border:1px solid #ddd;padding:5px;border-radius:5px;display:none;">
                                        @endif

                                        <input type="file" name="{{ $field }}" class="form-control"
                                            accept="image/*" onchange="previewImage(this, 'preview_{{ $field }}')">
                                    </div>

                                    <small class="text-muted">Upload {{ strtolower($label) }} image.</small>

                                    @error($field)
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                {{-- Contact Settings --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-telephone me-2 text-primary"></i>
                                Contact Information
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="site_email" class="form-control"
                                    value="{{ old('site_email', $settings->site_email ?? '') }}"
                                    placeholder="example@domain.com">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="site_phone" class="form-control"
                                    value="{{ old('site_phone', $settings->site_phone ?? '') }}"
                                    placeholder="+8801XXXXXXXXX">
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Address</label>
                                <textarea name="site_address" rows="3" class="form-control" placeholder="Enter office address">{{ old('site_address', $settings->site_address ?? '') }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Social Media --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-share me-2 text-primary"></i>
                                Social Media Links
                            </h5>
                        </div>

                        <div class="card-body">

                            @php
                                $socialFields = [
                                    'facebook_url' => ['Facebook', 'facebook'],
                                    'twitter_url' => ['Twitter / X', 'twitter-x'],
                                    'instagram_url' => ['Instagram', 'instagram'],
                                    'linkedin_url' => ['LinkedIn', 'linkedin'],
                                    'youtube_url' => ['YouTube', 'youtube'],
                                ];
                            @endphp

                            @foreach ($socialFields as $field => $social)
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="bi bi-{{ $social[1] }} me-1"></i>
                                        {{ $social[0] }}
                                    </label>

                                    <input type="url" name="{{ $field }}" class="form-control"
                                        value="{{ old($field, $settings->$field ?? '') }}" placeholder="https://">
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                {{-- Footer Settings --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-layout-text-window me-2 text-primary"></i>
                                Footer Settings
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Footer Text</label>
                                <textarea name="footer_text" rows="4" class="form-control" placeholder="Enter footer description">{{ old('footer_text', $settings->footer_text ?? '') }}</textarea>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Copyright Text</label>
                                <textarea name="copyright_text" rows="2" class="form-control"
                                    placeholder="© 2026 Your Company. All Rights Reserved.">{{ old('copyright_text', $settings->copyright_text ?? '') }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Integrations --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-code-slash me-2 text-primary"></i>
                                Website Integrations
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Google Analytics Script</label>
                                <textarea name="google_analytics" rows="5" class="form-control"
                                    placeholder="Paste Google Analytics tracking script">{{ old('google_analytics', $settings->google_analytics ?? '') }}</textarea>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Google Maps Embed Code</label>
                                <textarea name="google_maps" rows="5" class="form-control" placeholder="Paste Google Maps iframe code">{{ old('google_maps', $settings->google_maps ?? '') }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- footer twettes --}}
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Footer Newsletter & Tweets</h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Newsletter Title</label>
                                <input type="text" name="footer_newsletter_title" class="form-control"
                                    value="{{ old('footer_newsletter_title', $settings->footer_newsletter_title) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Newsletter Description</label>
                                <textarea name="footer_newsletter_description" class="form-control" rows="3">{{ old('footer_newsletter_description', $settings->footer_newsletter_description) }}</textarea>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="form-label">Tweets Section Title</label>
                                <input type="text" name="footer_tweet_title" class="form-control"
                                    value="{{ old('footer_tweet_title', $settings->footer_tweet_title) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tweet One</label>
                                <textarea name="footer_tweet_one" class="form-control" rows="3">{{ old('footer_tweet_one', $settings->footer_tweet_one) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tweet Two</label>
                                <textarea name="footer_tweet_two" class="form-control" rows="3">{{ old('footer_tweet_two', $settings->footer_tweet_two) }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- SEO Settings --}}
                <div class="col-12 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-search me-2 text-primary"></i>
                                SEO Settings
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="seo_meta_title" class="form-control"
                                        value="{{ old('seo_meta_title', $settings->seo_meta_title ?? '') }}"
                                        placeholder="SEO meta title">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meta Author</label>
                                    <input type="text" name="seo_meta_author" class="form-control"
                                        value="{{ old('seo_meta_author', $settings->seo_meta_author ?? '') }}"
                                        placeholder="Author name">
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <textarea name="seo_meta_description" rows="3" class="form-control" placeholder="SEO meta description">{{ old('seo_meta_description', $settings->seo_meta_description ?? '') }}</textarea>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea name="seo_meta_keywords" rows="2" class="form-control" placeholder="keyword 1, keyword 2">{{ old('seo_meta_keywords', $settings->seo_meta_keywords ?? '') }}</textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meta Robots</label>
                                    <select name="seo_meta_robots" class="form-select">
                                        <option value="index, follow"
                                            {{ old('seo_meta_robots', $settings->seo_meta_robots ?? 'index, follow') == 'index, follow' ? 'selected' : '' }}>
                                            Index, Follow
                                        </option>
                                        <option value="noindex, follow"
                                            {{ old('seo_meta_robots', $settings->seo_meta_robots ?? '') == 'noindex, follow' ? 'selected' : '' }}>
                                            Noindex, Follow
                                        </option>
                                        <option value="noindex, nofollow"
                                            {{ old('seo_meta_robots', $settings->seo_meta_robots ?? '') == 'noindex, nofollow' ? 'selected' : '' }}>
                                            Noindex, Nofollow
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Canonical URL</label>
                                    <input type="url" name="seo_meta_canonical" class="form-control"
                                        value="{{ old('seo_meta_canonical', $settings->seo_meta_canonical ?? '') }}"
                                        placeholder="https://example.com">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">SEO Meta Image</label>

                                    @if (!empty($settings->seo_meta_image))
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $settings->seo_meta_image) }}"
                                                id="preview_seo_meta_image"
                                                style="width:150px;height:90px;object-fit:cover;border:1px solid #ddd;border-radius:5px;">
                                        </div>
                                    @else
                                        <img src="" id="preview_seo_meta_image"
                                            style="width:150px;height:90px;object-fit:cover;display:none;">
                                    @endif

                                    <input type="file" name="seo_meta_image" class="form-control" accept="image/*"
                                        onchange="previewImage(this, 'preview_seo_meta_image')">

                                    @error('seo_meta_image')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="col-12 mb-4">
                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-light border px-4">
                            Reset
                        </button>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-1"></i>
                            Update Settings
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
