<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem } from '@/types';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profil',
        href: editProfile(),
    },
    {
        title: 'Keamanan',
        href: editSecurity(),
    },
    {
        title: 'Tampilan',
        href: editAppearance(),
    },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div
        class="page-enter mx-auto w-full max-w-[1240px] px-5 py-8 md:px-10 md:py-12 lg:px-14"
    >
        <Heading
            title="Pengaturan"
            description="Kelola profil dan preferensi akun Anda."
        />

        <div class="grid gap-8 lg:grid-cols-[200px_minmax(0,1fr)] lg:gap-16">
            <aside>
                <nav
                    class="flex flex-row flex-wrap border-y border-rule lg:flex-col"
                    aria-label="Pengaturan"
                >
                    <Link
                        v-for="item in sidebarNavItems"
                        :key="toUrl(item.href)"
                        :href="item.href"
                        class="group flex items-center gap-2 border-rule px-3 py-3 text-sm transition-colors first:border-l-0 lg:border-b lg:border-l-0 lg:px-0"
                        :class="
                            isCurrentOrParentUrl(item.href)
                                ? 'font-medium text-brand'
                                : 'text-muted-foreground hover:text-ink'
                        "
                    >
                        <span
                            class="size-1.5"
                            :class="
                                isCurrentOrParentUrl(item.href)
                                    ? 'bg-brand'
                                    : 'border border-rule-strong'
                            "
                            aria-hidden="true"
                        />
                        {{ item.title }}
                    </Link>
                </nav>
            </aside>

            <section class="max-w-[680px] space-y-12">
                <slot />
            </section>
        </div>
    </div>
</template>
