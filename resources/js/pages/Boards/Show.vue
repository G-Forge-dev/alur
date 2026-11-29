<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    MoreHorizontal,
    Pencil,
    Plus,
    Trash2,
    UserPlus,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import BoardColumn from '@/components/boards/BoardColumn.vue';
import CardDialog from '@/components/boards/CardDialog.vue';
import MembersDialog from '@/components/boards/MembersDialog.vue';
import RoleTag from '@/components/boards/RoleTag.vue';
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
import { isOverdue } from '@/lib/date';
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
    BoardRole,
    CardChangeEvent,
} from '@/types';

const props = defineProps<{
    board: BoardDetail;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Papan',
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

const currentRole = computed<BoardRole>(() =>
    props.board.can.manage ? 'owner' : 'member',
);

const totalCards = computed(() =>
    columns.value.reduce((total, column) => total + column.cards.length, 0),
);

const overdueCount = computed(
    () =>
        columns.value
            .flatMap((column) => column.cards)
            .filter((card) => isOverdue(card.deadline)).length,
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

    <div class="page-enter flex h-full min-h-0 flex-1 flex-col">
        <div class="px-4 md:px-8 lg:px-10">
            <header class="pt-6 pb-5 md:pt-8">
                <Link
                    :href="index()"
                    class="inline-flex items-center gap-1.5 font-mono text-[10px] tracking-[0.16em] text-muted-foreground uppercase transition-colors hover:text-brand"
                >
                    <ArrowLeft class="size-3.5" />
                    Semua papan
                </Link>

                <div
                    class="mt-5 flex flex-wrap items-end justify-between gap-x-8 gap-y-5"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1
                                class="max-w-[18ch] text-[36px] leading-[0.95] font-semibold tracking-[-0.035em] break-words md:text-[52px]"
                            >
                                {{ board.name }}
                            </h1>
                            <RoleTag :role="currentRole" />
                        </div>
                        <div
                            class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1 font-mono text-[10px] tracking-[0.14em] text-muted-foreground uppercase"
                        >
                            <span>{{ board.members.length }} anggota</span>
                            <span>{{ totalCards }} kartu</span>
                            <span
                                v-if="overdueCount > 0"
                                class="text-destructive"
                            >
                                {{ overdueCount }} terlewat
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="flex -space-x-1.5">
                            <Avatar
                                v-for="member in board.members.slice(0, 5)"
                                :key="member.id"
                                :title="member.name"
                                class="size-8 overflow-hidden rounded-[6px] border-2 border-paper bg-card"
                            >
                                <AvatarFallback
                                    class="rounded-[6px] bg-paper-soft font-mono text-[10px] text-ink"
                                >
                                    {{ getInitials(member.name) }}
                                </AvatarFallback>
                            </Avatar>
                            <Avatar
                                v-if="board.members.length > 5"
                                class="size-8 overflow-hidden rounded-[6px] border-2 border-paper bg-card"
                            >
                                <AvatarFallback
                                    class="rounded-[6px] bg-paper-soft font-mono text-[10px] text-ink"
                                >
                                    +{{ board.members.length - 5 }}
                                </AvatarFallback>
                            </Avatar>
                        </div>

                        <Button
                            v-if="board.can.manage"
                            variant="outline"
                            @click="isMembersDialogOpen = true"
                        >
                            <UserPlus class="size-4" />
                            Anggota
                        </Button>

                        <DropdownMenu v-if="board.can.manage">
                            <DropdownMenuTrigger as-child>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    aria-label="Menu board"
                                >
                                    <MoreHorizontal />
                                </Button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end">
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
                </div>

                <div class="register-rule mt-6 h-px w-full bg-brand" />
            </header>
        </div>

        <div
            class="flex min-h-0 flex-1 items-stretch gap-4 overflow-x-auto px-4 pb-8 md:px-8 lg:px-10"
        >
            <BoardColumn
                v-for="column in columns"
                :key="column.id"
                :column="column"
                @change="handleCardChange(column, $event)"
                @open-card="openCard"
            />

            <div class="w-[288px] shrink-0 self-start">
                <Button
                    variant="outline"
                    class="h-11 w-full justify-start px-4"
                    @click="isAddColumnDialogOpen = true"
                >
                    <Plus class="size-4" />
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
        <DialogContent class="border-rule bg-paper sm:max-w-md">
            <form class="space-y-4" @submit.prevent="submitColumn">
                <DialogHeader>
                    <DialogTitle>Kolom baru</DialogTitle>
                    <DialogDescription>
                        Kolom baru akan muncul di ujung kanan board.
                    </DialogDescription>
                </DialogHeader>
                <div class="grid gap-2">
                    <Label for="new-column-name">Nama kolom</Label>
                    <Input
                        id="new-column-name"
                        v-model="addColumnForm.name"
                        placeholder="Menunggu Review"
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
                        Tambah kolom
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog v-model:open="isRenameDialogOpen">
        <DialogContent class="border-rule bg-paper sm:max-w-md">
            <form class="space-y-4" @submit.prevent="submitRename">
                <DialogHeader>
                    <DialogTitle>Ubah nama board</DialogTitle>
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
        <AlertDialogContent class="border-rule bg-paper">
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
                    class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    @click="deleteBoard"
                >
                    Hapus board
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
