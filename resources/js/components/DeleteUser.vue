<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { useTemplateRef } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';

const passwordInput = useTemplateRef('passwordInput');
</script>

<template>
    <div class="space-y-5 border-t border-rule pt-8">
        <Heading
            variant="small"
            title="Hapus akun"
            description="Hapus akun Anda beserta seluruh datanya."
        />
        <p class="max-w-[62ch] text-sm leading-6 text-muted-foreground">
            Tindakan ini tidak dapat dibatalkan. Masukkan password untuk
            mengonfirmasi sebelum akun dihapus permanen.
        </p>

        <Dialog>
            <DialogTrigger as-child>
                <Button
                    variant="outline"
                    class="border-destructive/35 text-destructive hover:bg-destructive/5 hover:text-destructive"
                    data-test="delete-user-button"
                >
                    Hapus akun
                </Button>
            </DialogTrigger>
            <DialogContent class="border-rule bg-paper">
                <Form
                    v-bind="ProfileController.destroy.form()"
                    reset-on-success
                    @error="() => passwordInput?.focus()"
                    :options="{
                        preserveScroll: true,
                    }"
                    class="space-y-6"
                    v-slot="{ errors, processing, reset, clearErrors }"
                >
                    <DialogHeader class="space-y-3">
                        <DialogTitle
                            >Yakin ingin menghapus akun Anda?</DialogTitle
                        >
                        <DialogDescription>
                            Setelah akun dihapus, seluruh data Anda akan
                            terhapus permanen. Masukkan password untuk
                            mengonfirmasi.
                        </DialogDescription>
                    </DialogHeader>

                    <div class="grid gap-2">
                        <Label for="password" class="sr-only">Password</Label>
                        <PasswordInput
                            id="password"
                            name="password"
                            ref="passwordInput"
                            placeholder="Password"
                        />
                        <InputError :message="errors.password" />
                    </div>

                    <DialogFooter class="gap-2">
                        <DialogClose as-child>
                            <Button
                                variant="secondary"
                                @click="
                                    () => {
                                        clearErrors();
                                        reset();
                                    }
                                "
                            >
                                Batal
                            </Button>
                        </DialogClose>

                        <Button
                            type="submit"
                            variant="destructive"
                            :disabled="processing"
                            data-test="confirm-delete-user-button"
                        >
                            Hapus akun
                        </Button>
                    </DialogFooter>
                </Form>
            </DialogContent>
        </Dialog>
    </div>
</template>
