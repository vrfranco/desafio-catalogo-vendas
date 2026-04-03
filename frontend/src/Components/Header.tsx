import AppBar from '@mui/material/AppBar';
import Box from '@mui/material/Box';
import Toolbar from '@mui/material/Toolbar';
import Typography from '@mui/material/Typography';
import IconButton from '@mui/material/IconButton';
import { useCurrentUser } from '../hooks/useCurrentUser';
import { Avatar, Button, CircularProgress, Dialog, DialogActions, DialogContent, DialogContentText, DialogTitle, Menu, MenuItem } from '@mui/material';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQueryClient } from '@tanstack/react-query';
import useAuthStore from '../store/authStore';
import LoginIcon from '@mui/icons-material/Login';
import CategoryFormDialog from './CategoryFormDialog';
import ProductFormDialog from './ProductFormDialog';

export function Header() {

    const { data: user, isLoading } = useCurrentUser();
    const { clearAuth } = useAuthStore();
    const navigate = useNavigate();
    const queryClient = useQueryClient();

    const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
    const [logoutOpen, setLogoutOpen] = useState(false);
    const [categoryOpen, setCategoryOpen] = useState(false);
    const [productOpen, setProductOpen] = useState(false);
    const open = Boolean(anchorEl);

    const handleClick = (event: React.MouseEvent<HTMLButtonElement>) => {
        setAnchorEl(event.currentTarget);
    };
    const handleClose = () => {
        setAnchorEl(null);
    };
    const handleLogout = () => {
        setLogoutOpen(false);
        clearAuth();
        queryClient.setQueryData(['user'], null);
    };

    return (
        <>
        <AppBar position="static" color="transparent" elevation={0}>
            
            <Toolbar sx={{ justifyContent: 'space-between', marginTop: 3 }}>
            
                <Box sx={{display: 'flex', alignItems: 'center', gap: 2}}>                    

                    <IconButton size="small">
                        <Avatar sx={{ width: 32, height: 32 }}>D</Avatar>
                    </IconButton>                   

                    <Typography>(desafio)</Typography>

                </Box>

                <Box sx={{display: 'flex', alignItems: 'center', gap: 2}}>

                    {isLoading ? ( <CircularProgress size={18} /> ): (
                        <>

                            {user && (<Typography>{user?.name} ({user?.email})</Typography>)}
                            
                            {user && <IconButton
                                size="small"
                                aria-controls={open ? 'basic-menu' : undefined}
                                aria-haspopup="true"
                                aria-expanded={open ? 'true' : undefined}
                                onClick={handleClick}>
                                <Avatar sx={{ width: 32, height: 32 }}>{user.name[0].toUpperCase()}</Avatar>
                            </IconButton>}

                            {!user && <Button endIcon={<LoginIcon />} onClick={() => navigate('/login')}>Acessar / Cadastrar</Button>}

                            <Menu
                                id="basic-menu"
                                anchorEl={anchorEl}
                                open={open}
                                onClose={handleClose}
                                slotProps={{
                                    list: {'aria-labelledby': 'basic-button'},
                                }}>
                                <MenuItem onClick={() => { handleClose(); setProductOpen(true); }}>Cadastrar um Produto</MenuItem>
                                <MenuItem onClick={() => { handleClose(); setCategoryOpen(true); }}>Cadastrar uma Categoria</MenuItem>
                                <MenuItem onClick={() => { handleClose(); setLogoutOpen(true); }}>Sair da Conta</MenuItem>
                            </Menu>
                        </>
                    )}


                </Box>

            </Toolbar>
        </AppBar>

        <Dialog open={logoutOpen} onClose={() => setLogoutOpen(false)}>
            <DialogTitle>Sair da conta</DialogTitle>
            <DialogContent>
                <DialogContentText>
                    Tem certeza que deseja sair da sua conta?
                </DialogContentText>
            </DialogContent>
            <DialogActions>
                <Button onClick={() => setLogoutOpen(false)}>Cancelar</Button>
                <Button
                    variant="contained"
                    color="error"
                    disableElevation onClick={handleLogout}>
                    Sair
                </Button>
            </DialogActions>
        </Dialog>

        <CategoryFormDialog open={categoryOpen} onClose={() => setCategoryOpen(false)} />
        <ProductFormDialog open={productOpen} onClose={() => setProductOpen(false)} />
        </>
    );

}