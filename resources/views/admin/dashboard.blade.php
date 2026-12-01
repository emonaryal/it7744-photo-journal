<x-layout title="Administration">
    <section aria-labelledby="admin-heading">
        <h1 id="admin-heading" class="text-3xl font-bold">
            Administration
        </h1>

        <p class="mt-3 text-slate-600">
            Overview of Photo Journal accounts and published posts.
        </p>

        <dl class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <dt class="font-medium text-slate-600">
                    Users
                </dt>
                <dd class="mt-2 text-3xl font-bold">
                    {{ $userCount }}
                </dd>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <dt class="font-medium text-slate-600">
                    All posts
                </dt>
                <dd class="mt-2 text-3xl font-bold">
                    {{ $postCount }}
                </dd>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <dt class="font-medium text-slate-600">
                    Posts with photos
                </dt>
                <dd class="mt-2 text-3xl font-bold">
                    {{ $photoCount }}
                </dd>
            </div>
        </dl>
    </section>
</x-layout>