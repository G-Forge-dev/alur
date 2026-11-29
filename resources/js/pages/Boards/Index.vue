<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowUpRight, Plus } from '@lucide/vue';
import { computed, ref } from 'vue';
import RoleTag from '@/components/boards/RoleTag.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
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
                title: 'Papan',
                href: index(),
            },
        ],
    },
});

const props = defineProps<{
    boards: BoardSummary[];
}>();

const totalCards = computed(() =>
    props.boards.reduce((total, board) => total + board.cards_count, 0),
);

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
    <Head title="Papan" />

    <div
        class="page-enter mx-auto flex w-full max-w-[1240px] flex-1 flex-col px-5 py-8 md:px-10 md:py-12 lg:px-14"
    >
        <div
            class="grid flex-1 content-start gap-8 lg:grid-cols-[minmax(260px,320px)_minmax(0,1fr)] lg:gap-16"
        >
            <header class="self-start lg:sticky lg:top-10">
                <h1
                    class="max-w-[9ch] text-[42px] leading-[0.94] font-semibold tracking-[-0.035em] md:text-[56px]"
                >
                    Papan kerja
                </h1>
                <p
                    class="mt-5 max-w-[34ch] text-sm leading-6 text-muted-foreground"
                >
                    Tempat Anda menyusun pekerjaan, mengundang tim, dan menjaga
                    alur tetap terlihat.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <Button
                        class="h-10 px-4"
                        @click="isCreateDialogOpen = true"
                    >
                        <Plus class="size-4" />
                        Board baru
                    </Button>
                    <span
                        class="font-mono text-[10px] tracking-[0.16em] text-muted-foreground uppercase"
                    >
                        {{ boards.length }} papan
                    </span>
                </div>

                <div class="register-rule mt-10 h-px w-full bg-brand" />
                <p
                    class="mt-4 max-w-[34ch] text-xs leading-5 text-muted-foreground"
                >
                    Pemilik mengatur akses papan. Anggota menggerakkan kartu dan
                    kolom.
                </p>
            </header>

            <section aria-label="Daftar papan" class="min-w-0">
                <div
                    v-if="boards.length > 0"
                    class="grid grid-cols-[minmax(0,1fr)_28px] items-center gap-x-3 border-y border-rule py-2.5 font-mono text-[9px] tracking-[0.16em] text-muted-foreground uppercase sm:grid-cols-[minmax(0,1fr)_72px_72px_96px_28px]"
                >
                    <span>Papan</span>
                    <span class="hidden text-right sm:block">Kartu</span>
                    <span class="hidden text-right sm:block">Anggota</span>
                    <span class="hidden pl-4 sm:block">Peran</span>
                    <span aria-hidden="true" />
                </div>

                <Link
                    v-for="board in boards"
                    :key="board.id"
                    :href="show(board.id)"
                    class="group grid grid-cols-[minmax(0,1fr)_28px] items-center gap-x-3 border-b border-rule py-5 transition-colors duration-200 hover:bg-brand-soft/30 focus-visible:ring-2 focus-visible:ring-brand focus-visible:outline-none sm:grid-cols-[minmax(0,1fr)_72px_72px_96px_28px] sm:py-6"
                >
                    <div class="min-w-0">
                        <span
                            class="block truncate text-[22px] leading-[1.1] font-medium tracking-[-0.02em] transition-colors group-hover:text-brand sm:text-[28px]"
                        >
                            {{ board.name }}
                        </span>
                        <span
                            class="mt-2 flex flex-wrap items-center gap-2 sm:hidden"
                        >
                            <RoleTag :role="board.role" />
                            <span
                                class="font-mono text-[10px] tracking-[0.12em] text-muted-foreground uppercase"
                            >
                                {{ board.cards_count }} kartu ·
                                {{ board.members_count }} anggota
                            </span>
                        </span>
                    </div>
                    <span
                        class="hidden text-right font-mono text-[12px] text-ink-soft tabular-nums sm:block"
                    >
                        {{ board.cards_count }}
                    </span>
                    <span
                        class="hidden text-right font-mono text-[12px] text-ink-soft tabular-nums sm:block"
                    >
                        {{ board.members_count }}
                    </span>
                    <span class="hidden pl-4 sm:block">
                        <RoleTag :role="board.role" />
                    </span>
                    <ArrowUpRight
                        class="size-4 justify-self-end text-rule-strong transition-all duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-brand"
                    />
                </Link>

                <div
                    v-if="boards.length > 0"
                    class="flex items-center justify-between py-4 font-mono text-[9px] tracking-[0.16em] text-muted-foreground uppercase"
                >
                    <span>Total</span>
                    <span
                        >{{ totalCards }} kartu ·
                        {{ boards.length }} papan</span
                    >
                </div>

                <div v-else class="border-y border-rule py-12">
                    <p class="max-w-[52ch] text-lg leading-7">
                        Belum ada papan. Papan pertama dimulai dengan tiga
                        kolom: Akan Dikerjakan, Sedang Dikerjakan, dan Selesai.
                    </p>
                    <Button
                        variant="outline"
                        class="mt-6 h-10 px-4"
                        @click="isCreateDialogOpen = true"
                    >
                        <Plus class="size-4" />
                        Buat papan pertama
                    </Button>
                </div>
            </section>
        </div>
    </div>

    <Dialog v-model:open="isCreateDialogOpen">
        <DialogContent class="border-rule bg-paper sm:max-w-md">
            <form class="space-y-5" @submit.prevent="submit">
                <DialogHeader>
                    <DialogTitle>Board baru</DialogTitle>
                    <DialogDescription>
                        Tiga kolom default dibuat otomatis: Akan Dikerjakan,
                        Sedang Dikerjakan, dan Selesai.
                    </DialogDescription>
                </DialogHeader>

                <div class="grid gap-2">
                    <Label for="board-name">Nama board</Label>
                    <Input
                        id="board-name"
                        v-model="form.name"
                        placeholder="Rilis Produk Mingguan"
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
                        Buat board
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
