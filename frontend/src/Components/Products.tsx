import { Alert, Box, Button, Card, CardActionArea, CardContent, CardMedia, Chip, CircularProgress, Grid, InputAdornment, Pagination, Skeleton, Stack, TextField, Typography } from "@mui/material";
import SearchIcon from "@mui/icons-material/Search";
import { useEffect, useRef } from "react";
import { useNavigate } from "react-router-dom";
import { useCategories } from "../hooks/useCategories";
import { useProducts } from "../hooks/useProducts";
import useProductStore, { type Category, type Product } from "../store/productStore";
import useAuthStore from "../store/authStore";
import { useImport } from "../hooks/useImport";

export function Products({category}: {category?: Category}) {
    const { data, isLoading: isProductLoading } = useProducts()
    const { data: categoriesData, isLoading: isCategoryLoading } = useCategories()
    const { filters, setFilters } = useProductStore()
    const { isAuthenticated } = useAuthStore();
    const navigate = useNavigate()
    const searchRef = useRef<HTMLInputElement>(null)
    const { mutate: importData, isPending: isImporting, isSuccess: importSuccess, isError: importError } = useImport()

    useEffect(() => {
        
        if (filters.search !== '') {
            searchRef.current?.focus()
        }

    }, [filters.search])

    useEffect(() => {

        if (!category) {
            return;
        }

        setFilters({
            category: category.id,
            search: '',
        })

    }, [category]);

    const categories = categoriesData?.data ?? []
    const products = data?.data ?? []
    const meta = data?.meta

    const hasActiveFilters = filters.search !== '' || filters.category !== null
    const noResults = !isProductLoading && products.length === 0
    const systemEmpty = noResults && !hasActiveFilters

    const changeToProduct = (product: Product) => {

        navigate(`/products/${product.id}`)
        window.scrollTo({ top: 0, behavior: 'smooth' })
    }

    const WithoutProducts = () => {

        const CheckAuthentication = () => {

            if (!systemEmpty) {
                return <></>
            }

            if (isAuthenticated) {
                return (
                    <Box display={'flex'} flexDirection={'column'} alignItems={'center'} justifyContent={'center'} gap={2}>
                        {importSuccess && (
                            <Alert severity="success">Importação concluída com sucesso!</Alert>
                        )}
                        {importError && (
                            <Alert severity="error">Erro ao importar. Tente novamente.</Alert>
                        )}
                        <Button
                            variant="contained"
                            disableElevation
                            disabled={isImporting}
                            onClick={() => importData()}
                        >
                            {isImporting ? <CircularProgress size={20} color="inherit" /> : 'Importar produtos e categorias'}
                        </Button>
                    </Box>
                )
            }

            return (
                <>
                    <Typography fontSize={14} margin={1}>Faça o login/cadastro para adicionar um produto/categoria</Typography>
                    <Button variant="contained" disableElevation onClick={() => navigate('/login')}>Continuar</Button>
                </>
            )
        }
        
        //Não há produtos cadastrados

        if ((products.length>0 && !isProductLoading)
            || (filters.search !== '' && isProductLoading)
            || (filters.search !== '' && products.length==0)) {
            return <></>
        }

        return (

            <Box alignContent={'center'} display={'flex'} flexDirection={'column'}>
                <Box textAlign={'center'}>
                    <Typography fontSize={20} fontWeight={900}>Parece que não há produtos cadastrados</Typography>
                    <CheckAuthentication/>
                </Box>
            </Box>
        )        
    }

    const Product = ({product}: {product: any}) => {
        return (
            <Grid key={product.id} size={4}>
                <Card elevation={0} sx={{
                    backgroundColor: 'rgba(200,200,200,.1)',
                    margin: 0,
                    padding: 0
                }}>
                    <CardActionArea onClick={() => changeToProduct(product)}>
                        <CardMedia
                            sx={{ height: 160 }}
                            image={product?.image_url ?? 'https://via.placeholder.com/300x160?text=Sem+imagem'}
                            title={product.name}
                        />
                        <CardContent>
                            <Typography component="div" sx={{
                                fontWeight: 400,
                                fontSize: '.7rem',
                                marginBottom: '2px',
                                textTransform: 'uppercase'
                            }}>{product.category?.name ?? 'Sem categoria'}</Typography>

                            <Typography component="div" sx={{
                                fontWeight: 900,
                                fontSize: '1.3rem',
                                overflow: 'hidden',
                                textOverflow: 'ellipsis',
                                display: '-webkit-box',
                                WebkitLineClamp: 2,
                                WebkitBoxOrient: 'vertical',
                            }}>{product.name}</Typography>

                            <Typography component="div" sx={{ fontWeight: 900, fontSize: '1.3rem' }} color="primary">
                                R$ {Number(product.price).toFixed(2)}
                            </Typography>
                        </CardContent>
                    </CardActionArea>
                </Card>
            </Grid>
        )
    }

    return (
        <>
            <Box sx={{
                background: 'white',
                borderRadius: '16px',
                padding: '30px',
                gap: 10,
                flexDirection: 'row',
                alignItems: 'center',
                justifyContent: 'center',
            }}>

                {categories.length > 0 ? (
                    <Box>
                        {filters.search !== '' && (
                            <Box sx={{ display: 'flex', alignItems: 'center', gap: 1, mb: 1 }}>
                                <TextField
                                    placeholder="Pesquise um produto..."
                                    size="small"
                                    value={filters.search}
                                    onChange={(e) => setFilters({ search: e.target.value, page: 1 })}
                                    inputRef={searchRef}
                                    slotProps={{
                                        input: {
                                            startAdornment: (
                                                <InputAdornment position="start">
                                                    <SearchIcon fontSize="small" />
                                                </InputAdornment>
                                            ),
                                        },
                                    }}
                                    sx={{ width: 280, '& .MuiOutlinedInput-root': { borderRadius: '999px' } }}
                                />
                                {!isProductLoading && (
                                    <Typography sx={{ fontWeight: 500, fontSize: '0.95rem', color: 'text.secondary' }}>
                                        Encontrou {meta?.total ?? 0} {meta?.total === 1 ? 'item' : 'itens'}...
                                    </Typography>
                                )}
                            </Box>
                        )}

                        {filters.search === '' && !category && (
                            <Box sx={{
                                display: 'flex',
                                alignItems: 'center',
                                gap: 1,
                                overflowX: 'auto',
                                flexWrap: 'nowrap',
                                pb: 0.5,
                                '&::-webkit-scrollbar': { height: 4 },
                                '&::-webkit-scrollbar-track': { background: 'transparent' },
                                '&::-webkit-scrollbar-thumb': { background: '#ccc', borderRadius: 4 },
                            }}>
                                {isCategoryLoading ? (
                                    <Typography fontSize={14} color="text.secondary">Carregando categorias...</Typography>
                                ) : (
                                    <>
                                        <Chip
                                            label="Todos"
                                            color={filters.category === null ? 'primary' : 'default'}
                                            onClick={() => setFilters({ category: null, page: 1 })}
                                        />
                                        {categories.map((category: any) => (
                                            <Chip
                                                key={category.id}
                                                label={category.name}
                                                color={filters.category === category.id ? 'primary' : 'default'}
                                                onClick={() => setFilters({ category: category.id, page: 1 })}
                                            />
                                        ))}
                                    </>
                                )}
                            </Box>
                        )}

                        {category && (
                            <Typography fontSize={14} color="text.secondary">
                                Produtos relacionados a essa categoria
                            </Typography>
                        )}
                    </Box>
                ):''}

                {products.length > 0 ? (
                    <Box sx={{ flexGrow: 1, marginTop: 2 }}>
                        <Grid container spacing={2}>

                            {isProductLoading
                                ? [...Array(6).keys()].map((i) => (
                                    <Grid key={i} size={4}>
                                        <Skeleton variant="rounded" height={280} />
                                    </Grid>
                                ))
                                : products.map((product: any) => (
                                    <Product product={product} />
                                ))
                            }

                        </Grid>
                    </Box>
                ): ''}

                <WithoutProducts></WithoutProducts>

            </Box>

            {meta && meta.last_page > 1 && (
                <Stack spacing={2} justifyContent="center" alignItems="center" margin={3}>
                    <Pagination
                        count={meta.last_page}
                        page={filters.page}
                        onChange={(_, page) => {
                            setFilters({ page })
                            window.scrollTo({ top: 0, behavior: 'smooth' })
                        }}
                    />
                </Stack>
            )}

        </>
    )
}