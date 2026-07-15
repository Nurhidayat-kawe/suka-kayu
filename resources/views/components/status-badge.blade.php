@props(['status'])

<span class="status-badge status-{{ $status }}">
    {{ \App\Models\Order::statusLabels()[$status] ?? $status }}
</span>
