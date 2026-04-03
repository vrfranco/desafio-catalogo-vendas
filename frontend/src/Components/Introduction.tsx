import { Box, InputAdornment, TextField, Typography } from "@mui/material";
import SearchIcon from '@mui/icons-material/Search'
import { useEffect, useRef } from "react";
import useProductStore from "../store/productStore";
import { useProducts } from "../hooks/useProducts";

export function Introduction() {
    const { data } = useProducts()
    const { filters, setFilters } = useProductStore()
    const searchRef = useRef<HTMLInputElement>(null)

    const products = data?.data ?? []

    useEffect(() => {
        
        if (filters.search === '') {
            searchRef.current?.focus()
        }

    }, [filters.search])

    if (filters.search !== '' && products?.length>=0) return null

    return (
        <Box
            sx={{
            background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            borderRadius: '16px',
            padding: '48px 32px',
            margin: '24px 0',
            display: 'flex',
            gap: 10,
            flexDirection: 'row',
            alignItems: 'center',
            justifyContent: 'center',
            }}
        >
            <Box sx={{ display: 'flex', flexDirection: 'column', gap: '5px'}}>

            <Typography sx={{ color: 'white', fontWeight: 300, fontSize: '1.3rem' }}>
                Isse é um simples
            </Typography>

            <Typography sx={{ color: 'white', fontWeight: 700, fontSize: '2.7rem' }}>
                Catálogo de Produtos
            </Typography>

            <TextField
                placeholder="Pesquise um produto..."
                variant="outlined"
                value={filters.search}
                onChange={(e) => setFilters({ search: e.target.value, page: 1 })}
                inputRef={searchRef}
                sx={{
                width: '100%',
                maxWidth: 480,
                backgroundColor: 'white',
                borderRadius: '50px',
                '& .MuiOutlinedInput-root': {
                    borderRadius: '50px',
                    '& fieldset': { border: 'none' },
                },
                }}
                slotProps={{
                input: {
                    startAdornment: (
                    <InputAdornment position="start">
                        <SearchIcon sx={{ color: 'grey.500' }} />
                    </InputAdornment>
                    ),
                },
                }}
            />
            </Box>

            <img src="/bag.png" alt="bag" style={{ width: 230, height: 230, objectFit: 'contain' }} />
        </Box>
    )
}