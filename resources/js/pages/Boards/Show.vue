<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { MoreHorizontal, Pencil, Plus, Trash2, Users } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import BoardColumn from '@/components/boards/BoardColumn.vue';
import CardDialog from '@/components/boards/CardDialog.vue';
import MembersDialog from '@/components/boards/MembersDialog.vue';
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
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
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
import { getInitials } from '@/composables/useInitials';
import { move as moveCard } from '@/routes/cards';
import { store as storeColumn } from '@/routes/boards/columns';
import {
    destroy as destroyBoard,
    index,
    update as updateBoard,
} from '@/routes/boards';
import type {
    BoardColumn as BoardColumnType,
    BoardDetail,
    CardChangeEvent,
} from '@/types';

const props = defineProps<{
    board: BoardDetail;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Board',
                href: index(),
            },
        ],
    },
});

const columns = ref<BoardColumnType[]>(
    props.board.columns.map((column) => ({
        ...column,
        cards: [...column.cards],
    })),
);

watch(
    () => props.board.columns,
    (value) => {
        columns.value = value.map((column) => ({
            ...column,
            cards: [...column.cards],
        }));
    },
    { deep: true },
);

const isMembersDialogOpen = ref(false);
const isAddColumnDialogOpen = ref(false);
const isRenameDialogOpen = ref(false);
const isDeleteDialogOpen = ref(false);
const selectedCardId = ref<number | null>(null);

const addColumnForm = useForm({ name: '' });
const renameForm = useForm({ name: props.board.name });

const selectedCard = computed(() =>
    columns.value
        .flatMap((column) => column.cards)
        .find((card) => card.id === selectedCardId.value),
);

const isCardDialogOpen = computed({
    get: () => selectedCardId.value !== null,
    set: (value: boolean) => {
        if (!value) {
            selectedCardId.value = null;
        }
    },
});

function openCard(id: number): void {
    selectedCardId.value = id;
}

function handleCardChange(
    column: BoardColumnType,
    event: CardChangeEvent,
): void {
    const change = event.added ?? event.moved;

    if (!change) {
        return;
    }

    router.put(
        moveCard.url(change.element.id),
        {
            column_id: column.id,
            position: change.newIndex,
        },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['board'],
            onError: () => {
                router.reload({ only: ['board'] });
            },
        },
    );
}

function openRenameDialog(): void {
    renameForm.defaults({ name: props.board.name });
    renameForm.reset();
    isRenameDialogOpen.value = true;
}

function submitRename(): void {
    renameForm.put(updateBoard.url(props.board.id), {
        preserveScroll: true,
        onSuccess: () => {
            isRenameDialogOpen.value = false;
        },
    });
}

function deleteBoard(): void {
    router.delete(destroyBoard.url(props.board.id), {
        preserveScroll: true,
    });
}

function submitColumn(): void {
    addColumnForm.post(storeColumn.url(props.board.id), {
        preserveScroll: true,
        onSuccess: () => {
            addColumnForm.reset();
            isAddColumnDialogOpen.value = false;
        },
    });
}
</script>

<template>
    <Head :title="board.name" />

    <div class="flex h-full min-h-0 flex-1 flex-col gap-4 p-4 md:p-6">
        <header class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex min-w-0 items-center gap-2">
                <h1 class="truncate text-2xl font-semibold tracking-tight">
                    {{ board.name }}
                </h1>
                <DropdownMenu v-if="board.can.manage">
                    <DropdownMenuTrigger as-child>
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            aria-label="Menu board"
                        >
                            <MoreHorizontal />
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="start">
                        <DropdownMenuItem @select="openRenameDialog">
                            <Pencil />
                            Ubah nama board
                        </DropdownMenuItem>
                        <DropdownMenuItem
                            variant="destructive"
                            @select="isDeleteDialogOpen = true"
                        >
                            <Trash2 />
                            Hapus board
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="flex -space-x-2">
                    <Avatar
                        v-for="member in board.members.slice(0, 5)"
                        :key="member.id"
                        :title="member.name"
                        class="size-8 border-2 border-background"
                    >
                        <AvatarFallback class="text-xs">
                            {{ getInitials(member.name) }}
                        </AvatarFallback>
                    </Avatar>
                    <Avatar
                        v-if="board.members.length > 5"
                        class="size-8 border-2 border-background"
                    >
                        <AvatarFallback class="text-xs">
                            +{{ board.members.length - 5 }}
                        </AvatarFallback>
                    </Avatar>
                </div>

                <Button
                    v-if="board.can.manage"
                    variant="outline"
                    @click="isMembersDialogOpen = true"
                >
                    <Users />
                    Anggota
                </Button>
            </div>
        </header>

        <div class="flex min-h-0 flex-1 items-start gap-4 overflow-x-auto pb-4">
            <BoardColumn
                v-for="column in columns"
                :key="column.id"
                :column="column"
                @change="handleCardChange(column, $event)"
                @open-card="openCard"
            />

            <div class="w-72 shrink-0">
                <Button
                    variant="outline"
                    class="w-full justify-start"
                    @click="isAddColumnDialogOpen = true"
                >
                    <Plus />
                    Kolom
                </Button>
            </div>
        </div>
    </div>

    <CardDialog
        v-if="selectedCard"
        v-model:open="isCardDialogOpen"
        :card="selectedCard"
        :columns="columns"
    />

    <MembersDialog
        v-if="board.can.manage"
        v-model:open="isMembersDialogOpen"
        :board-id="board.id"
        :members="board.members"
    />

    <Dialog v-model:open="isAddColumnDialogOpen">
        <DialogContent>
            <form class="space-y-4" @submit.prevent="submitColumn">
                <DialogHeader>
                    <DialogTitle>Kolom Baru</DialogTitle>
                    <DialogDescription>
                        Kolom baru akan muncul di ujung kanan board.
                    </DialogDescription>
                </DialogHeader>
                <div class="grid gap-2">
                    <Label for="new-column-name">Nama kolom</Label>
                    <Input
                        id="new-column-name"
                        v-model="addColumnForm.name"
                        placeholder="Contoh: Menunggu Review"
                        autofocus
                    />
                    <InputError :message="addColumnForm.errors.name" />
                </div>
                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="isAddColumnDialogOpen = false"
                    >
                        Batal
                    </Button>
                    <Button type="submit" :disabled="addColumnForm.processing">
                        Tambah Kolom
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog v-model:open="isRenameDialogOpen">
        <DialogContent>
            <form class="space-y-4" @submit.prevent="submitRename">
                <DialogHeader>
                    <DialogTitle>Ubah Nama Board</DialogTitle>
                </DialogHeader>
                <div class="grid gap-2">
                    <Label for="board-rename">Nama board</Label>
                    <Input
                        id="board-rename"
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
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>Hapus board ini?</AlertDialogTitle>
                <AlertDialogDescription>
                    Seluruh kolom, kartu, komentar, dan keanggotaan board ini
                    akan terhapus permanen.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Batal</AlertDialogCancel>
                <AlertDialogAction
                    class="bg-destructive text-white hover:bg-destructive/90"
                    @click="deleteBoard"
                >
                    Hapus Board
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
