<div class="managementProfile mb-4">

    <div class="manageImage mb-4">
        <img src="{{ $member->image ? asset('storage/' . $member->image) : asset('frontend/images/no-image.png') }}"
            alt="{{ $member->name }}" class="img-fluid w-100" />
    </div>

    <div class="authorDetails border-bottom mb-4">
        <h4>{{ $member->name }}</h4>
        <h5>{{ $member->designation }}</h5>
    </div>

    <div class="manageContent mb-2 border-bottom pb-3">
        @if ($member->description)
            <p>{!! $member->description !!}</p>
        @endif

        @if ($member->office_phone)
            <p>
                <i class="fas fa-phone-alt me-1"></i>
                {{ $member->office_phone }}
            </p>
        @endif

        @if ($member->mobile)
            <p>
                <i class="fas fa-mobile-alt me-1"></i>
                {{ $member->mobile }}
            </p>
        @endif

        @if ($member->email)
            <p>
                <i class="fas fa-envelope me-1"></i>
                {{ $member->email }}
            </p>
        @endif
    </div>

    <div class="manageSocail">
        <ul class="d-flex gap-2">
            @if ($member->facebook)
                <li>
                    <a href="{{ $member->facebook }}" target="_blank" class="socialBtn">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                </li>
            @endif

            @if ($member->linkedin)
                <li>
                    <a href="{{ $member->linkedin }}" target="_blank" class="socialBtn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </li>
            @endif

            @if ($member->instagram)
                <li>
                    <a href="{{ $member->instagram }}" target="_blank" class="socialBtn">
                        <i class="fab fa-instagram"></i>
                    </a>
                </li>
            @endif

            @if ($member->pinterest)
                <li>
                    <a href="{{ $member->pinterest }}" target="_blank" class="socialBtn">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                </li>
            @endif
        </ul>
    </div>

</div>
