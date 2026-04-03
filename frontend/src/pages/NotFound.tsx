import { useEffect } from 'react'

export default function NotFound() {
  useEffect(() => { document.title = 'Página não encontrada — Catálogo de Produtos' }, [])

  return <h1>404 – Page not found</h1>
}
