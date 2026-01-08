import React, { useEffect, useState } from 'react';
import axios from 'axios';

interface Product {
  id: number;
  name: string;
  description: string;
  price: number;
  image: string;
}

interface CartItem {
  id: number;
  product: Product;
  quantity: number;
}

const API_URL = 'http://localhost:3001/api/cart';

const CartPage: React.FC = () => {
  const [cartItems, setCartItems] = useState<CartItem[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // Kullanıcı token'ı localStorage'dan alınıyor (veya context'ten)
    const token = localStorage.getItem('token');
    if (!token) return;
    axios.get(API_URL, {
      headers: { Authorization: `Bearer ${token}` }
    })
      .then(res => setCartItems(res.data))
      .catch(() => setCartItems([]))
      .finally(() => setLoading(false));
  }, []);

  const total = cartItems.reduce((sum, item) => sum + item.product.price * item.quantity, 0);

  return (
    <div className="cart-container">
      <h1 className="cart-title">Sepetim</h1>
      {loading ? (
        <div className="cart-empty">Yükleniyor...</div>
      ) : cartItems.length === 0 ? (
        <div className="cart-empty">Sepetiniz boş</div>
      ) : (
        <>
          <div className="cart-list">
            {cartItems.map((item) => (
              <div className="cart-item" key={item.id}>
                <img src={item.product.image} alt={item.product.name} className="cart-img" />
                <div className="cart-info">
                  <div className="cart-name">{item.product.name}</div>
                  <div className="cart-desc">{item.product.description}</div>
                  <div className="cart-qty">Adet: {item.quantity}</div>
                  <div className="cart-price">{item.product.price * item.quantity} TL</div>
                </div>
              </div>
          ))}
          </div>
          <div className="cart-footer">
            <span className="cart-total">Toplam: {total.toFixed(2)} TL</span>
            <button className="cart-checkout">Siparişi Tamamla</button>
          </div>
        </>
      )}
    </div>
  );
};

export default CartPage; 