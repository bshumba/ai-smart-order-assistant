@props(['id', 'title', 'action'])

<dialog class="confirm-dialog" id="{{ $id }}" aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-description">
    <form method="dialog" class="panel-body">
        <span class="icon-tile danger-tile"><x-icon name="warning" /></span>
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        <div id="{{ $id }}-description">{{ $slot }}</div>
        <div class="dialog-actions">
            <x-button type="submit" variant="secondary" value="cancel" autofocus>Cancel</x-button>
            <x-button type="submit" variant="danger" value="confirm">{{ $action }}</x-button>
        </div>
    </form>
</dialog>
