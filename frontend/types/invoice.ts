export interface Invoice {
  id: number
  number: string
  supplier_name: string
  supplier_tax_id: string
  net_amount: number | string
  vat_amount: number | string
  gross_amount: number | string
  currency: string
  status: 'pending' | 'approved' | 'rejected'
  issue_date: string
  due_date: string
  created_at: string
  updated_at: string
}
