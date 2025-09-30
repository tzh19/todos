<h2 class="text-2xl font-bold text-gray-900 dark:text-white">
    {{ $title }}
</h2>

<div class="mb-5">
    <label for="large-input"
        class="block mb-2 text-sm font-medium @error('description') text-red-700 dark:text-red-500  @else text-gray-900 dark:text-white @enderror">What
        to do?</label>
    <input type="text" id="large-input" name="description" value="{{ old('description', $todo->description ?? '') }}"
        class="block w-full p-4 @error('description') bg-red-50 border border-red-500 text-red-900  focus:ring-red-500  dark:bg-gray-700 focus:border-red-500 dark:text-red-500 dark:placeholder-red-500 dark:border-red-500  @else  text-gray-900 border border-gray-300 bg-gray-50 @enderror rounded-lg  text-base focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">

    @error('description')
        <p class="mt-2 text-sm text-red-600 dark:text-red-500"><span class="font-medium">Oops!</span> Description can't
            empty!</p>
    @enderror
</div>

<input type="text" id="due_at" name="due_date"
    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
         focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5
         dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
         dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
    placeholder="Select date and time" value="{{ old('due_date', $todo->due_date ?? '') }}" />

@push('scripts')
    <script>
        flatpickr("#due_at", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
        });
    </script>
@endpush
