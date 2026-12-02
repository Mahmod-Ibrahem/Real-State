<template>
    <FormCard :submit-label="compound ? 'Save changes' : 'Add compound'" :cancel-href="route('admin.compounds.index')"
              :processing="form.processing" @submit="save">
        <FormSection title="Basics" description="Who built it and where it is.">
            <TextField v-model="form.name" label="Name" placeholder="e.g. Palm Crescent" required class="sm:col-span-2"
                       :error="form.errors.name || form.errors.database"/>
            <SelectField v-model="form.developer_id" label="Developer" :options="developers" searchable
                         placeholder="Select a developer" search-placeholder="Search developers…"
                         empty-message="Add a developer first" required :error="form.errors.developer_id"/>
            <SelectField v-model="form.area_id" label="Area" :options="areas" searchable placeholder="Select an area"
                         search-placeholder="Search areas…" required :error="form.errors.area_id"/>
            <RichTextField v-model="form.description" label="Description" required class="sm:col-span-2"
                           placeholder="The community, its master plan and what makes it stand out"
                           :error="form.errors.description"/>
        </FormSection>

        <FormSection title="Amenities" description="Shared facilities, picked from the features list.">
            <SelectField v-model="form.feature_ids" label="Amenities" :options="features" multiple searchable
                         :max-chips="8" placeholder="Select amenities" search-placeholder="Search amenities…"
                         class="sm:col-span-2" :error="form.errors.feature_ids"/>
        </FormSection>

        <FormSection title="Media">
            <ImageField v-model="form.image" label="Cover image" :current-url="compound?.image ?? ''"
                        hint="The main photo on the compound page." :required="!compound"
                        :error="form.errors.image" class="sm:col-span-2"/>
            <GalleryField v-model="form.gallery_images" v-model:removed-ids="form.removed_image_ids" :saved="gallery"
                          :saving="form.processing" :progress="form.progress" :error="galleryError" class="sm:col-span-2"/>
        </FormSection>
    </FormCard>
</template>

<script setup>
import {computed} from 'vue';
import {useForm} from '@inertiajs/vue3';
import FormCard from '@/Components/Admin/ui/FormCard.vue';
import FormSection from '@/Components/Admin/ui/FormSection.vue';
import ImageField from '@/Components/Admin/ui/ImageField.vue';
import RichTextField from '@/Components/Admin/ui/RichTextField.vue';
import SelectField from '@/Components/Admin/ui/SelectField.vue';
import TextField from '@/Components/Admin/ui/TextField.vue';
import GalleryField from '@/Components/Dashboard/GalleryField.vue';
import {saveResource} from '@/Composables/useResourceForm.js';

const props = defineProps({
    developers: {type: Array, required: true},
    areas: {type: Array, required: true},
    features: {type: Array, required: true},
    // null when creating
    compound: {type: Object, default: null},
    gallery: {type: Array, default: () => []},
});

const form = useForm({
    name: props.compound?.name ?? '',
    developer_id: props.compound?.developer_id ?? '',
    area_id: props.compound?.area_id ?? '',
    description: props.compound?.description ?? '',
    feature_ids: props.compound?.feature_ids ?? [],
    image: null,
    gallery_images: [],
    removed_image_ids: [],
});

const galleryError = computed(() => form.errors.gallery_images
    ?? Object.entries(form.errors).find(([key]) => key.startsWith('gallery_images.'))?.[1] ?? '');

const save = () => saveResource(form, 'admin.compounds', 'compound', {id: props.compound?.id, multipart: true});
</script>
