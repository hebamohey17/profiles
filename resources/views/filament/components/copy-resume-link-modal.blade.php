<div
    x-data="{ url: {{ \Illuminate\Support\Js::from($url) }} }"
    class="space-y-3"
>
    <p class="text-sm text-gray-600 dark:text-gray-400">
        Share this link to view the resume via the API:
    </p>
    <p class="font-mono text-sm break-all rounded bg-gray-100 dark:bg-gray-800 px-2 py-2" x-text="url"></p>
    <button
        type="button"
        x-on:click="navigator.clipboard.writeText(url).then(() => $tooltip('Link copied!', { timeout: 2000 }))"
        class="inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition bg-primary-600 text-white hover:bg-primary-500 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
    >
        Copy link
    </button>
</div>
