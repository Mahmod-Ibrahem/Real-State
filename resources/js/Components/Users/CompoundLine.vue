<template>
    <!-- Public bundle: Tailwind only, Bootstrap-collision safe (FRONTEND.md). The compound row on property cards. -->
    <Link :href="route('compounds.show', compound.slug)"
          class="mt-[8px] flex min-w-0 items-center gap-1 text-sm text-slate-600 no-underline transition-colors hover:text-sky-500">
        <BuildingOffice2Icon class="h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"/>
        <span class="truncate">
            <span class="font-medium">{{ compound.name }}</span>
            <template v-if="compound.developer"> · by {{ compound.developer.name }}</template>
        </span>
    </Link>
</template>

<script setup>
import {Link} from '@inertiajs/vue3';
import {BuildingOffice2Icon} from '@heroicons/vue/24/outline';

defineProps({
    // Public CompoundSummaryResource: slug, name, developer {name}
    compound: {type: Object, required: true},
});
</script>
