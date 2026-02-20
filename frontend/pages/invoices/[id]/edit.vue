<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-6">
        <NuxtLink
          :to="`/invoices/${invoiceId}`"
          class="text-blue-600 hover:text-blue-800 text-sm font-medium"
        >
          ← Back to invoice
        </NuxtLink>
      </div>

      <!-- Debug info -->
      <div class="mb-4 p-2 bg-gray-100 text-xs">
        <p>Route: {{ route.path }}</p>
        <p>Route Name: {{ route.name }}</p>
        <p>Route Params: {{ JSON.stringify(route.params) }}</p>
        <p>Invoice ID: {{ invoiceId }}</p>
        <p>Pending: {{ pending }}</p>
        <p>Error: {{ error ? JSON.stringify(error) : 'none' }}</p>
        <p>Invoice: {{ invoice ? 'loaded' : 'not loaded' }}</p>
        <p>API URL: {{ `${apiBaseUrl}/api/invoices/${invoiceId}` }}</p>
      </div>

      <div v-if="pending" class="flex flex-col justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
        <p class="mt-4 text-sm text-gray-500">Loading invoice...</p>
      </div>

      <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-md p-4">
        <div class="flex">
          <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800">Error loading invoice</h3>
            <div class="mt-2 text-sm text-red-700">
              <p>{{ error.message || error }}</p>
              <pre class="mt-2 text-xs">{{ JSON.stringify(error, null, 2) }}</pre>
            </div>
          </div>
        </div>
      </div>

      <div v-else-if="invoice && invoice.status !== 'pending'" class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Edit Invoice {{ invoice.number }}</h1>
            <StatusBadge :status="invoice.status" />
          </div>
        </div>
        <div class="px-6 py-5">
          <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
            <div class="flex">
              <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800">Form is locked</h3>
                <div class="mt-2 text-sm text-yellow-700">
                  <p>Only invoices with status "pending" can be edited. Current status: <strong>{{ invoice.status }}</strong></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-else-if="invoice" class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-blue-50">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Edit Invoice {{ invoice.number }}</h1>
              <p class="mt-1 text-sm text-gray-600">Modify invoice details below</p>
            </div>
            <StatusBadge :status="invoice.status" />
          </div>
        </div>

        <form @submit.prevent="onSubmit" class="px-6 py-5">
          <div class="space-y-6">
            <div>
              <label for="net_amount" class="block text-sm font-medium text-gray-700">
                Net Amount <span class="text-red-500">*</span>
              </label>
              <input
                id="net_amount"
                v-model="netAmount"
                v-bind="netAmountAttrs"
                type="number"
                step="0.01"
                min="0.01"
                @input="recalculateGross"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm disabled:bg-gray-100 disabled:cursor-not-allowed"
                :disabled="isSubmitting || isFormLocked"
                placeholder="0.00"
              />
              <ErrorMessage name="net_amount" class="mt-1 text-sm text-red-600" />
            </div>

            <div>
              <label for="vat_amount" class="block text-sm font-medium text-gray-700">
                VAT Amount <span class="text-red-500">*</span>
              </label>
              <input
                id="vat_amount"
                v-model="vatAmount"
                v-bind="vatAmountAttrs"
                type="number"
                step="0.01"
                min="0"
                @input="recalculateGross"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm disabled:bg-gray-100 disabled:cursor-not-allowed"
                :disabled="isSubmitting || isFormLocked"
                placeholder="0.00"
              />
              <ErrorMessage name="vat_amount" class="mt-1 text-sm text-red-600" />
            </div>

            <div>
              <label for="gross_amount" class="block text-sm font-medium text-gray-700">
                Gross Amount (calculated automatically)
              </label>
              <input
                id="gross_amount"
                v-model="grossAmount"
                v-bind="grossAmountAttrs"
                type="number"
                step="0.01"
                readonly
                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm sm:text-sm cursor-not-allowed"
                :disabled="true"
              />
              <ErrorMessage name="gross_amount" class="mt-1 text-sm text-red-600" />
            </div>

            <div>
              <label for="due_date" class="block text-sm font-medium text-gray-700">
                Due Date <span class="text-red-500">*</span>
              </label>
              <input
                id="due_date"
                v-model="dueDate"
                v-bind="dueDateAttrs"
                type="date"
                :min="invoice?.issue_date ? invoice.issue_date.split('T')[0] : undefined"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm disabled:bg-gray-100 disabled:cursor-not-allowed"
                :disabled="isSubmitting || isFormLocked"
              />
              <p v-if="invoice?.issue_date" class="mt-1 text-xs text-gray-500">
                Issue date: {{ invoice.issue_date.split('T')[0] }}
              </p>
              <ErrorMessage name="due_date" class="mt-1 text-sm text-red-600" />
            </div>

            <div v-if="submitError" class="bg-red-50 border border-red-200 rounded-md p-4">
              <p class="text-sm text-red-800">{{ submitError }}</p>
            </div>

            <div class="flex justify-end space-x-3">
              <NuxtLink
                :to="`/invoices/${invoiceId}`"
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                Cancel
              </NuxtLink>
              <button
                type="submit"
                :disabled="isSubmitting || isFormLocked"
                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="isSubmitting">Saving...</span>
                <span v-else>Save Changes</span>
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { z } from 'zod'
import { useForm, ErrorMessage } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import type { Invoice } from '~/types/invoice'

