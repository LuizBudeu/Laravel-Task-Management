<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Table,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';

const props = defineProps<{
    projects: Array<any>
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Projects',
        href: '/projects',
    },
];

const newProjectName = ref('');

const editingProject = ref<any>(null);
const editProjectName = ref('');
const isEditDialogOpen = ref(false);

const addProject = () => {
    if (!newProjectName.value.trim()) return;

    router.post('/projects', {
        name: newProjectName.value,
    }, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            newProjectName.value = '';
        }
    });
};

const openEditDialog = (project: any) => {
    editingProject.value = project;
    editProjectName.value = project.name;
    isEditDialogOpen.value = true;
};

const saveProjectEdit = () => {
    if (!editProjectName.value.trim() || !editingProject.value) return;

    router.put(`/projects/${editingProject.value.id}`, {
        name: editProjectName.value,
    }, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            isEditDialogOpen.value = false;
            editingProject.value = null;
        }
    });
};

const deleteProject = (id: number) => {
    router.delete(`/projects/${id}`, {
        preserveScroll: true,
        preserveState: false,
    });
};
</script>

<template>

    <Head title="Projects" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <form @submit.prevent="addProject" class="flex gap-4 items-end">
                <div class="flex-1">
                    <Label for="project-name">Project Name</Label>
                    <Input id="project-name" v-model="newProjectName" type="text" placeholder="Enter project name"
                        required />
                </div>

                <Button type="submit">
                    Create Project
                </Button>
            </form>

            <div class="rounded-md border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Project Name</TableHead>
                            <TableHead>Tasks Count</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>

                    <tbody class="[&_tr:hover]:bg-muted/50">
                        <TableRow v-for="project in props.projects" :key="project.id">
                            <TableCell class="font-medium">{{ project.name }}</TableCell>
                            <TableCell>
                                <span
                                    class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                    {{ project.tasks_count }} {{ project.tasks_count === 1 ? 'task' : 'tasks' }}
                                </span>
                            </TableCell>
                            <TableCell class="text-right">
                                <div class="flex justify-end gap-2">
                                    <Button @click="() => openEditDialog(project)" variant="outline" size="sm">
                                        Edit
                                    </Button>

                                    <AlertDialog>
                                        <AlertDialogTrigger as-child>
                                            <Button variant="destructive" size="sm">
                                                Delete
                                            </Button>
                                        </AlertDialogTrigger>
                                        <AlertDialogContent>
                                            <AlertDialogHeader>
                                                <AlertDialogTitle>Are you sure?</AlertDialogTitle>
                                                <AlertDialogDescription>
                                                    This will permanently delete the project "{{ project.name }}".
                                                    Any tasks assigned to this project will be moved to "No project".
                                                </AlertDialogDescription>
                                            </AlertDialogHeader>
                                            <AlertDialogFooter>
                                                <AlertDialogCancel>Cancel</AlertDialogCancel>
                                                <AlertDialogAction @click="deleteProject(project.id)">
                                                    Delete
                                                </AlertDialogAction>
                                            </AlertDialogFooter>
                                        </AlertDialogContent>
                                    </AlertDialog>
                                </div>
                            </TableCell>
                        </TableRow>
                    </tbody>
                </Table>

                <div v-if="props.projects.length === 0" class="p-8 text-center text-muted-foreground">
                    No projects found.
                </div>
            </div>

            <Dialog v-model:open="isEditDialogOpen">
                <DialogContent class="sm:max-w-[425px]">
                    <DialogHeader>
                        <DialogTitle>Edit Project</DialogTitle>
                    </DialogHeader>

                    <div class="grid gap-4 py-4">
                        <div class="grid gap-2">
                            <Label for="edit-project-name">Project Name</Label>
                            <Input id="edit-project-name" v-model="editProjectName" type="text"
                                placeholder="Enter project name" required />
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="isEditDialogOpen = false">
                            Cancel
                        </Button>
                        <Button @click="saveProjectEdit">
                            Save Changes
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>