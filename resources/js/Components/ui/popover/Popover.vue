<script setup>
import { Popover, PopoverContent, PopoverTrigger } from 'radix-vue'
import { cn } from '@/lib/utils'

defineOptions({
  inheritAttrs: false
})
</script>

<template>
  <Popover v-bind="$attrs">
    <slot />
  </Popover>
</template>

<script setup>
const props = defineProps({
  align: {
    type: String,
    default: 'center'
  },
  side: {
    type: String,
    default: 'bottom'
  },
  sideOffset: {
    type: Number,
    default: 4
  },
  alignOffset: {
    type: Number,
    default: 0
  }
})
</script>

<template>
  <PopoverContent
    :align="align"
    :side="side"
    :side-offset="sideOffset"
    :align-offset="alignOffset"
    :class="cn('z-50 w-72 rounded-md border bg-popover p-4 text-popover-foreground shadow-md outline-none data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2', $attrs.class ?? '')"
  >
    <slot />
  </PopoverContent>
</template>

<template>
  <PopoverTrigger v-bind="$attrs">
    <slot />
  </PopoverTrigger>
</template>
