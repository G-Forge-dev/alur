<script setup lang="ts">
import { router, useForm, usePage } from '@inertiajs/vue3';
import { Trash2, UserPlus } from '@lucide/vue';
import { computed, ref } from 'vue';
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
    destroy as destroyMember,
    store as storeMember,
} from '@/routes/boards/members';
import type { BoardMember } from '@/types';

const props = defineProps<{
    open: boolean;
    boardId: number;
    members: BoardMember[];
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const currentUserId = usePage().props.auth.user.id;
const inviteForm = useForm({ email: '' });
const memberToRemove = ref<BoardMember | null>(null);
const isRemoveDialogOpen = ref(false);

function submitInvite(): void {
    inviteForm.post(storeMember.url(props.boardId), {
        preserveScroll: true,
        onSuccess: () => inviteForm.reset(),
    });
}

function askToRemove(member: BoardMember): void {
    memberToRemove.value = member;
    isRemoveDialogOpen.value = true;
}

function removeMember(): void {
    if (!memberToRemove.value) {
        return;
    }

    router.delete(
        destroyMember.url({
            board: props.boardId,
            user: memberToRemove.value.id,
        }),
        {
            preserveScroll: true,
            onSuccess: () => {
                isRemoveDialogOpen.value = false;
                memberToRemove.value = null;
            },
        },
    );
}
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="border-rule bg-paper sm:max-w-lg">
            <DialogHeader class="space-y-1.5">
                <DialogTitle>Anggota papan</DialogTitle>
                <DialogDescription>
                    Undang pengguna terdaftar dan kelola akses papan ini.
                </DialogDescription>
            </DialogHeader>

            <form class="space-y-2" @submit.prevent="submitInvite">
                <Label for="invite-email">Undang lewat email</Label>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <Input
                        id="invite-email"
                        v-model="inviteForm.email"
                        type="email"
                        placeholder="nama@email.com"
                        class="sm:flex-1"
                    />
                    <Button type="submit" :disabled="inviteForm.processing">
                        <UserPlus class="size-4" />
                        Undang
                    </Button>
                </div>
                <InputError :message="inviteForm.errors.email" />
            </form>

            <div>
                <div
                    class="flex items-baseline justify-between border-t border-rule pt-4"
                >
                    <h3 class="text-sm font-medium">Daftar anggota</h3>
                    <span
                        class="font-mono text-[10px] tracking-[0.14em] text-muted-foreground uppercase"
                    >
                        {{ members.length }}
                    </span>
                </div>

                <ul class="mt-2 divide-y divide-rule border-t border-rule">
                    <li
                        v-for="member in members"
                        :key="member.id"
                        class="flex items-center justify-between gap-3 py-3.5"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span
                                class="flex size-8 shrink-0 items-center justify-center rounded-[6px] border border-rule bg-card font-mono text-[10px] text-ink"
                            >
                                {{
                                    member.name
                                        .split(' ')
                                        .map((part) => part[0])
                                        .slice(0, 2)
                                        .join('')
                                        .toUpperCase()
                                }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-[13px] font-medium">
                                    {{ member.name }}
                                </p>
                                <p
                                    class="truncate font-mono text-[10px] text-muted-foreground"
                                >
                                    {{ member.email }}
                                </p>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <RoleTag
                                :role="member.role"
                                class="hidden sm:inline-flex"
                            />
                            <Button
                                v-if="member.id !== currentUserId"
                                variant="ghost"
                                size="icon-sm"
                                :aria-label="`Hapus ${member.name}`"
                                @click="askToRemove(member)"
                            >
                                <Trash2 class="text-destructive" />
                            </Button>
                        </div>
                    </li>
                </ul>
            </div>
        </DialogContent>
    </Dialog>

    <AlertDialog v-model:open="isRemoveDialogOpen">
        <AlertDialogContent class="border-rule bg-paper">
            <AlertDialogHeader>
                <AlertDialogTitle>
                    Hapus {{ memberToRemove?.name }} dari board?
                </AlertDialogTitle>
                <AlertDialogDescription>
                    Anggota ini tidak akan bisa mengakses board lagi sampai
                    diundang kembali.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Batal</AlertDialogCancel>
                <AlertDialogAction
                    class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    @click="removeMember"
                >
                    Hapus anggota
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
