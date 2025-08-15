<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import draggable from 'vuedraggable';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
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
    tasks: Array<any>,
    projects: Array<any>
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tasks',
        href: '/tasks',
    },
];

const tasks = ref([...props.tasks]);
const displayTasks = ref([...tasks.value]);
const newTaskName = ref('');
const newTaskProject = ref<number | null>(null);
const selectedProject = ref<number | null>(null);

const editingTask = ref<any>(null);
const editTaskName = ref('');
const editTaskProject = ref<string | null>(null);
const isEditDialogOpen = ref(false);

watch([() => props.tasks, selectedProject], () => {
    tasks.value = [...props.tasks];
    if (!selectedProject.value || selectedProject.value === 'all-projects') {
        displayTasks.value = [...tasks.value];
    } else {
        displayTasks.value = tasks.value.filter(t => t.project_id === parseInt(selectedProject.value));
    }
}, { immediate: true });

const addTask = () => {
    if (!newTaskName.value.trim()) return;

    const projectId = newTaskProject.value === 'no-project' ? null : parseInt(newTaskProject.value);

    router.post('/tasks', {
        name: newTaskName.value,
        project_id: projectId
    }, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            newTaskName.value = '';
            newTaskProject.value = null;
        }
    });
};

const openEditDialog = (task: any) => {
    editingTask.value = task;
    editTaskName.value = task.name;
    editTaskProject.value = task.project_id ? task.project_id.toString() : 'no-project';
    isEditDialogOpen.value = true;
};

const saveTaskEdit = () => {
    if (!editTaskName.value.trim() || !editingTask.value) return;

    const projectId = editTaskProject.value === 'no-project' ? null : parseInt(editTaskProject.value);

    router.put(`/tasks/${editingTask.value.id}`, {
        name: editTaskName.value,
        project_id: projectId
    }, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            isEditDialogOpen.value = false;
            editingTask.value = null;
        }
    });
};

const deleteTask = (id: number) => {
    router.delete(`/tasks/${id}`, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
        }
    });
};

const onDragEnd = () => {
    displayTasks.value.forEach((task, index) => {
        const t = tasks.value.find(t2 => t2.id === task.id);
        if (t) t.priority = index + 1;
    });

    const order = displayTasks.value.map(t => t.id);
    router.post('/tasks/reorder', { order }, { preserveScroll: true });
};
</script>

<template>

    <Head title="Tasks" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <form @submit.prevent="addTask" class="flex gap-4 items-end">
                <div class="flex-1">
                    <Label for="task-name">Task Name</Label>
                    <Input id="task-name" v-model="newTaskName" type="text" placeholder="Enter task name" required />
                </div>

                <div class="min-w-[200px]">
                    <Label for="task-project">Project</Label>
                    <Select v-model="newTaskProject">
                        <SelectTrigger id="task-project">
                            <SelectValue placeholder="Select project" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="no-project">No project</SelectItem>
                            <SelectItem v-for="project in props.projects" :key="project.id"
                                :value="project.id.toString()">
                                {{ project.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <Button type="submit">
                    Create Task
                </Button>
            </form>

            <div class="flex items-center gap-4">
                <Label for="project-filter" class="font-semibold">Filter by Project:</Label>
                <Select v-model="selectedProject">
                    <SelectTrigger id="project-filter" class="w-[200px]">
                        <SelectValue placeholder="All Projects" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all-projects">All Projects</SelectItem>
                        <SelectItem v-for="project in props.projects" :key="project.id" :value="project.id.toString()">
                            {{ project.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <div class="mb-3 text-sm text-muted-foreground">
                Tasks are ordered by priority from top to bottom. You can drag and drop tasks to reorder them.
            </div>

            <div class="rounded-md border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Task</TableHead>
                            <TableHead>Project</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>

                    <draggable v-model="displayTasks" item-key="id" @end="onDragEnd" tag="tbody"
                        class="[&_tr:hover]:bg-muted/50">
                        <template #item="{ element: task }">
                            <TableRow class="cursor-move">
                                <TableCell class="font-medium">{{ task.name }}</TableCell>
                                <TableCell>
                                    <span v-if="task.project"
                                        class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                        {{ task.project.name }}
                                    </span>
                                    <span v-else class="text-muted-foreground">-</span>
                                </TableCell>
                                <TableCell class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button @click="() => openEditDialog(task)" variant="outline" size="sm">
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
                                                        This will permanently delete the task "{{ task.name }}".
                                                    </AlertDialogDescription>
                                                </AlertDialogHeader>
                                                <AlertDialogFooter>
                                                    <AlertDialogCancel>Cancel</AlertDialogCancel>
                                                    <AlertDialogAction @click="deleteTask(task.id)">
                                                        Delete
                                                    </AlertDialogAction>
                                                </AlertDialogFooter>
                                            </AlertDialogContent>
                                        </AlertDialog>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </template>
                    </draggable>
                </Table>
            </div>

            <Dialog v-model:open="isEditDialogOpen">
                <DialogContent class="sm:max-w-[425px]">
                    <DialogHeader>
                        <DialogTitle>Edit Task</DialogTitle>
                    </DialogHeader>

                    <div class="grid gap-4 py-4">
                        <div class="grid gap-2">
                            <Label for="edit-task-name">Task Name</Label>
                            <Input id="edit-task-name" v-model="editTaskName" type="text" placeholder="Enter task name"
                                required />
                        </div>

                        <div class="grid gap-2">
                            <Label for="edit-task-project">Project</Label>
                            <Select v-model="editTaskProject">
                                <SelectTrigger id="edit-task-project">
                                    <SelectValue placeholder="Select project" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="no-project">No project</SelectItem>
                                    <SelectItem v-for="project in props.projects" :key="project.id"
                                        :value="project.id.toString()">
                                        {{ project.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button variant="outline" @click="isEditDialogOpen = false">
                            Cancel
                        </Button>
                        <Button @click="saveTaskEdit">
                            Save Changes
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>