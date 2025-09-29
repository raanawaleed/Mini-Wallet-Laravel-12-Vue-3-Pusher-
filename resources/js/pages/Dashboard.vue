<template>
    <div class="card p-4">
      <h2 class="text-lg font-semibold mb-2">Your wallet</h2>

      <div v-if="loading">Loading...</div>

      <div v-else>
        <div class="mb-4">
          <div class="text-sm text-gray-500">Balance</div>
          <div class="text-2xl font-mono">{{ formattedBalance }}</div>
        </div>

        <h3 class="font-medium mb-2">Recent activity</h3>
        <ul>
          <li v-for="entry in entries" :key="entry.id" class="mb-2">
            <div class="flex justify-between">
              <div>
                <div class="text-sm">{{ entry.entry_type }} • {{ entry.transfer?.uuid ?? '' }}</div>
                <div class="text-xs text-gray-500">{{ entry.created_at }}</div>
              </div>
              <div class="font-mono">{{ formatAmount(entry.amount) }}</div>
            </div>
          </li>
          <li v-if="entries.length === 0" class="text-gray-500">No transactions yet</li>
        </ul>
      </div>
    </div>
  </template>

  <script setup>
  import { ref, computed, onMounted } from 'vue';
  import axios from 'axios';
  import { useAuth } from '../composables/useAuth';

  const { STATE } = useAuth();
  const loading = ref(true);
  const entries = ref([]);
  const wallet = ref(null);

  function formatAmount(cents) {
    const sign = cents < 0 ? '-' : '';
    return `${sign}$${(Math.abs(cents) / 100).toFixed(2)}`;
  }

  const formattedBalance = computed(() => {
    if (!wallet.value) return '$0.00';
    return `$${(wallet.value.balance / 100).toFixed(2)}`;
  });

  async function fetchWallet() {
    loading.value = true;
    try {
      const res = await axios.get('/api/auth/user'); // returns user with wallet
      const user = res.data.user;
      wallet.value = user.wallet ?? null;

      // fetch entries for wallet if exists
      if (wallet.value) {
        const entriesRes = await axios.get(`/api/wallets/${wallet.value.id}/entries?limit=10`);
        entries.value = entriesRes.data.entries || [];
      }
    } finally {
      loading.value = false;
    }
  }

  onMounted(async () => {
    await fetchWallet();
  });
  </script>
