import { createApp } from 'vue';
import TasksList from './components/TasksList.vue';

const el = document.getElementById('app');

if (el) {
  let initialItens = [];

  if (el.dataset.itens) {
    try {
      const parsed = JSON.parse(el.dataset.itens);
      initialItens = Array.isArray(parsed) ? parsed : (Array.isArray(parsed?.data) ? parsed.data : []);
    } catch {
      initialItens = [];
    }
  }

  createApp(TasksList, {
    initialItens,
    endpoint: '../tarefas',
  }).mount(el);
}