// Define page meta to ensure proper routing and prevent caching issues
definePageMeta({
  key: (route) => `invoice-edit-${route.params.id}`,
})

const route = useRoute()
const router = useRouter()
const config = useRuntimeConfig()
const apiBaseUrl = config.public.apiBaseUrl

// Extract invoice ID from route
const invoiceId = route.params.id as string

// Debug: log route changes
watch(() => route.path, (newPath) => {
  console.log('Edit page route changed to:', newPath)
  console.log('Route params:', route.params)
  console.log('Invoice ID:', invoiceId)
}, { immediate: true })

console.log('Edit page initialized with invoiceId:', invoiceId, 'route:', route.path, 'params:', route.params)

const { data: invoiceResponse, pending, error } = await useFetch<{ data: Invoice }>(
  `${apiBaseUrl}/api/invoices/${invoiceId}`
)

const invoice = computed(() => invoiceResponse.value?.data)

// Form is locked if status is not 'pending'
const isFormLocked = computed(() => {
  return invoice.value?.status !== 'pending'
})

// Validation schema with zod
const validationSchema = toTypedSchema(
  z.object({
    net_amount: z.coerce.number().min(0.01, 'Net amount must be greater than 0'),
    vat_amount: z.coerce.number().min(0, 'VAT amount must be 0 or greater'),
    gross_amount: z.coerce.number().min(0.01, 'Gross amount must be greater than 0'),
    due_date: z.string().min(1, 'Due date is required').refine(
      (date) => {
        if (!invoice.value) return true
        return new Date(date) >= new Date(invoice.value.issue_date)
      },
      {
        message: 'Due date must be greater than or equal to issue date',
      }
    ),
  })
)

const { handleSubmit, defineField, setValues } = useForm({
  validationSchema,
  initialValues: {
    net_amount: 0,
    vat_amount: 0,
    gross_amount: 0,
    due_date: '',
  },
})

const [netAmount, netAmountAttrs] = defineField('net_amount')
const [vatAmount, vatAmountAttrs] = defineField('vat_amount')
const [grossAmount, grossAmountAttrs] = defineField('gross_amount')
const [dueDate, dueDateAttrs] = defineField('due_date')

const isSubmitting = ref(false)
const submitError = ref<string | null>(null)

// Initialize form values when invoice is loaded
watch(invoice, (newInvoice) => {
  if (newInvoice) {
    const net = parseFloat(newInvoice.net_amount.toString())
    const vat = parseFloat(newInvoice.vat_amount.toString())
    const gross = parseFloat(newInvoice.gross_amount.toString())
    const formattedDueDate = newInvoice.due_date.includes('T') 
      ? newInvoice.due_date.split('T')[0] 
      : newInvoice.due_date
    
    // Set form values - this will automatically update the reactive fields
    setValues({
      net_amount: net,
      vat_amount: vat,
      gross_amount: gross,
      due_date: formattedDueDate,
    }, { validate: false })
  }
}, { immediate: true })

// Recalculate gross amount when net or vat changes
const recalculateGross = () => {
  if (isFormLocked.value) return
  
  const net = parseFloat(String(netAmount.value || 0))
  const vat = parseFloat(String(vatAmount.value || 0))
  grossAmount.value = Number((net + vat).toFixed(2))
}

const onSubmit = handleSubmit(async (values) => {
  if (isFormLocked.value) {
    submitError.value = 'Cannot submit: form is locked because invoice status is not pending'
    return
  }

  isSubmitting.value = true
  submitError.value = null

  try {
    await $fetch<{ data: Invoice }>(
      `${apiBaseUrl}/api/invoices/${invoiceId}`,
      {
        method: 'PUT',
        body: {
          net_amount: parseFloat(values.net_amount.toString()),
          vat_amount: parseFloat(values.vat_amount.toString()),
          gross_amount: parseFloat(values.gross_amount.toString()),
          due_date: values.due_date,
        },
      }
    )

    await router.push(`/invoices/${invoiceId}`)
  } catch (err: any) {
    submitError.value = err.data?.message || err.message || 'Failed to update invoice'
    console.error('Error updating invoice:', err)
  } finally {
    isSubmitting.value = false
  }
})
</script>
