@props(['status'])

<span class="status-pill" data-status="{{ $status }}">
    {{ __('messages.statuses.'.$status) }}
</span>
