<script setup lang="ts">
import { NodButton, NodMiniPage, NodMiniPageHeader, NodText } from '@positivegroup/nodifi-component-library';
</script>

<template>
         <NodMiniPage class="nod-m-6">
        <template v-slot:header>
          <NodMiniPageHeader title="Hello There!"/>
        </template>
        <template v-slot:main>
          <NodText class="text-neutral-light-2" type="display3">Lorem Ipsum</NodText>
        </template>
        <template v-slot:footer>
            <NodButton
              text="Activate!"
              size="large"
            />
        </template>
      </NodMiniPage>
</template>
