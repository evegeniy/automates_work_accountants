<template>
  <span
    :class="[
      'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
      statusClasses[status] || statusClasses.default
    ]"
  >
    {{ statusText }}
  </span>
</template>

<script setup lang="ts">
type InvoiceStatus = 'pending' | 'approved' | 'rejected'

const props = defineProps<{
  status: InvoiceStatus
}>()

const statusClasses: Record<InvoiceStatus | 'default', string> = {
  pending: 'bg-yellow-100 text-yellow-800',
  approved: 'bg-green-100 text-green-800',
  rejected: 'bg-red-100 text-red-800',
  default: 'bg-gray-100 text-gray-800',
}

const statusText = computed(() => {
  const texts: Record<InvoiceStatus, string> = {
    pending: 'Pending',
    approved: 'Approved',
    rejected: 'Rejected',
  }
  return texts[props.status] || props.status
})
</script>
