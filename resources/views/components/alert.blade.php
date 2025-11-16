@props(['type' => 'success', 'message' => null])

<div class="flex items-center p-4 mb-4 text-sm text-white rounded-lg bg-{{ $type }}-600" role="alert" id="flash-alert">
    <span class="flex-1">{{ $message }}</span>
    <button type="button" class="ms-3 text-white bg-transparent hover:bg-{{ $type }}-700 rounded-lg p-1.5" data-dismiss-target="#flash-alert">
        <span class="sr-only">Close</span>
        ✕
    </button>
</div>
