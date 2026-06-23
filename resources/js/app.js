import "./bootstrap";

import { createApp } from "vue";

import Counter from "./Components/Counter.vue";
import SpmHeader from "./Components/SpmHeader.vue";
import Question from "./Components/Question.vue";

import Questions from "./Containers/Questions.vue";

const app = createApp({});

app.component("questions", Questions);

app.component("Counter", Counter);

app.component("spm-header", SpmHeader);

app.component("question", Question);

app.mount("#app");
