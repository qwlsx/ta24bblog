<!DOCTYPE html>
<html lang="et">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Bootstrapi esmane nupp Tailwindiga</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 px-6 py-12 text-slate-900">
        <main class="mx-auto max-w-2xl rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold">Bootstrapi esmane nupp Tailwindiga</h1>
            <p class="mt-3 text-base text-slate-600">
                Nupp on tehtud ainult Tailwindi utility-klassidega. Proovi hiirt, vajutust ja Tab-klahvi.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-md border border-[#0d6efd] bg-[#0d6efd] px-3 py-1.5 text-base leading-6 font-normal text-white transition-colors duration-150 hover:border-[#0a58ca] hover:bg-[#0b5ed7] active:border-[#0a53be] active:bg-[#0a58ca] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#3184fd]/50 disabled:pointer-events-none disabled:opacity-65"
                >
                    Esmane nupp
                </button>

                <button
                    type="button"
                    disabled
                    class="inline-flex items-center justify-center rounded-md border border-[#0d6efd] bg-[#0d6efd] px-3 py-1.5 text-base leading-6 font-normal text-white transition-colors duration-150 hover:border-[#0a58ca] hover:bg-[#0b5ed7] active:border-[#0a53be] active:bg-[#0a58ca] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#3184fd]/50 disabled:pointer-events-none disabled:opacity-65"
                >
                    Välja lülitatud nupp
                </button>
            </div>
        </main>
    </body>
</html>
