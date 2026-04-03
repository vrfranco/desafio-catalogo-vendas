import { create } from 'zustand'

export interface Category {
  id: number
  name: string
}

export interface Product {
  id: number
  name: string
  description: string | null
  price: number
  image_url: string | null
  category_id: number | null
  category: Category
}

interface PaginationMeta {
  total: number
  per_page: number
  current_page: number
  last_page: number
}

interface ProductFilters {
  search: string
  order: 'asc' | 'desc'
  category: number | null
  per_page: number
  page: number
}

interface ProductState {
  products: Product[]
  meta: PaginationMeta | null
  filters: ProductFilters
  isLoading: boolean
  error: string | null
  setProducts: (products: Product[], meta: PaginationMeta) => void
  setFilters: (filters: Partial<ProductFilters>) => void
  setLoading: (isLoading: boolean) => void
  setError: (error: string | null) => void
}

const useProductStore = create<ProductState>()((set) => ({
  products: [],
  meta: null,
  filters: {
    search: '',
    order: 'asc',
    category: null,
    per_page: 9,
    page: 1,
  },
  isLoading: false,
  error: null,

  setProducts: (products, meta) =>
    set({ products, meta }),

  setFilters: (filters) =>
    set((state) => ({ filters: { ...state.filters, ...filters } })),

  setLoading: (isLoading) =>
    set({ isLoading }),

  setError: (error) =>
    set({ error }),
}))

export default useProductStore
