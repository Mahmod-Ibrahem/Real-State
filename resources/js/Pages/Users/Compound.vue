<template>
    <!-- Public bundle: Tailwind only, Bootstrap-collision safe (FRONTEND.md) -->
    <Head>
        <title>{{ `${compound.name} – Compound on Qeima` }}</title>
        <meta name="description" :content="metaDescription">
    </Head>
    <navbar :navLight="'nav-left'"/>

    <main class="mx-auto w-full max-w-6xl px-[16px] pb-16 pt-[120px]">
        <header class="overflow-hidden rounded-xl border-[1px] border-slate-200 bg-white shadow-[0_1px_3px_rgba(15,23,42,0.08)]">
            <img :src="compound.image" :alt="compound.name" class="h-56 w-full object-cover md:h-80"/>
            <div class="flex flex-col items-start gap-[16px] p-6 sm:flex-row sm:items-center">
                <Link v-if="compound.developer?.logo" :href="route('developers.show', compound.developer.slug)" class="shrink-0">
                    <img :src="compound.developer.logo" :alt="compound.developer.name"
                         class="h-14 w-14 rounded-lg border-[1px] border-slate-200 bg-white object-contain"/>
                </Link>
                <div class="min-w-0">
                    <h1 class="m-0 text-2xl font-semibold text-slate-900">{{ compound.name }}</h1>
                    <span class="mt-1 flex flex-wrap items-center gap-x-2 text-sm text-slate-500">
                        <span v-if="compound.developer">
                            by
                            <Link :href="route('developers.show', compound.developer.slug)"
                                  class="font-medium text-slate-700 no-underline transition-colors hover:text-sky-500">{{ compound.developer.name }}</Link>
                        </span>
                        <span v-if="compound.developer && compound.location" aria-hidden="true">·</span>
                        <span v-if="compound.location" class="inline-flex items-center gap-1">
                            <MapPinIcon class="h-4 w-4 text-slate-400" aria-hidden="true"/>{{ compound.location }}
                        </span>
                    </span>
                </div>
            </div>
        </header>

        <dl v-if="stats.units" class="m-0 mt-[24px] grid gap-[12px] sm:grid-cols-3">
            <div v-for="stat in statCards" :key="stat.label"
                 class="rounded-xl border-[1px] border-slate-200 bg-white p-[16px] shadow-[0_1px_3px_rgba(15,23,42,0.08)]">
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ stat.label }}</dt>
                <dd class="m-0 mt-1 text-lg font-semibold text-slate-900">{{ stat.value }}</dd>
            </div>
        </dl>

        <div class="mt-[24px] grid gap-6 lg:grid-cols-3">
            <section class="rounded-xl border-[1px] border-slate-200 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.08)] lg:col-span-2"
                     aria-labelledby="compound-about-title">
                <h2 id="compound-about-title" class="m-0 text-lg font-semibold text-slate-900">About {{ compound.name }}</h2>
                <span class="mt-[12px] block whitespace-pre-line text-sm leading-6 text-slate-600">{{ compound.description }}</span>
            </section>

            <section v-if="amenityGroups.length"
                     class="rounded-xl border-[1px] border-slate-200 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.08)]"
                     aria-labelledby="compound-amenities-title">
                <h2 id="compound-amenities-title" class="m-0 text-lg font-semibold text-slate-900">Amenities</h2>
                <div v-for="[type, features] in amenityGroups" :key="type" class="mt-[16px]">
                    <h3 class="m-0 text-xs font-semibold uppercase tracking-wider text-slate-400">{{ type }}</h3>
                    <ul class="m-0 mt-2 flex list-none flex-wrap gap-1 p-0">
                        <li v-for="feature in features" :key="feature.id"
                            class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">
                            <CheckIcon class="h-3 w-3 text-sky-500" aria-hidden="true"/>{{ feature.name }}
                        </li>
                    </ul>
                </div>
            </section>
        </div>

        <ul v-if="compound.gallery?.length" class="m-0 mt-[24px] grid list-none grid-cols-2 gap-2 p-0 md:grid-cols-3"
            aria-label="Photos">
            <li v-for="(photo, index) in compound.gallery" :key="index">
                <img :src="photo" :alt="`${compound.name} photo ${index + 1}`" loading="lazy"
                     class="aspect-[4/3] w-full rounded-lg object-cover"/>
            </li>
        </ul>

        <h2 class="m-0 mt-[40px] text-lg font-semibold text-slate-900">Units in {{ compound.name }}</h2>
        <div v-if="properties.data.length" class="mt-[16px]">
            <featured :gridproperty="properties.data"/>
            <pagination :meta="properties.meta"/>
        </div>
        <p v-else class="m-0 mt-[16px] rounded-xl border-[1px] border-dashed border-slate-300 px-6 py-10 text-center text-sm text-slate-500">
            There are no units listed in {{ compound.name }} right now.
        </p>
    </main>

    <footers/>
    <backtotop/>
</template>

<script setup>
import {computed} from 'vue';
import {Head, Link} from '@inertiajs/vue3';
import {CheckIcon, MapPinIcon} from '@heroicons/vue/20/solid';
import navbar from '@/Components/Users/navbar/navbar.vue';
import featured from '@/Components/Users/featured-properties-two.vue';
import pagination from '@/Components/Users/pagination.vue';
import footers from '@/Components/Users/footer/footer.vue';
import backtotop from '@/Components/Users/back-to-top.vue';
import {formatNumber} from '@/Composables/useFormatters.js';

const props = defineProps({
    // Public CompoundResource: name, description, image, gallery, developer {slug, name, logo}, location
    compound: {type: Object, required: true},
    // Derived from the listed units: units, min_price, max_price, from_monthly
    stats: {type: Object, required: true},
    // Amenities grouped by feature type: {type: [{id, name}]}
    amenities: {type: [Object, Array], default: () => ({})},
    // Public PropertyResource collection (paginated)
    properties: {type: Object, required: true},
});

const amenityGroups = computed(() => Object.entries(props.amenities ?? {}));

const priceRange = computed(() => {
    const {min_price: min, max_price: max} = props.stats;
    return min === max ? `${formatNumber(min)} EGP` : `${formatNumber(min)} – ${formatNumber(max)} EGP`;
});

const statCards = computed(() => [
    {label: 'Units listed', value: formatNumber(props.stats.units)},
    {label: 'Price range', value: priceRange.value},
    {
        label: 'Installments',
        value: props.stats.from_monthly === null ? 'Cash only' : `From ${formatNumber(props.stats.from_monthly)} EGP / month`,
    },
]);

const metaDescription = computed(() => {
    const developer = props.compound.developer ? ` by ${props.compound.developer.name}` : '';
    const location = props.compound.location ? ` in ${props.compound.location}` : '';
    return `${props.compound.name}${developer}${location}: units for sale and rent, prices and payment plans on Qeima.`;
});
</script>
