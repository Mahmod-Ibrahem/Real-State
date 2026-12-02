<template>
    <FormModal :open="open" :title="developer ? `Edit ${developer.name}` : 'New developer'"
               :submit-label="developer ? 'Save changes' : 'Add developer'" :processing="form.processing"
               @close="emit('close')" @submit="save">
        <TextField v-model="form.name" label="Name" placeholder="e.g. Nile Crest Developments" required
                   :error="form.errors.name || form.errors.database"/>
        <TextField v-model="form.description" label="About" type="textarea" :rows="4"
                   placeholder="Who they are, their track record and notable projects"
                   hint="Shown on the developer's public page." :error="form.errors.description"/>
        <ImageField v-model="form.logo" label="Logo" :current-url="developer?.logo ?? ''" :aspect-ratio="1"
                    :max-width="400" hint="A square logo. JPG, PNG, WEBP or AVIF." :required="!developer"
                    :error="form.errors.logo"/>
    </FormModal>
</template>

<script setup>
import {useForm} from '@inertiajs/vue3';
import FormModal from '@/Components/Admin/ui/FormModal.vue';
import ImageField from '@/Components/Admin/ui/ImageField.vue';
import TextField from '@/Components/Admin/ui/TextField.vue';
import {resetFormOnOpen, saveResource} from '@/Composables/useResourceForm.js';

const props = defineProps({
    open: {type: Boolean, default: false},
    // null when creating
    developer: {type: Object, default: null},
});
const emit = defineEmits(['close']);

const fields = () => ({
    name: props.developer?.name ?? '',
    description: props.developer?.description ?? '',
    // Only a newly cropped file; empty keeps the saved logo
    logo: null,
});

const form = useForm(fields());
resetFormOnOpen(form, () => props.open, fields);

const save = () => saveResource(form, 'admin.developers', 'developer',
    {id: props.developer?.id, multipart: true, onSuccess: () => emit('close')});
</script>
