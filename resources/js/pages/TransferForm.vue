<template>
    <div class="card p-4">
      <h2 class="text-lg font-semibold mb-4">Send money</h2>

      <form @submit.prevent="submit">
        <label class="block mb-2">Recipient email</label>
        <input v-model="form.recipient_email" class="input mb-3" />

        <label class="block mb-2">Amount (USD)</label>
        <input v-model="form.amount" type="number" step="0.01" class="input mb-3" />

        <div class="flex gap-2">
          <button :disabled="submitting" class="btn">
            <span v-if="submitting">Sending…</span>
            <span v-else>Send</span>
          </button>
        </div>

        <div v-if="error" class="text-red-600 mt-3">{{ error }}</div>
        <div v-if="success" class="text-green-600 mt-3">{{ success }}</div>
      </form>
    </div>
  </template>

  <script setup>
  import { reactive, ref } from 'vue';
  import axios from 'axios';
  import { useAuth } from '../composables/useAuth';

  const { STATE } = useAuth();

  const form = reactive({
    recipient_email: '',
    amount: '',
  });

  const submitting = ref(false);
  const error = ref(null);
  const success = ref(null);

  function idempotencyKey() {
    // Use modern web API if available
    if (typeof crypto !== 'undefined' && crypto.randomUUID) {
      return crypto.randomUUID();
    }
    return String(Date.now()) + '-' + Math.random().toString(36).slice(2, 10);
  }

  async function submit() {
    error.value = null;
    success.value = null;
    submitting.value = true;

    try {
      const key = idempotencyKey();
      await axios.post('/api/transfers', {
        recipient_email: form.recipient_email,
        amount: form.amount,
      }, {
        headers: {
          'Idempotency-Key': key,
        }
      });

      success.value = 'Transfer submitted — you will be notified when it completes.';
      form.recipient_email = '';
      form.amount = '';
    } catch (err) {
      error.value = err?.response?.data?.message || 'Failed to send transfer';
    } finally {
      submitting.value = false;
    }
  }
  </script>

  <style scoped>
  .input { padding: .5rem; border: 1px solid #ddd; width: 100%; }
  .btn { padding: .5rem 1rem; background: #1a73e8; color: white; border-radius: 6px; }
  .card { border: 1px solid #eee; border-radius: 8px; }
  </style>
