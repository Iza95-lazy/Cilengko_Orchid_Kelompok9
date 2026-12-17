<ol class="tracking-timeline">
    @forelse ($events as $event)
        <li class="tracking-step {{ $loop->first ? 'tracking-step--current' : '' }}">
            <span class="tracking-step__dot" aria-hidden="true"></span>
            <div class="tracking-step__body">
                <strong class="tracking-step__title">{{ $event->label() }}</strong>
                @if ($event->location)
                    <span class="tracking-step__location">{{ $event->location }}</span>
                @endif
                @if ($event->note)
                    <p class="tracking-step__note">{{ $event->note }}</p>
                @endif
                <time class="tracking-step__time">{{ $event->occurred_at->format('d M Y, H:i') }}</time>
            </div>
        </li>
    @empty
        <li class="tracking-empty">Belum ada informasi pengiriman untuk pesanan ini.</li>
    @endforelse
</ol>