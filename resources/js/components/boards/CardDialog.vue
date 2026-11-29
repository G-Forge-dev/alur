<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CalendarDays,
    MessageSquare,
    MoveRight,
    Send,
    Trash2,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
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
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { formatDate, formatDateTime, isOverdue } from '@/lib/date';
import {
    destroy as destroyCard,
    move as moveCard,
    update as updateCard,
} from '@/routes/cards';
import { store as storeComment } from '@/routes/cards/comments';
import type { BoardCard, BoardColumn } from '@/types';

const props = defineProps<{
    open: boolean;
    card: BoardCard;
    columns: BoardColumn[];
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const form = useForm({
    title: props.card.title,
    description: props.card.description ?? '',
    deadline: props.card.deadline ?? '',
});

const commentForm = useForm({ body: '' });

const targetColumnId = ref(props.card.column_id);
const isMoving = ref(false);
const isDeleteDialogOpen = ref(false);

watch(
    () => props.card.column_id,
    (value) => {
        targetColumnId.value = value;
    },
);

const targetColumn = computed(() =>
    props.columns.find((column) => column.id === Number(targetColumnId.value)),
);

const movePosition = computed(() => {
    if (!targetColumn.value) {
        return 0;
    }

    return targetColumn.value.cards.filter((item) => item.id !== props.card.id)
        .length;
});

function submitCard(): void {
    form.put(updateCard.url(props.card.id), {
        preserveScroll: true,
    });
}

function moveCardToColumn(): void {
    if (targetColumnId.value === props.card.column_id) {
        return;
    }

    isMoving.value = true;

    router.put(
        moveCard.url(props.card.id),
        {
            column_id: targetColumnId.value,
            position: movePosition.value,
        },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['board'],
            onFinish: () => {
                isMoving.value = false;
            },
        },
    );
}

function submitComment(): void {
    commentForm.post(storeComment.url(props.card.id), {
        preserveScroll: true,
        onSuccess: () => commentForm.reset(),
    });
}

