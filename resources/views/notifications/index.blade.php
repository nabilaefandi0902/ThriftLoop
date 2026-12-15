@extends('layouts.thrift')

@section('title', 'Notifikasi - ThriftLoop')

@section('content')
<div class="card">
    <h2>Notifikasi</h2>
    <p>Kabar terbaru tentang lelang yang kamu ikuti atau buka.</p>

    @if (count($unreadIds) > 0)
        <form action="{{ route('notifications.read') }}" method="POST" style="margin: 12px 0;">
            @csrf
            <button type="submit" class="btn btn-secondary">Tandai semua sudah dibaca</button>
        </form>
    @endif

    @forelse ($notifications as $notification)
        <div style="border-top: 1px solid #e5e2da; padding: 14px 0; {{ in_array($notification->id, $unreadIds) ? 'font-weight: 600;' : '' }}">
            @if (in_array($notification->id, $unreadIds))
                <span class="badge">Baru</span>
            @endif
            {{ $notification->data['message'] ?? '' }}
            <div style="font-size: 13px; color: #777; font-weight: normal; margin-top: 4px;">
                {{ $notification->created_at->format('d M Y H:i') }}
                @if (! empty($notification->data['url']))
                    · <a href="{{ $notification->data['url'] }}">Lihat</a>
                @endif
            </div>
        </div>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
</div>
@endsection
