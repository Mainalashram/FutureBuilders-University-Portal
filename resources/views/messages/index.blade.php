<x-layout :title="__('site.messages.title')">
    <div class="container text-page">
        <h1 class="text-center">{{ __('site.messages.title') }}</h1>

        @forelse ($messages as $message)
            <article @class(['card', 'message', 'message-new' => ! $message->read_at])>
                <header>
                    <h2 dir="auto">{{ $message->subject }}</h2>
                    @unless ($message->read_at)
                        <span class="status status-open">{{ __('site.messages.new') }}</span>
                    @endunless
                </header>
                <p class="date"><bdi>{{ $message->name }}</bdi> · <bdi>{{ $message->email }}</bdi> · <bdi><time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d.m.Y H:i') }}</time></bdi></p>
                <p class="typed" dir="auto">{{ $message->body }}</p>
                <div class="buttons">
                    <a class="btn btn-warning btn-sm" href="mailto:{{ rawurlencode($message->email) }}?subject={{ rawurlencode('Re: '.$message->subject) }}">{{ __('site.messages.answer') }}</a>
                    <form action="{{ route('messages.update', $message) }}" method="post">
                        @csrf
                        @method('patch')
                        <button class="btn btn-outline-primary btn-sm" type="submit">{{ __($message->read_at ? 'site.messages.mark_new' : 'site.messages.mark_read') }}</button>
                    </form>
                    <form action="{{ route('messages.destroy', $message) }}" method="post" data-confirm="{{ __('site.messages.delete_question') }}">
                        @csrf
                        @method('delete')
                        <button class="btn btn-outline-danger btn-sm" type="submit">{{ __('site.form.delete') }}</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="empty">{{ __('site.messages.empty') }}</p>
        @endforelse

        {{ $messages->links() }}
    </div>
</x-layout>
