<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ListChecks, Plus, Users } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, show, store } from '@/routes/boards';
import type { BoardSummary } from '@/types';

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

defineProps<{
    boards: BoardSummary[];
}>();

const isCreateDialogOpen = ref(false);
const form = useForm({ name: '' });

function submit(): void {
    form.post(store.url(), {
        preserveScroll: true,
        onSuccess: () => {
            isCreateDialogOpen.value = false;
            form.reset();
        },
    });
}
</script>

<template>
    <Head title="Board" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Board</h1>
                <p class="text-sm text-muted-foreground">
                    Semua board tempat Anda menjadi anggota.
                </p>
            </div>
            <Button @click="isCreateDialogOpen = true">
                <Plus />
                Board Baru
            </Button>
        </div>

        <div
            v-if="boards.length > 0"
            class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
        >
            <Link
                v-for="board in boards"
                :key="board.id"
                :href="show(board.id)"
                class="rounded-xl focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <Card class="h-full transition-colors hover:bg-accent/50">
                    <CardHeader>
                        <div class="flex items-start justify-between gap-3">
                            <CardTitle class="text-lg">{{
                                board.name
                            }}</CardTitle>
                            <Badge
                                :variant="
                                    board.role === 'owner'
                                        ? 'default'
                                        : 'secondary'
                                "
                            >
                                {{
                                    board.role === 'owner'
                                        ? 'Pemilik'
                                        : 'Anggota'
                                }}
                            </Badge>
                        </div>
                        <CardDescription>
                            Kelola kolom dan kartu tugas board ini.
                        </CardDescription>
                    </CardHeader>
                    <CardContent
                        class="flex items-center gap-4 text-sm text-muted-foreground"
                    >
                        <span class="flex items-center gap-1.5">
                            <Users class="size-4" />
                            {{ board.members_count }} anggota
                        </span>
                        <span class="flex items-center gap-1.5">
                            <ListChecks class="size-4" />
                            {{ board.cards_count }} kartu
                        </span>
                    </CardContent>
                </Card>
            </Link>
        </div>

        <div
            v-else
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed p-10 text-center"
        >
            <ListChecks class="size-10 text-muted-foreground" />
            <div class="space-y-1">
                <h2 class="font-medium">Belum ada board</h2>
                <p class="text-sm text-muted-foreground">
                    Buat board pertama Anda untuk mulai mengatur tugas.
                </p>
            </div>
            <Button variant="outline" @click="isCreateDialogOpen = true">
                <Plus />
                Board Baru
            </Button>
        </div>
    </div>

    <Dialog v-model:open="isCreateDialogOpen">
        <DialogContent>
            <form class="space-y-4" @submit.prevent="submit">
                <DialogHeader>
                    <DialogTitle>Board Baru</DialogTitle>
                    <DialogDescription>
                        Board akan dibuat dengan tiga kolom default.
                    </DialogDescription>
                </DialogHeader>

                <div class="grid gap-2">
                    <Label for="board-name">Nama board</Label>
                    <Input
                        id="board-name"
                        v-model="form.name"
                        placeholder="Contoh: Rilis Produk Mingguan"
                        autofocus
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="isCreateDialogOpen = false"
                    >
                        Batal
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        Buat Board
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
