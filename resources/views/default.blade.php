<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>

    @if ($pageTitle == 'Profile')
        <div class="bg-light rounded-3 border p-4">
            <div class="d-flex align-items-center mb-3">
                <div class="bi-person-circle me-3 fs-1"></div>
                <h4 class="mb-0">My Profile</h4>
            </div>

            <hr>

            <div class="mb-3">
                <strong>Name:</strong>
                <p class="mb-0">{{ Auth::user()->name }}</p>
            </div>

            <div class="mb-3">
                <strong>Email:</strong>
                <p class="mb-0">{{ Auth::user()->email }}</p>
            </div>
        </div>
    @else
        <div class="d-flex align-items-center py-2 px-4 bg-light rounded-3 border">
            <div class="bi-house-fill me-3 fs-1"></div>
            <h4 class="mb-0">Well done! this is {{ $pageTitle }}.</h4>
        </div>
    @endif
</div>