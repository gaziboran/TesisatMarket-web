import express from 'express';
import { addToCart, removeFromCart, getCart, updateCartItem } from '../controllers/cartController';
import { authenticateToken } from '../middleware/authMiddleware';

const router = express.Router();

// Sepeti listele
router.get('/', authenticateToken, getCart);

// Sepete ürün ekle
router.post('/', authenticateToken, addToCart);

// Sepetten ürün sil
router.delete('/:id', authenticateToken, removeFromCart);

// Sepet miktarını güncelle
router.patch('/:id', authenticateToken, updateCartItem);

export default router; 