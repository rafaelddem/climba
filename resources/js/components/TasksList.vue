<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
  initialItens: {
    type: Array,
    default: () => [],
  },
  endpoint: {
    type: String,
    required: true,
  },
  statusOptions: {
    type: Array,
    default: () => [
      { value: 'pending', label: 'Pendente' },
      { value: 'completed', label: 'Concluído' },
    ],
  },
});

const itens = ref([...props.initialItens]);

const statusFiltro = ref('');
const buscaTexto = ref('');

const mostrarModal = ref(false);
const salvando = ref(false);
const erroSalvar = ref('');
const statusPadrao = props.statusOptions[0]?.value ?? 'pending';

const form = ref({
  title: '',
  description: '',
  date: '',
  status: statusPadrao,
});

function formatarStatus(valor) {
  const encontrado = props.statusOptions.find((op) => op.value === valor);
  return encontrado ? encontrado.label : valor;
}

function abrirModal() {
  erroSalvar.value = '';
  form.value = { title: '', description: '', date: '', status: statusPadrao };
  mostrarModal.value = true;
}

function fecharModal() {
  if (!salvando.value) {
    mostrarModal.value = false;
    erroSalvar.value = '';
  }
}

function obterCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

async function load() {
  const params = new URLSearchParams();

  if (statusFiltro.value.trim()) {
    params.set('status', statusFiltro.value.trim());
  }

  if (buscaTexto.value.trim()) {
    params.set('termo', buscaTexto.value.trim());
  }

  const query = params.toString();
  const url = query ? `${props.endpoint}/listar?${query}` : `${props.endpoint}/listar`;

  const response = await fetch(url, {
    headers: {
      Accept: 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
    },
  });

  if (!response.ok) {
    throw new Error(await extrairErro(response));
  }

  const payload = await response.json();
  itens.value = Array.isArray(payload?.data) ? payload.data : (Array.isArray(payload) ? payload : []);
}

async function extrairErro(response) {
  try {
    const data = await response.json();
    const primeiroCampo = data?.errors && Object.values(data.errors)[0];
    if (Array.isArray(primeiroCampo)) return primeiroCampo[0];
    return primeiroCampo || data?.message || 'Falha ao salvar o registro.';
  } catch {
    return 'Falha ao salvar o registro.';
  }
}

async function salvarRegistro() {
  salvando.value = true;
  erroSalvar.value = '';

  const payload = {
    title: form.value.title.trim(),
    description: form.value.description.trim() || null,
    date: form.value.date || null,
    status: form.value.status,
  };

  const headers = {
    'Content-Type': 'application/json',
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    ...(obterCsrfToken() ? { 'X-CSRF-TOKEN': obterCsrfToken() } : {}),
  };

  try {
    const response = await fetch(props.endpoint, {
      method: 'POST',
      headers,
      body: JSON.stringify(payload),
    });

    if (!response.ok) {
      throw new Error(await extrairErro(response));
    }

    const texto = await response.text();
    const parsed = texto ? JSON.parse(texto) : null;
    const criado = parsed?.data ?? parsed;

    if (criado && typeof criado === 'object' && !Array.isArray(criado)) {
      itens.value = [criado, ...itens.value];
    }

    mostrarModal.value = false;
  } catch (err) {
    erroSalvar.value = err?.message || 'Erro inesperado ao salvar.';
  } finally {
    salvando.value = false;
  }
}

onMounted(load);

</script>

<template>
  <section class="p-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-xl font-semibold">Registros</h1>
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-4 p-3 border rounded bg-gray-50">
      <select v-model="statusFiltro" class="border rounded px-3 py-1.5 text-sm bg-white">
        <option value="">Todos os status</option>
        <option v-for="op in statusOptions" :key="op.value" :value="op.value">
          {{ op.label }}
        </option>
      </select>

      <input
        v-model="buscaTexto"
        type="text"
        placeholder="Buscar..."
        class="border rounded px-3 py-1.5 text-sm bg-white flex-1 min-w-[180px]"
      />

      <button
        type="button"
        @click="load"
        class="px-3 py-1.5 text-sm border rounded bg-white hover:bg-gray-100 cursor-pointer"
      >
        Filtrar
      </button>

      <button
        type="button"
        @click="abrirModal"
        class="px-3 py-1.5 text-sm border rounded bg-blue-600 text-white hover:bg-blue-700 cursor-pointer"
      >
        Adicionar
      </button>
    </div>

    <p v-if="itens.length === 0" class="text-sm text-gray-500">
      Nenhum registro encontrado.
    </p>

    <ul v-else class="divide-y border rounded">
      <li v-for="item in itens" :key="item.id" class="p-4 flex items-start justify-between gap-4">
        <div class="space-y-1">
          <div class="font-medium">{{ item.title }}</div>
          <p v-if="item.description" class="text-sm text-gray-600 whitespace-pre-line">
            {{ item.description }}
          </p>
          <div v-if="item.date" class="text-xs text-gray-500">
            Data: {{ item.date }}
          </div>
        </div>
        <div class="flex items-center gap-3 shrink-0">
          <span v-if="item.status" class="text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-700">
            {{ formatarStatus(item.status) }}
          </span>
        </div>
      </li>
    </ul>

    <div
      v-if="mostrarModal"
      class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50"
    >
      <form
        @submit.prevent="salvarRegistro"
        class="bg-white border rounded-lg w-full max-w-md p-5 space-y-4"
      >
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold">Novo registro</h2>
          <button
            type="button"
            @click="fecharModal"
            :disabled="salvando"
            class="text-sm text-gray-500 hover:text-gray-800 cursor-pointer"
          >
            Fechar
          </button>
        </div>

        <div class="space-y-3">
          <div>
            <label class="block text-sm mb-1">Título (máx. 50 caracteres)</label>
            <input
              v-model="form.title"
              type="text"
              maxlength="50"
              required
              placeholder="Ex.: Revisar relatório"
              class="w-full border rounded px-3 py-1.5 text-sm"
            />
          </div>

          <div>
            <label class="block text-sm mb-1">Descrição (opcional)</label>
            <textarea
              v-model="form.description"
              rows="3"
              placeholder="Detalhes do registro..."
              class="w-full border rounded px-3 py-1.5 text-sm"
            ></textarea>
          </div>

          <div>
            <label class="block text-sm mb-1">Data (opcional)</label>
            <input
              v-model="form.date"
              type="date"
              class="w-full border rounded px-3 py-1.5 text-sm bg-white"
            />
          </div>

          <div>
            <label class="block text-sm mb-1">Status</label>
            <select
              v-model="form.status"
              required
              class="w-full border rounded px-3 py-1.5 text-sm bg-white"
            >
              <option v-for="op in statusOptions" :key="op.value" :value="op.value">
                {{ op.label }}
              </option>
            </select>
          </div>
        </div>

        <p v-if="erroSalvar" class="text-sm text-red-600">
          {{ erroSalvar }}
        </p>

        <div class="flex justify-end gap-2 pt-2">
          <button
            type="button"
            @click="fecharModal"
            :disabled="salvando"
            class="px-3 py-1.5 text-sm border rounded cursor-pointer disabled:opacity-50"
          >
            Cancelar
          </button>
          <button
            type="submit"
            :disabled="salvando"
            class="px-4 py-1.5 text-sm rounded bg-blue-600 text-white hover:bg-blue-700 cursor-pointer disabled:opacity-50"
          >
            {{ salvando ? 'Salvando...' : 'Salvar' }}
          </button>
        </div>
      </form>
    </div>
  </section>
</template>
