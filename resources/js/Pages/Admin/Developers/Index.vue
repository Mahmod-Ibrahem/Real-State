<template>
    <AuthenticatedLayout title="Developers" description="The companies behind compounds, shown with their logo on compound pages.">
        <TableCard noun="developers" :count="developers.data.length" :empty="!filtered.length"
                   empty-text="No developers yet. Add your first developer."
                   client-search v-model:search="search"
                   creatable create-label="Add developer" @create="modal.openCreate()">
            <thead class="border-b border-slate-200">
            <tr>
                <TableHeadingCell>Name</TableHeadingCell>
                <TableHeadingCell>Compounds</TableHeadingCell>
                <TableHeadingCell align="right"><span class="sr-only">Actions</span></TableHeadingCell>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <tr v-for="developer in filtered" :key="developer.id" class="transition-colors hover:bg-slate-50">
                <TableCell>
                    <div class="flex items-center gap-3">
                        <img :src="developer.logo" alt="" class="h-10 w-10 shrink-0 rounded-md border border-slate-200 bg-white object-contain"/>
                        <RowTitle @click="modal.openEdit(developer)">{{ developer.name }}</RowTitle>
                    </div>
                </TableCell>
                <TableCell variant="muted">{{ developer.compounds_count }}</TableCell>
                <TableCell align="right">
                    <RowActions editable @edit="modal.openEdit(developer)"
                                @delete="confirmDelete('admin.developers.destroy', developer.id, 'developer')"/>
                </TableCell>
            </tr>
            </tbody>
        </TableCard>

        <DeveloperForm :open="modal.isOpen.value" :developer="modal.record.value" @close="modal.close()"/>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/Admin/AuthenticatedLayout.vue';
import TableCard from '@/Components/Admin/ui/TableCard.vue';
import TableHeadingCell from '@/Components/Admin/ui/TableHeadingCell.vue';
import TableCell from '@/Components/Admin/ui/TableCell.vue';
import RowActions from '@/Components/Admin/ui/RowActions.vue';
import RowTitle from '@/Components/Admin/ui/RowTitle.vue';
import {confirmDelete} from '@/Composables/useConfirmDelete.js';
import {useClientSearch} from '@/Composables/useClientSearch.js';
import {useResourceModal} from '@/Composables/useResourceModal.js';
import DeveloperForm from './DeveloperForm.vue';

const props = defineProps({
    developers: {type: Object, required: true},
});

const {search, filtered} = useClientSearch(() => props.developers.data, ['name']);
const modal = useResourceModal();
</script>
