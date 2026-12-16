@props(['action'])

<form
    action="{{ $action }}"
    method="POST"
    class="inline"

    data-confirm="true"
    data-confirm-title="Delete Record?"
    data-confirm-message="Are you sure you want to delete this record? This action cannot be undone."
    data-confirm-action="Yes, Delete"
    data-confirm-variant="danger">

    @csrf

    @method('DELETE')

    <button
        type="submit"
        class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 cursor-pointer">

        Delete

    </button>

</form>