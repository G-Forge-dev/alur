<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    AlertTriangle,
    MessageSquare,
    MoreHorizontal,
    Pencil,
    Plus,
    Trash2,
} from '@lucide/vue';
import { ref, watch } from 'vue';
import draggable from 'vuedraggable';
import InputError from '@/components/InputError.vue';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDate, isOverdue } from '@/lib/date';
import { store as storeCard } from '@/routes/columns/cards';
import {
    destroy as destroyColumn,
    update as updateColumn,
} from '@/routes/columns';
import type { BoardCard, BoardColumn, CardChangeEvent } from '@/types';

const props = defineProps<{
    column: BoardColumn;
}>();

const emit = defineEmits<{
    change: [event: CardChangeEvent];
    openCard: [id: number];
}>();

const cards = ref<BoardCard[]>([...props.column.cards]);

watch(
    () => props.column.cards,
    (value) => {
        cards.value = [...value];
    },
    { deep: true },
);

const isRenameDialogOpen = ref(false);
const isDeleteDialogOpen = ref(false);
const isAddDialogOpen = ref(false);

const renameForm = useForm({ name: props.column.name });
const addForm = useForm({ title: '' });

function openRenameDialog(): void {
    renameForm.defaults({ name: props.column.name });
    renameForm.reset();
    isRenameDialogOpen.value = true;
}

function submitRename(): void {
    renameForm.put(updateColumn.url(props.column.id), {
        preserveScroll: true,
        onSuccess: () => {
            isRenameDialogOpen.value = false;
        },
    });
}

function deleteColumn(): void {
    renameForm.delete(destroyColumn.url(props.column.id), {
        preserveScroll: true,
    });
}

function submitCard(): void {
    addForm.post(storeCard.url(props.column.id), {
        preserveScroll: true,
        onSuccess: () => {
            addForm.reset();
            isAddDialogOpen.value = false;
        },
    });
}
</script>

<template>
    <section
        class="flex max-h-full w-[288px] shrink-0 flex-col rounded-xl border border-rule bg-paper-soft/55"
    >
        <header
            class="flex items-start justify-between gap-2 px-3.5 pt-3.5 pb-3"
        >
            <div class="min-w-0">
                <h2 class="truncate text-[15px] leading-tight font-medium">
                    {{ column.name }}
                </h2>
                <p
                    class="mt-1 font-mono text-[9px] tracking-[0.14em] text-muted-foreground uppercase"
                >
                    {{ cards.length }} kartu
                </p>
            </div>

            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        aria-label="Menu kolom"
                    >
                        <MoreHorizontal />
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    <DropdownMenuItem @select="openRenameDialog">
                        <Pencil />
                        Ubah nama
                    </DropdownMenuItem>
                    <DropdownMenuItem
                        variant="destructive"
                        @select="isDeleteDialogOpen = true"
                    >
                        <Trash2 />
                        Hapus kolom
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </header>

        <div class="h-px bg-ink/25" />

        <draggable
            :list="cards"
            item-key="id"
            group="board-cards"
            class="flex min-h-16 flex-1 flex-col gap-2 overflow-y-auto px-2.5 py-3"
            ghost-class="opacity-35"
            @change="emit('change', $event)"
        >
            <template #item="{ element }">
                <button
                    type="button"
                    class="group w-full cursor-grab rounded-[8px] border border-rule bg-card p-3 text-left transition-colors duration-200 hover:border-rule-strong hover:bg-paper-soft/50 focus-visible:ring-2 focus-visible:ring-brand focus-visible:outline-none active:cursor-grabbing"
                    @click="emit('openCard', element.id)"
                >
                    <p class="line-clamp-2 text-[13px] leading-5 font-medium">
                        {{ element.title }}
                    </p>
                    <div
                        v-if="element.deadline || element.comments.length > 0"
                        class="mt-2.5 flex flex-wrap items-center gap-2"
                    >
                        <Badge
                            v-if="element.deadline"
                            :variant="
                                isOverdue(element.deadline)
                                    ? 'destructive'
                                    : 'outline'
                            "
                            class="gap-1"
                        >
                            <AlertTriangle
                                v-if="isOverdue(element.deadline)"
                                class="size-3"
                            />
                            {{
                                isOverdue(element.deadline)
                                    ? 'Terlewat'
                                    : formatDate(element.deadline)
                            }}
                        </Badge>
                        <span
                            v-if="element.comments.length > 0"
                            class="flex items-center gap-1 font-mono text-[9px] text-muted-foreground"
                        >
                            <MessageSquare class="size-3" />
                            {{ element.comments.length }}
                        </span>
                    </div>
                </button>
            </template>
        </draggable>

        <p
            v-if="cards.length === 0"
            class="px-4 pb-4 text-center font-mono text-[9px] tracking-[0.12em] text-muted-foreground uppercase"
        >
            Tarik kartu ke sini
        </p>

        <div class="border-t border-rule/80 p-2.5">
            <Button
                variant="ghost"
                class="h-9 w-full justify-start px-2.5 font-mono text-[10px] tracking-[0.12em] text-muted-foreground uppercase hover:text-brand"
                @click="isAddDialogOpen = true"
            >
                <Plus class="size-3.5" />
                Tambah kartu
            </Button>
        </div>

        <Dialog v-model:open="isRenameDialogOpen">
            <DialogContent class="border-rule bg-paper sm:max-w-md">
                <form class="space-y-4" @submit.prevent="submitRename">
                    <DialogHeader>
                        <DialogTitle>Ubah nama kolom</DialogTitle>
                    </DialogHeader>
                    <div class="grid gap-2">
                        <Label for="column-name">Nama kolom</Label>
                        <Input
                            id="column-name"
                            v-model="renameForm.name"
                            autofocus
                        />
                        <InputError :message="renameForm.errors.name" />
                    </div>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="isRenameDialogOpen = false"
                        >
                            Batal
                        </Button>
                        <Button type="submit" :disabled="renameForm.processing">
                            Simpan
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <AlertDialog v-model:open="isDeleteDialogOpen">
            <AlertDialogContent class="border-rule bg-paper">
                <AlertDialogHeader>
                    <AlertDialogTitle>Hapus kolom ini?</AlertDialogTitle>
                    <AlertDialogDescription>
                        Semua kartu dan komentar di dalam kolom ini akan ikut
                        terhapus. Tindakan ini tidak dapat dibatalkan.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel>Batal</AlertDialogCancel>
                    <AlertDialogAction
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        @click="deleteColumn"
                    >
                        Hapus kolom
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>

        <Dialog v-model:open="isAddDialogOpen">
            <DialogContent class="border-rule bg-paper sm:max-w-md">
                <form class="space-y-4" @submit.prevent="submitCard">
                    <DialogHeader>
                        <DialogTitle>Tambah kartu</DialogTitle>
                        <DialogDescription>
                            Masukkan judul kartu. Detail lain bisa diisi setelah
                            kartu dibuat.
                        </DialogDescription>
                    </DialogHeader>
                    <div class="grid gap-2">
                        <Label for="card-title">Judul kartu</Label>
                        <Input
                            id="card-title"
                            v-model="addForm.title"
                            placeholder="Review brief desain"
                            autofocus
                        />
                        <InputError :message="addForm.errors.title" />
                    </div>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="isAddDialogOpen = false"
                        >
                            Batal
                        </Button>
                        <Button type="submit" :disabled="addForm.processing">
                            Tambah kartu
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </section>
</template>
