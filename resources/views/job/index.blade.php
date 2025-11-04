<div>
    <h2>Hello From Job Page</h2>

    <div>
        @foreach ($jobs as $job)
            <p>{{ $job["title"] }} => {{ $job["salary"] }}</p>
        @endforeach
    </div>
</div>
