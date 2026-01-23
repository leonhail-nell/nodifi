<div class="p-6">
    <p class="text-sm text-gray-500 mb-3">
        Personal Access Token generated successfully. Please make sure you copy this token as it will not be accessible after closing this dialog.
    </p>
    <div class="gap-2">
        <div>
                <pre
                    id="token"
                    type="text"
                    readonly
                    class="w-full whitespace-pre-wrap break-all"
                >
{{$token}}
                </pre>
        </div>
        <button
            type="button"
            class="shrink-0 shadow rounded focus:outline-none ring-primary-200 dark:ring-gray-600 focus:ring bg-primary-500 hover:bg-primary-400 active:bg-primary-600 text-white dark:text-gray-800 inline-flex items-center font-bold px-4 h-9 text-sm"
            onclick="navigator.clipboard.writeText('{{ $token }}')"
        >
            Copy
        </button>
    </div>
</div>
