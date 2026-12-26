<form method="POST" action="{{ $action }}" class="d-inline" onsubmit="return confirm(this.dataset.confirm)" data-confirm="{{ __('Are you sure you want to delete this record?') }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="{{ __('Delete') }}" title="{{ __('Delete') }}">
        <i class="bi bi-trash" aria-hidden="true"></i>
        <span class="visually-hidden">{{ __('Delete') }}</span>
    </button>
</form>
