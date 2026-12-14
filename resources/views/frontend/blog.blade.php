@extends('layouts.frontend')

@section('title', 'Blog')

@section('content')

    <!-- page banner part -->
    <section class="pagebanner blogBanner">
        <div class="pagebannerOverlay">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="bannerhead d-flex justify-content-between">
                            <div>
                                <h4>Our Blog</h4>

                            </div>

                            <ul class="d-flex justify-content-end align-items-end gap-1">
                                <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                                <li>Our Blog</li>
                            </ul>
                        </div>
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

                            @forelse($recentPosts as $recent)
                                <div class="postList d-flex gap-2 mb-3">
                                    <div class="postImg">
                                        <img src="{{ $recent->image ? asset('storage/' . $recent->image) : asset('frontend/images/blog-thumb-1.jpg') }}"
                                            alt="{{ $recent->title }}" class="img-fluid" />
                                    </div>

                                    <div class="postCont">
                                        <h5>
                                            <a href="{{ route('blog.details', $recent->slug) }}">
                                                {{ $recent->title }}
                                            </a>
                                        </h5>

                                        <p>{{ Str::limit(strip_tags($recent->content), 40) }}</p>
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
                                    placeholder="Search for.." class="border" />

                                <button type="submit" class="btn btn-danger">Search</button>
                            </form>
                        </div>

                        <!-- Archive -->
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

                                <li>
                                    <a href="{{ route('blog') }}">View all posts</a>
                                </li>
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

                                <li>
                                    <a href="{{ route('blog') }}">View all categories</a>
                                </li>
                            </ul>
                        </div>

                        <!-- Tags -->
                        <div class="archivePart mb-4" data-aos="fade-right" data-aos-duration="2200">
                            <h4>Popular Tags</h4>

                            <ul>
                                @forelse($tags as $tag)
                                    <li>
                                        <i class="fas fa-tag me-1"></i>
                                        <a href="{{ route('blog', ['tag' => $tag->slug]) }}">
                                            {{ $tag->name }}
                                            ({{ $tag->blogs_count }})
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
                                <li>
                                    <i class="fas fa-dot-circle me-1"></i>
                                    <a href="{{ route('blog') }}">Our Blog</a>
                                </li>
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

                <!-- Blog Listing -->
                <div class="col-lg-8">
                    <div class="singlePostDetails">

                        @forelse($blogs as $blog)
                            <div class="blogItem mb-5" data-aos="fade-left"
                                data-aos-duration="{{ 1500 + $loop->index * 200 }}">

                                <div class="headingPart mb-4">
                                    <h2 class="{{ $loop->first ? 'text-danger' : '' }}">
                                        {{ $blog->title }}
                                    </h2>

                                    @if ($blog->subtitle)
                                        <h5>{{ $blog->subtitle }}</h5>
                                    @endif
                                </div>

                                <div class="postMange d-flex justify-content-between mb-4 flex-wrap gap-2">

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
                                        Posted by {{ $blog->author ?: 'Admin' }}
                                    </span>

                                    <span>
                                        <i class="far fa-comments me-1"></i>
                                        {{ $blog->approved_comments_count }} Comments
                                    </span>

                                </div>

                                <div class="blogListBox mb-4">

                                    @if ($blog->image)
                                        <div class="blogImage">
                                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                                class="img-fluid" />
                                        </div>
                                    @endif

                                    <p>{{ Str::limit(strip_tags($blog->content), 500) }}</p>

                                    @if ($blog->blogTags->isNotEmpty())
                                        <div class="mb-3">
                                            @foreach ($blog->blogTags as $tag)
                                                <a href="{{ route('blog', ['tag' => $tag->slug]) }}"
                                                    class="badge bg-light text-dark border text-decoration-none me-1">
                                                    #{{ $tag->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif

                                    <a href="{{ route('blog.details', $blog->slug) }}">
                                        Read more ...
                                    </a>

                                </div>
                            </div>

                        @empty
                            <div class="alert alert-info">
                                @if (request()->hasAny(['search', 'category', 'tag', 'month', 'year']))
                                    No blog posts found matching your search.
                                @else
                                    No blog posts available at the moment.
                                @endif

                                <a href="{{ route('blog') }}" class="ms-2">View all posts</a>
                            </div>
                        @endforelse

                        <!-- Pagination -->
                        @if ($blogs->hasPages())
                            <div class="mt-4">
                                {{ $blogs->links() }}
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
