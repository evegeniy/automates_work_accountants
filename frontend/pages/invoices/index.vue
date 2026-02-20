<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Invoices</h1>
        <p class="mt-2 text-sm text-gray-600">List of all invoices</p>
      </div>

      <div v-if="pending" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>

      <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-md p-4">
        <div class="flex">
          <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800">Error loading invoices</h3>
            <div class="mt-2 text-sm text-red-700">
              <p>{{ error.message }}</p>
            </div>
          </div>
        </div>
      </div>

      <div v-else-if="invoices && invoices.length > 0" class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
          <li v-for="invoice in invoices" :key="invoice.id">
            <NuxtLink
              :to="`/invoices/${invoice.id}`"
              class="block hover:bg-gray-50 transition-colors"
            >
              <div class="px-4 py-4 sm:px-6">
                <div class="flex items-center justify-between">
                  <div class="flex items-center">
                    <p class="text-sm font-medium text-blue-600 truncate">
                      {{ invoice.number }}
                    </p>
                    <StatusBadge :status="invoice.status" class="ml-3" />
                  </div>
                  <div class="ml-2 flex-shrink-0 flex">
                    <p class="text-sm font-medium text-gray-900">
                      {{ formatCurrency(invoice.gross_amount, invoice.currency) }}
                    </p>
                  </div>
                </div>
                <div class="mt-2 sm:flex sm:justify-between">
                  <div class="sm:flex">
                    <p class="flex items-center text-sm text-gray-500">
                      {{ invoice.supplier_name }}
                    </p>
                  </div>
                  <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                    <p>Due: {{ formatDate(invoice.due_date) }}</p>
                  </div>
                </div>
              </div>
            </NuxtLink>
          </li>
        </ul>
      </div>

      <div v-else class="bg-white shadow rounded-md p-8 text-center">
        <p class="text-gray-500">No invoices found</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Invoice } from '~/types/invoice'

const config = useRuntimeConfig()
const apiBaseUrl = config.public.apiBaseUrl

const { data: response, pending, error } = await useFetch<{ data: Invoice[] }>(`${apiBaseUrl}/api/invoices`)

const invoices = computed(() => response.value?.data || [])

const formatCurrency = (amount: string | number, currency: string = 'UAH'): string => {
  const numAmount = typeof amount === 'string' ? parseFloat(amount) : amount
  return new Intl.NumberFormat('uk-UA', {
    style: 'currency',
    currency: currency,
  }).format(numAmount)
}

const formatDate = (date: string): string => {
  return new Date(date).toLocaleDateString('uk-UA', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>
