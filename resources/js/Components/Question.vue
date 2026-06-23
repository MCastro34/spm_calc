<script setup>
import { ref } from 'vue'

const props = defineProps({
  question: String,
  idx: Number,
  invert: {
    type: Boolean,
    default: false
  },
  onchange: {
    type: Function,
    default() {
      return () => { };
    }
  }
})

const answers = ref([
  {
    value: props.invert ? 4 : 1,
    label: "N",
  },
  {
    value: props.invert ? 3 : 2,
    label: "O",
  },
  {
    value: props.invert ? 2 : 3,
    label: "F",
  },
  {
    value: props.invert ? 1 : 4,
    label: "S",
  }
])

const onFieldsetChange = (ev) => {
  props.onchange();
}
</script>

<template>
  <div class="w-full flex flex-col items-center justify-between gap-y-2 md:flex-row md:gap-x-16">
    <p class="flex items-start justify-start gap-x-2 px-2 w-full text-base font-light text-charcoal-gray md:text-xl">
      <span class="font-medium w-8 shrink-0">{{ +props.idx + 1 }}.</span>
      {{ props.question }}
    </p>
    <fieldset class="w-full max-w-96 bg-charcoal-gray/10 rounded-xl p-2 grid grid-cols-4 gap-x-1 md:gap-x-2"
      :id="props.idx" @change="onFieldsetChange">
      <div class="w-full flex flex-col gap-y-2 items-center justify-center" v-for="a in answers">
        <input :id="props.idx + '-' + a.value" class="peer hidden" type="radio" :name="props.idx" :value="a.value" />
        <label :for="props.idx + '-' + a.value"
          class="w-full h-full flex items-center justify-center cursor-pointer select-none rounded-xl p-2 text-xs md:text-sm text-center text-charcoal-gray peer-checked:bg-gentle-lavender peer-checked:text-soft-white">
          {{ a.label }}
        </label>
      </div>
    </fieldset>
  </div>
</template>