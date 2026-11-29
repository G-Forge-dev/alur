<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogo from '@/components/AppLogo.vue';
import BoardGlyph from '@/components/BoardGlyph.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { index as boardsIndex } from '@/routes/boards';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Papan',
        href: boardsIndex(),
        icon: BoardGlyph,
    },
];
</script>

<template>
    <Sidebar
        collapsible="icon"
        variant="sidebar"
        class="border-r border-sidebar-border"
    >
        <SidebarHeader
            class="px-3 pt-5 pb-7 group-data-[collapsible=icon]:px-2"
        >
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton
                        size="lg"
                        as-child
                        class="h-12 group-data-[collapsible=icon]:size-9! group-data-[collapsible=icon]:p-0! hover:bg-transparent data-[active=true]:bg-transparent"
                    >
                        <Link :href="boardsIndex()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="px-3 group-data-[collapsible=icon]:px-2">
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter
            class="border-t border-sidebar-border/70 p-3 group-data-[collapsible=icon]:p-2"
        >
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
