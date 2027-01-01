@props(['status'])

<span {{ $attributes->class([
    'badge',
    'badge-yellow' => $status === 'pending',
    'badge-green' => in_array($status, ['approved', 'accepted'], true),
    'badge-red' => $status === 'rejected',
]) }}>{{ __(['pending' => 'Pending', 'approved' => 'Approved', 'accepted' => 'Accepted', 'rejected' => 'Rejected'][$status] ?? $status) }}</span>
