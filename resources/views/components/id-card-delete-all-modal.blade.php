<div id="delete-all-id-cards-modal" class="hidden fixed inset-0 z-50 items-center justify-center px-4 py-6 overflow-y-auto">
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
        </div>
        <h3 class="font-semibold text-gray-900 text-lg">Delete ALL ID cards?</h3>
        <p class="text-sm text-gray-500 mt-1">
            This permanently removes every ID card and its photo. This can't be undone.
        </p>

        <form method="POST" action="{{ route('potpot.id-cards.destroy-all') }}" class="mt-4">
            @csrf
            @method('DELETE')

            <label class="block text-xs text-gray-500 mb-1">Type <span class="font-semibold text-gray-700">DELETE</span> to confirm</label>
            <input type="text" autocomplete="off"
                oninput="document.getElementById('delete-all-id-cards-btn').disabled = this.value.trim() !== 'DELETE'"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-center focus:outline-none focus:ring-2 focus:ring-red-600">

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('delete-all-id-cards-modal')"
                    class="flex-1 rounded-full border border-gray-300 text-gray-700 px-6 py-2.5 text-sm font-semibold hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button type="submit" id="delete-all-id-cards-btn" disabled onclick="showPageLoading()"
                    class="flex-1 rounded-full bg-red-600 text-white px-6 py-2.5 text-sm font-semibold hover:bg-red-700 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                    Delete All
                </button>
            </div>
        </form>
    </div>
</div>