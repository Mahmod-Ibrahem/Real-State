<template>
    <!-- Public bundle: Tailwind only, Bootstrap-collision safe (FRONTEND.md) -->
    <Head>
        <title>{{ `${developer.name} – Developer on Qeima` }}</title>
        <meta name="description" :content="metaDescription">
    </Head>
    <navbar :navLight="'nav-left'"/>

    <main class="mx-auto w-full max-w-6xl px-[16px] pb-16 pt-[120px]">
        <header class="flex flex-col items-start gap-[16px] rounded-xl border-[1px] border-slate-200 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.08)] sm:flex-row sm:items-center">
            <img :src="developer.logo" :alt="developer.name"
                 class="h-20 w-20 shrink-0 rounded-xl border-[1px] border-slate-200 bg-white object-contain"/>
            <div class="min-w-0">
                <h1 class="m-0 text-2xl font-semibold text-slate-900">{{ developer.name }}</h1>
                <span class="mt-1 block text-sm text-slate-500">{{ summary }}</span>
            </div>
        </header>

        <section v-if="developer.description"
                 class="mt-[24px] rounded-xl border-[1px] border-slate-200 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.08)]"
                 aria-labelledby="developer-about-title">
            <h2 id="developer-about-title" class="m-0 text-lg font-semibold text-slate-900">About {{ developer.name }}</h2>
            <span class="mt-[12px] block whitespace-pre-line text-sm leading-6 text-slate-600">{{ developer.description }}</span>
        </section>

        <h2 class="m-0 mt-[40px] text-lg font-semibold text-slate-900">Compounds by {{ developer.name }}</h2>
        <ul v-if="compounds.data.length" class="m-0 mt-[16px] grid list-none gap-6 p-0 sm:grid-cols-2 lg:grid-cols-3">
            <li v-for="compound in compounds.data" :key="compound.slug">
                <Link :href="route('compounds.show', compound.slug)"
                      class="flex h-full flex-col overflow-hidden rounded-xl border-[1px] border-slate-200 bg-white text-slate-900 no-underline shadow-[0_1px_3px_rgba(15,23,42,0.08)] transition-colors hover:border-sky-300">
                    <img :src="compound.image" :alt="compound.name" loading="lazy" class="aspect-[4/3] w-full object-cover"/>
                    <span class="flex flex-1 flex-col p-[16px]">
                        <span class="text-base font-semibold text-slate-900">{{ compound.name }}</span>
                        <span v-if="compound.location" class="mt-1 inline-flex items-center gap-1 text-sm text-slate-500">
                            <MapPinIcon class="h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"/>{{ compound.location }}
                        </span>
                        <span v-if="compound.units" class="mt-[12px] flex flex-col gap-1 border-t-[1px] border-slate-100 pt-[12px] text-sm">
                            <span class="font-semibold text-slate-900">From {{ formatNumber(compound.min_price) }} EGP</span>
                            <span v-if="compound.from_monthly !== null" class="text-slate-600">
                                From {{ formatNumber(compound.from_monthly) }} EGP / month
                            </span>
                            <span class="text-slate-500">{{ unitsLabel(compound.units) }}</span>
                        </span>
                        <span v-else class="mt-[12px] border-t-[1px] border-slate-100 pt-[12px] text-sm text-slate-500">
                            No units listed yet
                        </span>
                    </span>
                </Link>
            </li>
        </ul>
        <p v-else class="m-0 mt-[16px] rounded-xl border-[1px] border-dashed border-slate-300 px-6 py-10 text-center text-sm text-slate-500">
            {{ developer.name }} has no compounds on Qeima yet.
        </p>
    </main>

    <footers/>
    <backtotop/>
</template>

<script setup>
import {computed} from 'vue';
import {Head, Link} from '@inertiajs/vue3';
import {MapPinIcon} from '@heroicons/vue/20/solid';
import navbar from '@/Components/Users/navbar/navbar.vue';
import footers from '@/Components/Users/footer/footer.vue';
import backtotop from '@/Components/Users/back-to-top.vue';
import {formatNumber} from '@/Composables/useFormatters.js';

const props = defineProps({
    // Public DeveloperResource: slug, name, logo, description
    developer: {type: Object, required: true},
    // DeveloperCompoundResource collection: slug, name, image, location, units, min_price, from_monthly
    compounds: {type: Object, required: true},
});

const unitsLabel = (count) => `${formatNumber(count)} ${count === 1 ? 'unit' : 'units'} listed`;

const totalUnits = computed(() => props.compounds.data.reduce((total, compound) => total + compound.units, 0));

const summary = computed(() => {
    const count = props.compounds.data.length;
    return `${count} ${count === 1 ? 'compound' : 'compounds'} · ${unitsLabel(totalUnits.value)}`;
});

const metaDescription = computed(() =>
    `${props.developer.name}: compounds, prices and payment plans for their units on Qeima.`);
</script>
