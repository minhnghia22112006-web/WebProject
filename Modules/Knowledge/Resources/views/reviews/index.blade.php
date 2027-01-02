@extends('knowledge::layout')

@section('content')
<div class="line heading">
    <a href="{{ route('modules.knowledge.index') }}">← Bản nháp của tôi</a>
</div>
<div class="card">
    <h1>Bài chờ duyệt</h1>
    @forelse ($reviews as $review)
        <p>
            <span class="tag">Chờ duyệt v{{ $review->version->version_number }}</span>
            {{ $review->version->title }}
            <small>· gửi {{ \Illuminate\Support\Carbon::parse($review->submitted_at, 'UTC')->timezone(config('knowledge.drafts.timezone'))->format('d/m/Y H:i') }}</small>
        </p>
    @empty
        <p>Chưa có bài chờ duyệt.</p>
    @endforelse
</div>
@endsection
