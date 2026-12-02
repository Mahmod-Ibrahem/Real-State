<template>
    <!-- Public bundle: Tailwind only, Bootstrap-collision safe (FRONTEND.md) -->
    <section class="rounded-xl border-[1px] border-slate-200 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.08)]"
             aria-labelledby="compound-panel-title">
        <h5 id="compound-panel-title" class="m-0 text-xs font-semibold uppercase tracking-wider text-slate-400">Part of</h5>
        <div class="mt-[12px] flex items-center gap-[12px]">
            <img v-if="compound.image" :src="compound.image" :alt="compound.name"
                 class="h-14 w-20 shrink-0 rounded-md object-cover"/>
            <div class="min-w-0">
                <Link :href="route('compounds.show', compound.slug)"
                      class="block truncate text-base font-semibold text-slate-900 no-underline transition-colors hover:text-sky-500">
                    {{ compound.name }}
                </Link>
                <span v-if="compound.developer" class="mt-1 block truncate text-xs text-slate-500">
                    by
                    <Link :href="route('developers.show', compound.developer.slug)"
                          class="text-slate-500 no-underline transition-colors hover:text-sky-500">{{ compound.developer.name }}</Link>
                </span>
            </div>
        </div>
        <Link :href="route('compounds.show', compound.slug)"
              class="mt-[16px] inline-flex h-10 w-full items-center justify-center rounded-lg border-[1px] border-slate-300 text-sm font-medium text-slate-700 no-underline transition-colors hover:bg-slate-50">
            View compound
        </Link>
    </section>
</template>

<script setup>
import {Link} from '@inertiajs/vue3';

defineProps({
    // Public CompoundSummaryResource: slug, name, image, developer {slug, name, logo}
    compound: {type: Object, required: true},
});
</script>
