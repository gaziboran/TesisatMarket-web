"use strict";
var __importDefault = (this && this.__importDefault) || function (mod) {
    return (mod && mod.__esModule) ? mod : { "default": mod };
};
Object.defineProperty(exports, "__esModule", { value: true });
const express_1 = __importDefault(require("express"));
const cartController_1 = require("../controllers/cartController");
const authMiddleware_1 = require("../middleware/authMiddleware");
const router = express_1.default.Router();
// Sepeti listele
router.get('/', authMiddleware_1.authenticateToken, cartController_1.getCart);
// Sepete ürün ekle
router.post('/', authMiddleware_1.authenticateToken, cartController_1.addToCart);
// Sepetten ürün sil
router.delete('/:id', authMiddleware_1.authenticateToken, cartController_1.removeFromCart);
// Sepet miktarını güncelle
router.patch('/:id', authMiddleware_1.authenticateToken, cartController_1.updateCartItem);
exports.default = router;
