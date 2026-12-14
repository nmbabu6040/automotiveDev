@extends('layouts.frontend')

@section('title', $blog->title)

@section('content')
    <!-- Page Banner -->
    <section class="pagebanner blogBanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>Our Blog</h4>

                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li><a href="{{ route('blog') }}">Our Blog</a> <span>/</span></li>
                            <li>{{ $blog->title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="blogList">
        <div class="container">
            <div class="row">

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="leftSide">

                        <!-- Recent Posts -->
                        <div class="recentPost mb-4" data-aos="fade-right" data-aos-duration="1500">
                            <h4>Recent post</h4>

                            @forelse($recentPosts as $post)
                                <div class="postList d-flex gap-2 mb-3">
                                    <div class="postImg">
                                        <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('frontend/images/blog-thumb-1.jpg') }}"
                                            alt="{{ $post->title }}" class="img-fluid">
                                    </div>

                                    <div class="postCont">
                                        <h5>
                                            <a href="{{ route('blog.details', $post->slug) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h5>
                                        <p>{{ Str::limit(strip_tags($post->content), 40) }}</p>
                                    </div>
                                </div>
                            @empty
                                <p>No recent posts available.</p>
                            @endforelse
                        </div>

                        <!-- Search -->
                        <div class="serchPart mb-4" data-aos="fade-right" data-aos-duration="1700">
                            <h4>Search</h4>

                            <form action="{{ route('blog') }}" method="GET">
                                <input type="search" name="search" value="{{ request('search') }}"
                                    placeholder="search for.." class="border">
                                <button type="submit" class="btn btn-danger">Search</button>
                            </form>
                        </div>

                        <!-- Archives -->
                        <div class="archivePart mb-4" data-aos="fade-right" data-aos-duration="1900">
                            <h4>Archive</h4>

                            <ul>
                                @forelse($archives as $archive)
                                    <li>
                                        <i class="fas fa-dot-circle me-1"></i>
                                        <a
                                            href="{{ route('blog', ['month' => $archive->month, 'year' => $archive->year]) }}">
                                            {{ \Carbon\Carbon::createFromDate($archive->year, $archive->month, 1)->format('F Y') }}
                                            ({{ $archive->total }})
                                        </a>
                                    </li>
                                @empty
                                    <li>No archives available.</li>
                                @endforelse
                            </ul>
                        </div>

                        <!-- Categories -->
                        <div class="archivePart mb-4" data-aos="fade-right" data-aos-duration="2100">
                            <h4>Categories</h4>

                            <ul>
                                @forelse($categories as $category)
                                    <li>
                                        <i class="fas fa-dot-circle me-1"></i>
                                        <a href="{{ route('blog', ['category' => $category->slug]) }}">
                                            {{ $category->name }}
                                            ({{ $category->blogs_count }})
                                        </a>
                                    </li>
                                @empty
                                    <li>No categories available.</li>
                                @endforelse
                            </ul>
                        </div>

                        <!-- Popular Tags -->
                        <div class="archivePart mb-4" data-aos="fade-right" data-aos-duration="2200">
                            <h4>Popular Tags</h4>

                            <ul>
                                @forelse($tags as $tag)
                                    <li>
                                        <i class="fas fa-tag me-1"></i>
                                        <a href="{{ route('blog', ['tag' => $tag->slug]) }}">
                                            {{ $tag->name }} ({{ $tag->blogs_count }})
                                        </a>
                                    </li>
                                @empty
                                    <li>No tags available.</li>
                                @endforelse
                            </ul>
                        </div>

                        <!-- Meta -->
                        <div class="archivePart mb-4" data-aos="fade-right" data-aos-duration="2300">
                            <h4>Meta</h4>
                            <ul>
                                @guest
                                    <li>
                                        <i class="fas fa-dot-circle me-1"></i>
                                        <a href="{{ route('login') }}">Login</a>
                                    </li>
                                @else
                                    @can('dashboard.view')
                                        <li>
                                            <i class="fas fa-dot-circle me-1"></i>
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                    @else
                                        <li>
                                            <i class="fas fa-dot-circle me-1"></i>
                                            <a href="{{ route('account.dashboard') }}">My Account</a>
                                        </li>
                                    @endcan
                                @endguest
                                <li><i class="fas fa-dot-circle me-1"></i><a href="{{ route('blog') }}">Our Blog</a></li>
                            </ul>
                        </div>

                        <!-- Why Choose Us -->
                        <div class="chossPart mb-4" data-aos="fade-right" data-aos-duration="1500">
                            <h4>Why Choose us?</h4>

                            <ul>
                                @forelse($whyChooses as $item)
                                    <li>
                                        <span><i class="fas fa-caret-right"></i></span>
                                        {{ $item->title }}

                                        @if ($item->description)
                                            <small class="d-block ms-3">{{ $item->description }}</small>
                                        @endif
                                    </li>
                                @empty
                                    <li>No information available.</li>
                                @endforelse
                            </ul>
                        </div>


                        <!-- Testimonial -->
                        <div class="testimonial mb-4" data-aos="fade-up" data-aos-duration="2000">
                            <h4>Testimonial</h4>

                            <div class="testSliderBox">
                                <div class="testSlider">

                                    @forelse($testimonials as $testimonial)
                                        <div class="sliderItem">

                                            @if ($testimonial->image)
                                                <div class="testimonialImg mb-3">
                                                    <img src="{{ asset('storage/' . $testimonial->image) }}"
                                                        alt="{{ $testimonial->name }}" class="img-fluid"
                                                        style="width:80px;height:80px;object-fit:cover;border-radius:50%;">
                                                </div>
                                            @endif

                                            <p>
                                                <span><i class="fas fa-quote-left"></i></span>
                                                {{ $testimonial->message }}
                                                <span><i class="fas fa-quote-right"></i></span>
                                            </p>

                                            <h5>{{ $testimonial->name }}</h5>

                                            @if ($testimonial->designation)
                                                <small>{{ $testimonial->designation }}</small>
                                            @endif

                                        </div>
                                    @empty
                                        <div class="sliderItem">
                                            <p>No testimonials available.</p>
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Blog Details -->
                <div class="col-lg-8">
                    <div class="singlePostDetails">

                        <div class="blogItem mb-5" data-aos="fade-left" data-aos-duration="1500">

                            <!-- Heading -->
                            <div class="headingPart mb-4">
                                <h2 class="text-danger">{{ $blog->title }}</h2>

                                @if ($blog->subtitle)
                                    <h5>{{ $blog->subtitle }}</h5>
                                @endif
                            </div>

                            <!-- Post Information -->
                            <div class="postMange d-flex justify-content-between flex-wrap gap-2 mb-4">
                                <span>
                                    <i class="far fa-calendar-alt me-2"></i>
                                    {{ $blog->published_at?->format('F d, Y') ?? $blog->created_at->format('F d, Y') }}
                                </span>

                                @if ($blog->blogCategory)
                                    <span>
                                        <i class="far fa-folder-open me-2"></i>
                                        <a href="{{ route('blog', ['category' => $blog->blogCategory->slug]) }}">
                                            {{ $blog->blogCategory->name }}
                                        </a>
                                    </span>
                                @endif

                                <span>
                                    <i class="fas fa-user me-1"></i>
                                    Posted by {{ $blog->author ?? 'Admin' }}
                                </span>

                                <span>
                                    <i class="far fa-comments me-1"></i>
                                    {{ $blog->approved_comments_count }} Comments
                                </span>
                            </div>

                            <!-- Blog Content -->
                            <div class="blogListBox">

                                @if ($blog->image)
                                    <div class="blogImage mb-4">
                                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                            class="img-fluid w-100">
                                    </div>
                                @endif

                                <div class="blogContent">
                                    {!! $blog->content !!}
                                </div>

                            </div>

                            <!-- Social Share -->
                            <div
                                class="blogSharePart d-flex justify-content-between align-items-end flex-wrap py-4 mb-5 border-bottom">

                                @php
                                    $shareUrl = urlencode(url()->current());
                                    $shareTitle = urlencode($blog->title);
                                @endphp

                                <div class="shareLik">
                                    <h5><strong>Share:</strong></h5>

                                    <ul class="d-flex gap-2">
                                        <li>
                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                                                target="_blank" rel="noopener">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                                                target="_blank" rel="noopener">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                                                target="_blank" rel="noopener">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="javascript:void(0)" onclick="copyBlogLink()">
                                                <i class="fas fa-link"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                @if ($blog->blogTags->isNotEmpty())
                                    <div class="tag">
                                        <span><i class="fas fa-tags"></i></span>

                                        @foreach ($blog->blogTags as $tag)
                                            <a href="{{ route('blog', ['tag' => $tag->slug]) }}">
                                                {{ $tag->name }}{{ !$loop->last ? ',' : '' }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Comments -->
                            <div class="commentsbOx">
                                <h4>
                                    <span>{{ $blog->approved_comments_count }}</span> Comments
                                </h4>

                                <div class="commentslist my-4">
                                    @forelse($blog->approvedComments as $comment)
                                        <div class="commentItem mb-3 pb-3 border-bottom d-flex gap-2">

                                            <div class="commentImage">
                                                <img src="{{ asset('frontend/images/blog-thumb-1.jpg') }}"
                                                    alt="{{ $comment->name }}" class="img-fluid">
                                            </div>

                                            <div class="commentContent w-100">
                                                <div class="reply d-flex justify-content-between">
                                                    <span>
                                                        <strong>{{ $comment->name }}</strong>
                                                        <span>|</span>
                                                        {{ $comment->created_at->format('F d, Y \a\t h:ia') }}
                                                    </span>
                                                </div>

                                                <p>{{ $comment->comment }}</p>
                                            </div>
                                        </div>
                                    @empty
                                        <p>No comments yet. Be the first to comment.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Leave Comment -->
                            <div class="leaveComment">

                                @if (session('comment_success'))
                                    <div class="alert alert-success alert-dismissible fade show">
                                        {{ session('comment_success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <h4>Leave Comment</h4>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('blog.comments.store', $blog->slug) }}" method="POST">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <input type="text" name="name" value="{{ old('name') }}"
                                                placeholder="Name (Required)"
                                                class="form-control @error('name') is-invalid @enderror" required>
                                            @error('name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <input type="email" name="email" value="{{ old('email') }}"
                                                placeholder="Email (Required)"
                                                class="form-control @error('email') is-invalid @enderror" required>
                                            @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <input type="url" name="website" value="{{ old('website') }}"
                                                placeholder="Website"
                                                class="form-control @error('website') is-invalid @enderror">
                                            @error('website')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-4">
                                            <textarea name="comment" rows="5" placeholder="Comment"
                                                class="form-control @error('comment') is-invalid @enderror" required>{{ old('comment') }}</textarea>
                                            @error('comment')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-danger">
                                                Submit Comment
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function copyBlogLink() {
            navigator.clipboard.writeText(window.location.href)
                .then(function() {
                    alert('Blog link copied successfully!');
                })
                .catch(function() {
                    alert('Unable to copy link.');
                });
        }
    </script>
@endpush
