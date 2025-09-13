<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { watch } from 'vue';
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import { ScrollArea } from "@/components/ui/scroll-area";
import { onMounted } from 'vue';
const props = defineProps<{
    conversations: Array<{
        id: number;
        type: string;
        name?: string;
        users: Array<{ id: number; name: string; avatar?: string }>;
        messages: Array<{ id: number; body: string; user_id: number }>;
    }>;
    auth: { user: { id: number; name: string } };
}>();

const selectedConversation = ref<any>(null);

function selectConversation(conv: any) {
    selectedConversation.value = conv;

    window.Echo.private(`chat.${selectedConversation.value.id}`)
        .listen('.MessageSent', (e: any) => {
            selectedConversation.value.messages.push(e.message);
        });
}


const form = useForm({
    body: "",
    type: "text", // default
});

onMounted(() => {
    if (!selectedConversation.value) return;

    window.Echo.channel(`chat.${selectedConversation.value.id}`)
        .listen('.MessageSent', (e: any) => {
            selectedConversation.value.messages.push(e.message);
        });
});

function sendMessage() {
    if (!form.body.trim() || !selectedConversation.value) return;

    form.post(`/chat/${selectedConversation.value.id}/messages`, {
        preserveScroll: true,
        onSuccess: () => form.reset("body"),
    });
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Chat', href: '/chat' },
];
</script>


<template>
    <Head title="Chat" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-[calc(100vh-100px)] flex-1 gap-4 p-4">
            <!-- Sidebar / Chat list -->
            <div class="w-1/4 border-r p-2 flex flex-col gap-2">
                <ScrollArea class="h-full">
                    <div
                        v-for="conv in conversations"
                        :key="conv.id"
                        @click="selectConversation(conv)"
                        :class="{
                            'bg-muted': selectedConversation?.id === conv.id,
                        }"
                        class="flex items-center gap-2 p-2 rounded cursor-pointer hover:bg-accent"
                    >
                        <!-- Avatar -->
                        <div
                            v-if="conv.type === 'private'"
                            class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center"
                        >
                            {{ conv.users[0]?.name?.charAt(0) }}
                        </div>
                        <div
                            v-else
                            class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white"
                        >
                            G
                        </div>
                        <!-- Title -->
                        <span class="truncate">
                            {{ conv.type === 'group' ? conv.name : conv.users.map(u => u.name).join(', ') }}
                        </span>
                    </div>
                </ScrollArea>
            </div>

            <!-- Chat window -->
            <div class="flex flex-1 flex-col justify-between">
                <!-- Messages -->
                <ScrollArea class="flex-1 overflow-y-auto p-2 flex flex-col gap-2">
                    <template v-if="selectedConversation">
                        <h2 class="font-semibold mb-2">
                            {{ selectedConversation.type === 'group'
                            ? selectedConversation.name
                            : selectedConversation.users.map(u => u.name).join(', ')
                            }}
                        </h2>
                        <div class="flex flex-col gap-2">
                            <div
                                v-for="msg in selectedConversation.messages"
                                :key="msg.id"
                                class="rounded-lg p-2 max-w-xs"
                                :class="msg.user_id === props.auth.user.id
                                  ? 'ml-auto bg-primary text-primary-foreground'
                                  : 'mr-auto bg-muted'"
                            >
                                <div v-if="selectedConversation.type === 'group'" class="text-xs text-muted-foreground mb-1">
                                    {{ msg.user?.name }}
                                </div>
                                <div>{{ msg.body }}</div>
                            </div>

                        </div>
                    </template>
                    <p v-else class="text-muted-foreground">Select a conversation</p>
                </ScrollArea>

                <!-- Input -->
                <div v-if="selectedConversation" class="mt-2 flex gap-2">
                    <Input
                        v-model="form.body"
                        placeholder="Type a message..."
                        class="flex-1"
                        @keyup.enter="sendMessage"
                    />
                    <Button @click="sendMessage" :disabled="form.processing">
                        <span v-if="form.processing">Sending...</span>
                        <span v-else>Send</span>
                    </Button>
                </div>

            </div>
        </div>
    </AppLayout>
</template>
