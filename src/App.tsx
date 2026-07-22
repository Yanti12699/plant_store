import React, { useState, useEffect } from 'react';
import Navbar from './components/Navbar';
import CustomerShop from './components/CustomerShop';
import AdminPanel from './components/AdminPanel';
import CodeExplorer from './components/CodeExplorer';
import LoginScreen from './components/LoginScreen';

import {
  initialCategories,
  initialProducts,
  initialVouchers,
  initialOrders,
  initialArticles,
  initialFAQs,
  initialTestimonials,
  initialSettings
} from './data/mockData';

import { Category, Product, Voucher, Order, Article, FAQ, Testimonial, Settings } from './types/store';

export default function App() {
  // Authentication & Role setup
  const [isLoggedIn, setIsLoggedIn] = useState<boolean>(false);
  const [currentRole, setCurrentRole] = useState<'user' | 'admin'>('user');
  const [currentTab, setCurrentTab] = useState<string>('home');
  const [loadingSession, setLoadingSession] = useState<boolean>(true);

  // Central Database States
  const [categories, setCategories] = useState<Category[]>(initialCategories);
  const [products, setProducts] = useState<Product[]>(initialProducts);
  const [vouchers] = useState<Voucher[]>(initialVouchers);
  const [orders, setOrders] = useState<Order[]>(initialOrders);
  const [settings, setSettings] = useState<Settings>(initialSettings);

  // Customer states
  const [cart, setCart] = useState<{ id: number; qty: number }[]>([]);
  const [wishlist, setWishlist] = useState<number[]>([1, 3]);

  // Transition States
  const [tabLoading, setTabLoading] = useState(false);

  // Tab change indicator
  useEffect(() => {
    setTabLoading(true);
    const timer = setTimeout(() => {
      setTabLoading(false);
    }, 400);
    return () => clearTimeout(timer);
  }, [currentTab]);

  // Restore session on mount
  useEffect(() => {
    fetch('/api/me')
      .then((res) => res.json())
      .then((data) => {
        if (data.loggedIn && data.user) {
          localStorage.setItem('flora_active_user', JSON.stringify(data.user));
          setCurrentRole(data.user.role);
          setIsLoggedIn(true);
          setCurrentTab(data.user.role === 'admin' ? 'dashboard' : 'home');
        } else {
          localStorage.removeItem('flora_active_user');
          setIsLoggedIn(false);
        }
      })
      .catch((err) => {
        console.error('Error fetching session on mount:', err);
      })
      .finally(() => {
        setLoadingSession(false);
      });
  }, []);

  // Handle successful login
  const handleLogin = (role: 'user' | 'admin') => {
    setCurrentRole(role);
    setIsLoggedIn(true);
    setCurrentTab(role === 'admin' ? 'dashboard' : 'home');
  };

  // Handle logout
  const handleLogout = () => {
    fetch('/api/logout', { method: 'POST' })
      .then(() => {
        localStorage.removeItem('flora_active_user');
        setIsLoggedIn(false);
        setCart([]); // Clear cart on logout for clean separation
      })
      .catch((err) => {
        console.error('Error logging out:', err);
        // Fallback clear anyway
        localStorage.removeItem('flora_active_user');
        setIsLoggedIn(false);
        setCart([]);
      });
  };

  if (loadingSession) {
    return (
      <div className="min-h-screen bg-[#f5f5f0] flex flex-col items-center justify-center">
        <div className="flex flex-col items-center gap-3">
          <div className="w-12 h-12 border-4 border-[#5a5a40]/35 border-t-[#5a5a40] rounded-full animate-spin"></div>
          <p className="text-sm font-semibold text-[#5a5a40]">Memuat sesi...</p>
        </div>
      </div>
    );
  }

  if (!isLoggedIn) {
    return <LoginScreen onLogin={handleLogin} appName={settings.app_name} />;
  }

  return (
    <div className="min-vh-100 bg-[#f5f5f0] flex flex-col justify-between relative overflow-x-hidden">
      {/* 🍀 Tab Change Progress Indicator */}
      {tabLoading && (
        <div className="fixed top-0 left-0 right-0 h-1 bg-emerald-500 z-50 animate-pulse origin-left transition-all duration-300" style={{ transformOrigin: 'left' }} />
      )}

      <div>
        {/* Navigation Bar */}
        <Navbar
          currentRole={currentRole}
          currentTab={currentTab}
          setTab={setCurrentTab}
          onLogout={handleLogout}
          cartCount={cart.reduce((sum, item) => sum + item.qty, 0)}
          wishlistCount={wishlist.length}
          appName={settings.app_name}
        />

        {/* Dynamic Views Router */}
        <div className="py-4">
          {currentTab === 'code' ? (
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
              <CodeExplorer />
            </div>
          ) : currentRole === 'admin' ? (
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
              <AdminPanel
                categories={categories}
                setCategories={setCategories}
                products={products}
                setProducts={setProducts}
                orders={orders}
                setOrders={setOrders}
                settings={settings}
                setSettings={setSettings}
              />
            </div>
          ) : (
            <CustomerShop
              currentTab={currentTab}
              setTab={setCurrentTab}
              categories={categories}
              products={products}
              vouchers={vouchers}
              orders={orders}
              setOrders={setOrders}
              settings={settings}
              cart={cart}
              setCart={setCart}
              wishlist={wishlist}
              setWishlist={setWishlist}
              articles={initialArticles}
              faqs={initialFAQs}
              testimonials={initialTestimonials}
            />
          )}
        </div>
      </div>

      {/* Footer copyright */}
      <footer className="bg-slate-900 text-slate-400 text-xs py-8 border-t border-slate-800 text-center space-y-2 mt-auto">
        <p>&copy; 2026 FloraPremium Store. Atas Nama Rekening Pembayaran: <strong>{settings.bank_recipient}</strong>.</p>
        <p className="text-[10px] text-slate-500 font-medium">FloraPremium Store — Pusat Pembelanjaan Tanaman Hias Eksotis & Premium Terpercaya Indonesia.</p>
      </footer>
    </div>
  );
}
