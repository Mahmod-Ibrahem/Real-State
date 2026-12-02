<template>
    <AuthenticatedLayout title="Compounds" description="Gated communities. Each one has a public page listing its units.">
        <TableCard noun="compounds" :meta="compounds.meta" :empty="!compounds.data.length"
                   empty-text="No compounds yet. Add your first compound."
                   :create-href="route('admin.compounds.create')" create-label="Add compound">
            <thead class="border-b border-slate-200">
            <tr>
                <TableHeadingCell>Compound</TableHeadingCell>
                <TableHeadingCell>Location</TableHeadingCell>
                <TableHeadingCell>Units</TableHeadingCell>
                <TableHeadingCell align="right"><span class="sr-only">Actions</span></TableHeadingCell>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <tr v-for="compound in compounds.data" :key="compound.id" class="transition-colors hover:bg-slate-50">
                <TableCell>
                    <div class="flex min-w-[14rem] items-center gap-3">
                        <img :src="compound.image" alt="" class="h-10 w-14 shrink-0 rounded-md border border-slate-200 object-cover"/>
                        <div class="min-w-0">
                            <RowTitle :href="route('admin.compounds.edit', compound.id)">{{ compound.name }}</RowTitle>
                            <p class="text-xs text-slate-500">{{ compound.developer }}</p>
                        </div>
                    </div>
                </TableCell>
                <TableCell class="whitespace-nowrap">{{ compound.area }}, {{ compound.city }}</TableCell>
                <TableCell variant="muted">{{ compound.properties_count }}</TableCell>
                <TableCell align="right">
                    <RowActions :edit-href="route('admin.compounds.edit', compound.id)"
                                @delete="confirmDelete('admin.compounds.destroy', compound.id, 'compound')"/>
                </TableCell>
            </tr>
            </tbody>
        </TableCard>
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

defineProps({
    compounds: {type: Object, required: true},
});
</script>
