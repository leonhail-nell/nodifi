<script setup lang="ts">
import { NodButton, NodMiniPage, NodMiniPageHeader, NodText } from '@positivegroup/nodifi-component-library';
</script>

<template>
    <NodMiniPage class="nod-m-6">
        <template #header>
            <NodMiniPageHeader title="Hello There!" />
        </template>
        <template #main>
            <NodText class="text-neutral-light-2" type="display3">Lorem Ipsum</NodText>
        </template>
        <template #footer>
            <NodButton text="Activate!" size="large" />
        </template>
    </NodMiniPage>
</template>
