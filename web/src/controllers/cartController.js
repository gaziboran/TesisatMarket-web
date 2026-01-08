"use strict";
var __awaiter = (this && this.__awaiter) || function (thisArg, _arguments, P, generator) {
    function adopt(value) { return value instanceof P ? value : new P(function (resolve) { resolve(value); }); }
    return new (P || (P = Promise))(function (resolve, reject) {
        function fulfilled(value) { try { step(generator.next(value)); } catch (e) { reject(e); } }
        function rejected(value) { try { step(generator["throw"](value)); } catch (e) { reject(e); } }
        function step(result) { result.done ? resolve(result.value) : adopt(result.value).then(fulfilled, rejected); }
        step((generator = generator.apply(thisArg, _arguments || [])).next());
    });
};
Object.defineProperty(exports, "__esModule", { value: true });
exports.updateCartItem = exports.getCart = exports.removeFromCart = exports.addToCart = void 0;
const client_1 = require("@prisma/client");
const prisma = new client_1.PrismaClient();
const addToCart = (req, res) => __awaiter(void 0, void 0, void 0, function* () {
    try {
        const { productId, quantity, userId } = req.body;
        // Ürünün var olup olmadığını kontrol et
        const product = yield prisma.product.findUnique({
            where: { id: productId }
        });
        if (!product) {
            return res.status(404).json({ message: 'Ürün bulunamadı' });
        }
        // Kullanıcının var olup olmadığını kontrol et
        const user = yield prisma.user.findUnique({
            where: { id: userId }
        });
        if (!user) {
            return res.status(404).json({ message: 'Kullanıcı bulunamadı' });
        }
        // Sepette aynı üründen var mı kontrol et
        const existingCartItem = yield prisma.cart.findFirst({
            where: {
                AND: [
                    { userId: userId },
                    { productId: productId }
                ]
            }
        });
        if (existingCartItem) {
            // Varsa miktarı güncelle
            const updatedCart = yield prisma.cart.update({
                where: { id: existingCartItem.id },
                data: {
                    quantity: {
                        increment: quantity
                    }
                }
            });
            return res.json(updatedCart);
        }
        // Yoksa yeni ekle
        const newCartItem = yield prisma.cart.create({
            data: {
                userId,
                productId,
                quantity
            }
        });
        res.status(201).json(newCartItem);
    }
    catch (error) {
        console.error('Sepete ekleme hatası:', error);
        res.status(500).json({ message: 'Sepete eklenirken bir hata oluştu' });
    }
});
exports.addToCart = addToCart;
const removeFromCart = (req, res) => __awaiter(void 0, void 0, void 0, function* () {
    try {
        const { id } = req.params;
        yield prisma.cart.delete({
            where: { id: Number(id) }
        });
        res.json({ message: 'Ürün sepetten kaldırıldı' });
    }
    catch (error) {
        console.error('Sepetten silme hatası:', error);
        res.status(500).json({ message: 'Sepetten silinirken bir hata oluştu' });
    }
});
exports.removeFromCart = removeFromCart;
const getCart = (req, res) => __awaiter(void 0, void 0, void 0, function* () {
    var _a;
    try {
        const userId = (_a = req.user) === null || _a === void 0 ? void 0 : _a.id;
        console.log("JWT'den gelen userId:", userId);
        if (!userId) {
            return res.status(401).json({ message: 'Kullanıcı bulunamadı' });
        }
        const cartItems = yield prisma.cart.findMany({
            where: { userId: Number(userId) },
            include: {
                product: {
                    select: {
                        id: true,
                        name: true,
                        price: true,
                        image: true,
                        description: true
                    }
                }
            }
        });
        console.log("Sepet verisi:", cartItems);
        res.json(cartItems);
    }
    catch (error) {
        console.error('Sepet getirme hatası:', error);
        res.status(500).json({ message: 'Sepet bilgileri alınırken bir hata oluştu' });
    }
});
exports.getCart = getCart;
const updateCartItem = (req, res) => __awaiter(void 0, void 0, void 0, function* () {
    try {
        const { id } = req.params;
        const { quantity } = req.body;
        const cartItem = yield prisma.cart.findUnique({
            where: { id: Number(id) }
        });
        if (!cartItem) {
            return res.status(404).json({ message: 'Sepet öğesi bulunamadı' });
        }
        const updatedCartItem = yield prisma.cart.update({
            where: { id: Number(id) },
            data: { quantity },
            include: {
                product: {
                    select: {
                        id: true,
                        name: true,
                        price: true,
                        image: true,
                        description: true
                    }
                }
            }
        });
        res.json(updatedCartItem);
    }
    catch (error) {
        console.error('Sepet güncelleme hatası:', error);
        res.status(500).json({ message: 'Sepet güncellenirken bir hata oluştu' });
    }
});
exports.updateCartItem = updateCartItem;
