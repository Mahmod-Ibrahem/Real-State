<template>
    <!-- Public bundle: Tailwind only, Bootstrap-collision safe (FRONTEND.md). The compound row on property cards. -->
    <span class="mt-[8px] flex min-w-0 items-center gap-1 text-sm text-slate-600">
        <BuildingOffice2Icon class="h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"/>
        <span class="truncate">
            <Link :href="route('compounds.show', compound.slug)"
                  class="font-medium text-slate-600 no-underline transition-colors hover:text-sky-500">{{ compound.name }}</Link>
            <template v-if="compound.developer">
                · by
                <Link :href="route('developers.show', compound.developer.slug)"
                      class="text-slate-600 no-underline transition-colors hover:text-sky-500">{{ compound.developer.name }}</Link>
            </template>
        </span>
    </span>
</template>

<script setup>
import {Link} from '@inertiajs/vue3';
import {BuildingOffice2Icon} from '@heroicons/vue/24/outline';

defineProps({
    // Public CompoundSummaryResource: slug, name, developer {slug, name}
    compound: {type: Object, required: true},
});
</script>
