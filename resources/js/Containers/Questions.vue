<script setup>
import { ref } from 'vue';

const props = defineProps({
  spmquestions: {
    type: Array,
    default() {
      return []
    }
  },
})

const spmMap = new Map();
for (let [index, q] of props.spmquestions.entries()) {
  if (spmMap.has(q.category.name)) {
    spmMap.get(q.category.name).push({ q: q, index: index });
  } else {
    spmMap.set(q.category.name, [{ q: q, index: index }]);
  }
}

const spmResult = ref(new Map());
for (let cat of spmMap.keys()) {
  spmResult.value.set(cat, 0);
}

const changeSpmResult = (category, value) => {
  const currentResult = spmResult.value.get(category);
  spmResult.value.set(category, currentResult + value);
}

const recalculateResult = (category) => {
  let checkedValue = 0;
  const categoryElement = document.querySelector(`#${category.replaceAll(' ', '_')}`);
  if (categoryElement) {
    const fieldsets = categoryElement.querySelectorAll('fieldset');
    fieldsets.forEach((f) => {
      const inputs = f.querySelectorAll('input');
      if (inputs) {
        const inputsArr = Array.from(inputs);
        checkedValue += +(inputsArr.find(i => i.checked)?.value || 0)
      }
    })
  }
  spmResult.value.set(category, checkedValue);
}

</script>

<template>
  <div class="grid grid-cols-1 gap-x-4 gap-y-6 px-4 md:px-10 md:gap-y-8">
    <div class="w-full grid grid-cols-1 gap-y-3 md:gap-y-6" v-for="(cat) in spmMap.keys()"
      :id="cat.replaceAll(' ', '_')">
      <div class="w-full flex items-end justify-between">
        <h3 class="w-full text-charcoal-gray font-semibold text-xl md:text-3xl">{{ cat }}</h3>
        <div class="flex items-end justify-end gap-x-2">
          <span class="text-charcoal-gray font-light text-sm md:text-base">Total:</span>
          <span class="text-charcoal-gray font-light text-base md:text-xl">{{ spmResult.get(cat) }}</span>
        </div>
      </div>
      <question v-for="(a) in spmMap.get(cat)" :idx="a.index" :question="a.q.question" :invert="!!a.q.invert"
        :onchange="recalculateResult.bind(this, cat)">
      </question>

    </div>
  </div>
</template>