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
import { Badge } from '@/components/ui/badge';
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
        <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>Detail Kartu</DialogTitle>
                <DialogDescription>
                    Perbarui informasi kartu, pindahkan ke kolom lain, atau
                    diskusikan bersama anggota.
                </DialogDescription>
            </DialogHeader>

            <form class="space-y-4" @submit.prevent="submitCard">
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
                        rows="4"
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
                    />
                    <InputError :message="form.errors.deadline" />
                    <Badge
                        v-if="card.deadline && isOverdue(card.deadline)"
                        variant="destructive"
                        class="w-fit gap-1"
                    >
                        <AlertTriangle class="size-3" />
                        Terlewat
                    </Badge>
                    <p
                        v-else-if="card.deadline"
                        class="flex items-center gap-1 text-xs text-muted-foreground"
                    >
                        <CalendarDays class="size-3.5" />
                        Tenggat saat ini: {{ formatDate(card.deadline) }}
                    </p>
                </div>

                <div class="flex justify-end">
                    <Button type="submit" :disabled="form.processing">
                        Simpan Perubahan
                    </Button>
                </div>
            </form>

            <div class="space-y-3 rounded-lg border p-3">
                <div class="space-y-1">
                    <Label for="card-move-column">Pindah ke kolom</Label>
                    <p class="text-xs text-muted-foreground">
                        Alternatif keyboard untuk drag and drop. Kartu akan
                        ditempatkan di urutan terakhir kolom tujuan.
                    </p>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <Select v-model="targetColumnId">
                        <SelectTrigger
                            id="card-move-column"
                            class="w-full sm:flex-1"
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
                        :disabled="
                            isMoving || targetColumnId === card.column_id
                        "
                        @click="moveCardToColumn"
                    >
                        <MoveRight />
                        Pindahkan
                    </Button>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <MessageSquare class="size-4" />
                    <h3 class="font-medium">
                        Komentar ({{ card.comments.length }})
                    </h3>
                </div>

                <p
                    v-if="card.comments.length === 0"
                    class="text-sm text-muted-foreground"
                >
                    Belum ada komentar. Mulai diskusi di bawah.
                </p>

                <ul v-else class="space-y-3">
                    <li
                        v-for="comment in card.comments"
                        :key="comment.id"
                        class="rounded-lg bg-muted/50 p-3"
                    >
                        <div
                            class="flex flex-wrap items-center justify-between gap-1 text-xs text-muted-foreground"
                        >
                            <span class="font-medium text-foreground">
                                {{ comment.user.name }}
                            </span>
                            <span>{{
                                formatDateTime(comment.created_at)
                            }}</span>
                        </div>
                        <p class="mt-1 text-sm whitespace-pre-line">
                            {{ comment.body }}
                        </p>
                    </li>
                </ul>

                <form class="space-y-2" @submit.prevent="submitComment">
                    <Label for="new-comment">Komentar baru</Label>
                    <Textarea
                        id="new-comment"
                        v-model="commentForm.body"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tulis komentar..."
                    />
                    <InputError :message="commentForm.errors.body" />
                    <div class="flex justify-end">
                        <Button
                            type="submit"
                            :disabled="commentForm.processing"
                        >
                            <Send />
                            Kirim Komentar
                        </Button>
                    </div>
                </form>
            </div>

            <div class="flex justify-end border-t pt-4">
                <Button
                    type="button"
                    variant="destructive"
                    @click="isDeleteDialogOpen = true"
                >
                    <Trash2 />
                    Hapus Kartu
                </Button>
            </div>
        </DialogContent>
    </Dialog>

    <AlertDialog v-model:open="isDeleteDialogOpen">
        <AlertDialogContent>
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
                    class="bg-destructive text-white hover:bg-destructive/90"
                    @click="deleteCard"
                >
                    Hapus Kartu
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
