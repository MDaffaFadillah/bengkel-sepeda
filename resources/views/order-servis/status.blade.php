<span class="badge {{ $orderServis->status === \App\Enums\StatusOrderServis::Final ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $orderServis->status->name }}</span>