function deleteCard(): void {
    router.delete(destroyCard.url(props.card.id), {
        preserveScroll: true,
        onSuccess: () => {
            isOpen.value = false;
        },
    });
}
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent
            class="max-h-[94vh] gap-0 overflow-y-auto border-rule bg-paper p-0 sm:max-w-3xl"
        >
            <div class="border-b border-rule px-6 py-5 pr-12">
                <DialogHeader class="space-y-1.5">
                    <DialogTitle>Detail kartu</DialogTitle>
                    <DialogDescription>
                        Perbarui informasi kartu, pindahkan ke kolom lain, atau
                        diskusikan bersama anggota.
                    </DialogDescription>
                </DialogHeader>
                <div
                    class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 font-mono text-[10px] tracking-[0.14em] text-muted-foreground uppercase"
                >
                    <span>{{ card.comments.length }} komentar</span>
                    <span v-if="card.deadline">
                        Tenggat {{ formatDate(card.deadline) }}
                    </span>
                    <span
                        v-if="isOverdue(card.deadline)"
                        class="flex items-center gap-1 text-destructive"
                    >
                        <AlertTriangle class="size-3" />
                        Terlewat
                    </span>
                </div>
            </div>

            <div
                class="grid gap-8 px-6 py-6 md:grid-cols-[minmax(0,1fr)_240px]"
            >
                <form class="space-y-5" @submit.prevent="submitCard">
                    <div class="grid gap-2">
                        <Label for="card-detail-title">Judul</Label>
                        <Input
                            id="card-detail-title"
                            v-model="form.title"
                            maxlength="255"
                        />
                        <InputError :message="form.errors.title" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="card-detail-description">Deskripsi</Label>
                        <Textarea
                            id="card-detail-description"
                            v-model="form.description"
                            rows="5"
                            maxlength="2000"
                            placeholder="Tambahkan konteks atau catatan untuk kartu ini."
                        />
                        <InputError :message="form.errors.description" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="card-detail-deadline">Tenggat</Label>
                        <Input
                            id="card-detail-deadline"
                            v-model="form.deadline"
                            type="date"
                            class="max-w-[220px]"
                        />
                        <InputError :message="form.errors.deadline" />
                        <p
                            v-if="card.deadline"
                            class="flex items-center gap-1.5 text-xs text-muted-foreground"
                        >
                            <CalendarDays class="size-3.5" />
                            Tenggat saat ini: {{ formatDate(card.deadline) }}
                        </p>
                    </div>

                    <div class="flex justify-end border-t border-rule pt-5">
                        <Button type="submit" :disabled="form.processing">
                            Simpan perubahan
                        </Button>
                    </div>
                </form>

                <aside class="space-y-6 md:border-l md:border-rule md:pl-6">
                    <section>
                        <h3 class="text-sm font-medium">Pindah ke kolom</h3>
                        <p
                            class="mt-1.5 text-xs leading-5 text-muted-foreground"
                        >
                            Alternatif keyboard untuk drag and drop. Kartu
                            ditempatkan di urutan terakhir kolom tujuan.
                        </p>
                        <Select v-model="targetColumnId">
                            <SelectTrigger
                                id="card-move-column"
                                class="mt-3 w-full"
                            >
                                <SelectValue placeholder="Pilih kolom" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="column in columns"
                                    :key="column.id"
                                    :value="column.id"
                                >
                                    {{ column.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <Button
                            type="button"
                            variant="outline"
                            class="mt-2 w-full justify-start"
                            :disabled="
                                isMoving || targetColumnId === card.column_id
                            "
                            @click="moveCardToColumn"
                        >
                            <MoveRight />
                            Pindahkan
                        </Button>
                    </section>

                    <section class="border-t border-rule pt-5">
                        <p class="text-xs leading-5 text-muted-foreground">
                            Kartu beserta seluruh komentarnya akan dihapus
                            permanen.
                        </p>
                        <Button
                            type="button"
                            variant="outline"
                            class="mt-3 w-full justify-start border-destructive/35 text-destructive hover:bg-destructive/5 hover:text-destructive"
                            @click="isDeleteDialogOpen = true"
                        >
                            <Trash2 />
                            Hapus kartu
                        </Button>
                    </section>
                </aside>
            </div>

            <div class="border-t border-rule px-6 py-5">
                <div class="flex items-baseline justify-between gap-3">
                    <h3 class="text-[15px] font-medium">Komentar</h3>
                    <span
                        class="font-mono text-[10px] tracking-[0.14em] text-muted-foreground uppercase"
                    >
                        {{ card.comments.length }}
                    </span>
                </div>

                <p
                    v-if="card.comments.length === 0"
                    class="mt-4 text-sm leading-6 text-muted-foreground"
                >
                    Belum ada komentar. Mulai diskusi di bawah.
                </p>

                <ul
                    v-else
                    class="mt-4 divide-y divide-rule border-t border-rule"
                >
                    <li
                        v-for="comment in card.comments"
                        :key="comment.id"
                        class="py-3.5"
                    >
                        <div
                            class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1"
                        >
                            <span class="text-[13px] font-medium">
                                {{ comment.user.name }}
                            </span>
                            <span
                                class="font-mono text-[9px] tracking-[0.1em] text-muted-foreground uppercase"
                            >
                                {{ formatDateTime(comment.created_at) }}
                            </span>
                        </div>
                        <p
                            class="mt-1.5 max-w-[70ch] text-sm leading-6 whitespace-pre-line"
                        >
                            {{ comment.body }}
                        </p>
                    </li>
                </ul>

                <form class="mt-5 space-y-2" @submit.prevent="submitComment">
                    <Label for="new-comment">Komentar baru</Label>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                        <Textarea
                            id="new-comment"
                            v-model="commentForm.body"
                            rows="2"
                            maxlength="1000"
                            placeholder="Tulis komentar..."
                            class="sm:flex-1"
                        />
                        <Button
                            type="submit"
                            :disabled="commentForm.processing"
                            class="sm:shrink-0"
                        >
                            <Send class="size-3.5" />
                            Kirim komentar
                        </Button>
                    </div>
                    <InputError :message="commentForm.errors.body" />
                </form>
            </div>
        </DialogContent>
    </Dialog>

    <AlertDialog v-model:open="isDeleteDialogOpen">
        <AlertDialogContent class="border-rule bg-paper">
            <AlertDialogHeader>
                <AlertDialogTitle>Hapus kartu ini?</AlertDialogTitle>
                <AlertDialogDescription>
                    Komentar pada kartu ini juga akan terhapus. Tindakan ini
                    tidak dapat dibatalkan.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Batal</AlertDialogCancel>
                <AlertDialogAction
                    class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    @click="deleteCard"
                >
                    Hapus kartu
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
