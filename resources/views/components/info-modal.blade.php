@props(['id', 'title', 'eyebrow', 'actionHref', 'actionLabel'])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><div><span class="section-kicker">{{ $eyebrow }}</span><h2 class="modal-title" id="{{ $id }}Title">{{ $title }}</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">{{ $slot }}</div>
        <div class="modal-footer"><a class="btn btn-dark" href="{{ $actionHref }}">{{ $actionLabel }} ↗</a></div>
    </div></div>
</div>
