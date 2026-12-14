@extends('layouts.store')

@section('title', 'Chat demo — Muse Store')

@section('content')
    <main class="page-shell chat-page">
        <div class="page-heading">
            <p class="eyebrow">Muse Store · Bantuan produk</p>
            <h1>Ada yang ingin ditanyakan?</h1>
            <p>Tulis pertanyaan tentang model, warna, atau flat shoes yang kamu cari.</p>
        </div>

        <div class="chat-note" role="note">
            <strong>Chat simulasi:</strong> admin belum terhubung. Pesan hanya tersimpan di sesi browser ini dan tidak dikirim kepada admin.
        </div>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="chat-panel" aria-label="Simulasi chat Muse Store">
            <div class="chat-thread" aria-live="polite">
                <article class="chat-message chat-message-system">
                    <p>Hai! Sedang mencari flat shoes untuk acara atau penggunaan sehari-hari?</p>
                    <span>Muse Store · Simulasi</span>
                </article>
                @foreach ($messages as $message)
                    <article class="chat-message {{ $message['sender'] === 'visitor' ? 'chat-message-visitor' : 'chat-message-system' }}">
                        <p>{{ $message['message'] }}</p>
                        <span>
                            {{ $message['sender'] === 'visitor' ? 'Kamu' : 'Balasan otomatis · Simulasi' }}
                            · {{ $message['time'] }}
                        </span>
                    </article>
                @endforeach
            </div>

            <form class="chat-composer" action="{{ route('chat.send') }}" method="POST">
                @csrf
                <label class="sr-only" for="chat-message">Tulis pertanyaanmu</label>
                <textarea
                    id="chat-message"
                    name="message"
                    rows="2"
                    maxlength="1000"
                    placeholder="Tulis pertanyaan tentang produk..."
                    required
                >{{ old('message') }}</textarea>
                <button class="button button-dark" type="submit">
                    Kirim <span aria-hidden="true">↗</span>
                </button>
            </form>
        </section>
    </main>
@endsection
