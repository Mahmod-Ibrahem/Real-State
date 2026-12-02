<template>
    <AuthenticatedLayout :title="`Edit ${compound.name}`">
        <CompoundForm v-bind="$props"/>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/Admin/AuthenticatedLayout.vue';
import CompoundForm from './CompoundForm.vue';

defineProps({
    developers: {type: Array, required: true},
    areas: {type: Array, required: true},
    features: {type: Array, required: true},
    compound: {type: Object, required: true},
    gallery: {type: Array, required: true},
});
</script>
