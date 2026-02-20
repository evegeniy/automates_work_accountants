<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-6">
        <NuxtLink
          to="/invoices"
          class="text-blue-600 hover:text-blue-800 text-sm font-medium"
        >
          ← Back to invoices
        </NuxtLink>
      </div>

      <div v-if="pending" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>

      <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-md p-4">
        <div class="flex">
          <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800">Error loading invoice</h3>
            <div class="mt-2 text-sm text-red-700">
              <p>{{ error.message }}</p>
            </div>
          </div>
        </div>
      </div>

      <div v-else-if="invoice" class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Invoice {{ invoice.number }}</h1>
            <StatusBadge :status="invoice.status" />
          </div>
        </div>

        <div class="px-6 py-5">
          <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
            <div>
              <dt class="text-sm font-medium text-gray-500">Supplier Name</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ invoice.supplier_name }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Supplier Tax ID</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ invoice.supplier_tax_id }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Net Amount</dt>
              <dd class="mt-1 text-sm text-gray-900">
                {{ formatCurrency(invoice.net_amount, invoice.currency) }}
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">VAT Amount</dt>
              <dd class="mt-1 text-sm text-gray-900">
                {{ formatCurrency(invoice.vat_amount, invoice.currency) }}
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Gross Amount</dt>
              <dd class="mt-1 text-lg font-semibold text-gray-900">
                {{ formatCurrency(invoice.gross_amount, invoice.currency) }}
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Currency</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ invoice.currency }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Issue Date</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.issue_date) }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Due Date</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.due_date) }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Created At</dt>
              <dd class="mt-1 text-sm text-gray-500">{{ formatDateTime(invoice.created_at) }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
              <dd class="mt-1 text-sm text-gray-500">{{ formatDateTime(invoice.updated_at) }}</dd>
            </div>
          </dl>
        </div>

        <div v-if="invoice && invoice.status === 'pending'" class="px-6 py-4 bg-gray-50 border-t border-gray-200">
          <button
            @click="handleEditClick"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Edit Invoice
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Invoice } from '~/types/invoice'

// Define page meta to prevent conflicts with edit route
definePageMeta({
  key: (route) => `invoice-view-${route.params.id}`,
})

const route = useRoute()
const router = useRouter()
const config = useRuntimeConfig()
const apiBaseUrl = config.public.apiBaseUrl

const invoiceId = route.params.id as string

// No need to check for edit route anymore - it's a separate page

const { data: invoiceResponse, pending, error } = await useFetch<{ data: Invoice }>(
  `${apiBaseUrl}/api/invoices/${invoiceId}`
)

const invoice = computed(() => invoiceResponse.value?.data)

const handleEditClick = async () => {
  if (!invoice.value) {
    console.error('Invoice is not loaded')
    return
  }
  const editUrl = `/invoices/edit/${invoice.value.id}`
  console.log('Navigating to edit page:', editUrl)
  try {
    await router.push(editUrl)
    // Force page reload if navigation doesn't work
    if (route.path !== editUrl) {
      window.location.href = editUrl
    }
  } catch (error) {
    console.error('Navigation error:', error)
    window.location.href = editUrl
  }
}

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

const formatDateTime = (dateTime: string): string => {
  return new Date(dateTime).toLocaleString('uk-UA', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>
