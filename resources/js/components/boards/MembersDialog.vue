<script setup lang="ts">
import { router, useForm, usePage } from '@inertiajs/vue3';
import { Mail, Trash2, UserPlus } from '@lucide/vue';
import { computed, ref } from 'vue';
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
        <DialogContent class="sm:max-w-lg">
            <DialogHeader>
                <DialogTitle>Anggota Board</DialogTitle>
                <DialogDescription>
                    Undang pengguna terdaftar dan kelola akses board.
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
                        <UserPlus />
                        Undang
                    </Button>
                </div>
                <InputError :message="inviteForm.errors.email" />
            </form>

            <div class="space-y-2">
                <h3 class="text-sm font-medium">
                    {{ members.length }} anggota
                </h3>
                <ul class="divide-y rounded-lg border">
                    <li
                        v-for="member in members"
                        :key="member.id"
                        class="flex items-center justify-between gap-3 p-3"
                    >
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="truncate text-sm font-medium">
                                    {{ member.name }}
                                </span>
                                <Badge
                                    :variant="
                                        member.role === 'owner'
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{
                                        member.role === 'owner'
                                            ? 'Pemilik'
                                            : 'Anggota'
                                    }}
                                </Badge>
                            </div>
                            <p
                                class="flex items-center gap-1 truncate text-xs text-muted-foreground"
                            >
                                <Mail class="size-3" />
                                {{ member.email }}
                            </p>
                        </div>

                        <Button
                            v-if="member.id !== currentUserId"
                            variant="ghost"
                            size="icon-sm"
                            :aria-label="`Hapus ${member.name}`"
                            @click="askToRemove(member)"
                        >
                            <Trash2 class="text-destructive" />
                        </Button>
                    </li>
                </ul>
            </div>
        </DialogContent>
    </Dialog>

    <AlertDialog v-model:open="isRemoveDialogOpen">
        <AlertDialogContent>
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
                    class="bg-destructive text-white hover:bg-destructive/90"
                    @click="removeMember"
                >
                    Hapus Anggota
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
