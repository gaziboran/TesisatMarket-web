"use strict";
var __createBinding = (this && this.__createBinding) || (Object.create ? (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    var desc = Object.getOwnPropertyDescriptor(m, k);
    if (!desc || ("get" in desc ? !m.__esModule : desc.writable || desc.configurable)) {
      desc = { enumerable: true, get: function() { return m[k]; } };
    }
    Object.defineProperty(o, k2, desc);
}) : (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    o[k2] = m[k];
}));
var __setModuleDefault = (this && this.__setModuleDefault) || (Object.create ? (function(o, v) {
    Object.defineProperty(o, "default", { enumerable: true, value: v });
}) : function(o, v) {
    o["default"] = v;
});
var __importStar = (this && this.__importStar) || (function () {
    var ownKeys = function(o) {
        ownKeys = Object.getOwnPropertyNames || function (o) {
            var ar = [];
            for (var k in o) if (Object.prototype.hasOwnProperty.call(o, k)) ar[ar.length] = k;
            return ar;
        };
        return ownKeys(o);
    };
    return function (mod) {
        if (mod && mod.__esModule) return mod;
        var result = {};
        if (mod != null) for (var k = ownKeys(mod), i = 0; i < k.length; i++) if (k[i] !== "default") __createBinding(result, mod, k[i]);
        __setModuleDefault(result, mod);
        return result;
    };
})();
var __awaiter = (this && this.__awaiter) || function (thisArg, _arguments, P, generator) {
    function adopt(value) { return value instanceof P ? value : new P(function (resolve) { resolve(value); }); }
    return new (P || (P = Promise))(function (resolve, reject) {
        function fulfilled(value) { try { step(generator.next(value)); } catch (e) { reject(e); } }
        function rejected(value) { try { step(generator["throw"](value)); } catch (e) { reject(e); } }
        function step(result) { result.done ? resolve(result.value) : adopt(result.value).then(fulfilled, rejected); }
        step((generator = generator.apply(thisArg, _arguments || [])).next());
    });
};
var __importDefault = (this && this.__importDefault) || function (mod) {
    return (mod && mod.__esModule) ? mod : { "default": mod };
};
Object.defineProperty(exports, "__esModule", { value: true });
exports.default = CartScreen;
const react_1 = __importStar(require("react"));
const react_native_1 = require("react-native");
const CartContext_1 = require("../context/CartContext");
const AuthContext_1 = require("../context/AuthContext");
const async_storage_1 = __importDefault(require("@react-native-async-storage/async-storage"));
const api_1 = require("../services/api");
function CartScreen() {
    const { cartItems, setCartItems } = (0, CartContext_1.useCart)();
    const { user } = (0, AuthContext_1.useAuth)();
    const [loading, setLoading] = (0, react_1.useState)(false);
    // Test için adres bilgisini ayarla
    (0, react_1.useEffect)(() => {
        const setTestAddress = () => __awaiter(this, void 0, void 0, function* () {
            yield async_storage_1.default.setItem('address', 'Test Adres, Test Mahallesi, Test Sokak No:1');
        });
        setTestAddress();
    }, []);
    const handleCompleteOrder = () => __awaiter(this, void 0, void 0, function* () {
        if (!user) {
            react_native_1.Alert.alert('Hata', 'Kullanıcı oturumu bulunamadı.');
            return;
        }
        try {
            setLoading(true);
            const address = yield async_storage_1.default.getItem('address');
            if (!address || address.trim() === '') {
                react_native_1.Alert.alert('Adres Gerekli', 'Sipariş verebilmek için önce adres girmeniz gerekiyor.');
                return;
            }
            for (const item of cartItems) {
                const orderData = {
                    userId: user.id,
                    productId: item.product.id,
                    quantity: item.quantity,
                    totalPrice: item.product.price * item.quantity,
                    address: address,
                };
                yield (0, api_1.createOrder)(orderData);
            }
            react_native_1.Alert.alert('Sipariş Onayı', 'Siparişiniz başarıyla onaylandı!');
            setCartItems([]);
        }
        catch (error) {
            console.error('Sipariş oluşturma hatası:', error);
            react_native_1.Alert.alert('Hata', 'Sipariş sırasında bir hata oluştu.');
        }
        finally {
            setLoading(false);
        }
    });
    const total = cartItems.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);
    return (<react_native_1.View style={styles.container}>
      {cartItems.length === 0 ? (<react_native_1.Text style={styles.emptyText}>Sepetiniz boş</react_native_1.Text>) : (<>
          {cartItems.map((item) => (<react_native_1.View key={item.product.id} style={styles.cartItem}>
              <react_native_1.Text style={styles.productName}>{item.product.name}</react_native_1.Text>
              <react_native_1.Text style={styles.quantity}>Adet: {item.quantity}</react_native_1.Text>
              <react_native_1.Text style={styles.price}>{item.product.price * item.quantity} TL</react_native_1.Text>
            </react_native_1.View>))}
          <react_native_1.View style={styles.footer}>
            <react_native_1.Text style={styles.totalText}>Toplam: {total.toFixed(2)} TL</react_native_1.Text>
            <react_native_1.TouchableOpacity style={[styles.checkoutButton, loading && styles.disabledButton]} onPress={handleCompleteOrder} disabled={loading}>
              {loading ? (<react_native_1.ActivityIndicator color="#fff"/>) : (<react_native_1.Text style={styles.checkoutButtonText}>Siparişi Tamamla</react_native_1.Text>)}
            </react_native_1.TouchableOpacity>
          </react_native_1.View>
        </>)}
    </react_native_1.View>);
}
const styles = react_native_1.StyleSheet.create({
    container: {
        flex: 1,
        padding: 20,
        backgroundColor: '#fff',
    },
    emptyText: {
        fontSize: 16,
        textAlign: 'center',
        marginTop: 20,
    },
    cartItem: {
        padding: 15,
        borderBottomWidth: 1,
        borderBottomColor: '#eee',
    },
    productName: {
        fontSize: 16,
        fontWeight: '500',
    },
    quantity: {
        fontSize: 14,
        color: '#666',
        marginTop: 5,
    },
    price: {
        fontSize: 16,
        fontWeight: '500',
        color: '#2ecc71',
        marginTop: 5,
    },
    footer: {
        padding: 20,
        borderTopWidth: 1,
        borderTopColor: '#eee',
    },
    totalText: {
        fontSize: 18,
        fontWeight: '600',
        marginBottom: 15,
    },
    checkoutButton: {
        backgroundColor: '#2ecc71',
        padding: 15,
        borderRadius: 8,
        alignItems: 'center',
    },
    disabledButton: {
        backgroundColor: '#95a5a6',
    },
    checkoutButtonText: {
        color: '#fff',
        fontSize: 16,
        fontWeight: '600',
    },
});
