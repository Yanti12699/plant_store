import React, { useState, useMemo, useRef } from 'react';
import { motion } from 'motion/react';
import { 
  TrendingUp, BarChart2, Folder, Leaf, ClipboardList, Settings, Database, 
  Plus, Edit, Trash2, Check, CheckCircle2, Truck, RefreshCw, Save, Eye, FileText, Image, Upload, BookOpen
} from 'lucide-react';
import { Product, Category, Order, Settings as StoreSettings, Article } from '../types/store';

interface AdminPanelProps {
  categories: Category[];
  setCategories: React.Dispatch<React.SetStateAction<Category[]>>;
  products: Product[];
  setProducts: React.Dispatch<React.SetStateAction<Product[]>>;
  orders: Order[];
  setOrders: React.Dispatch<React.SetStateAction<Order[]>>;
  settings: StoreSettings;
  setSettings: React.Dispatch<React.SetStateAction<StoreSettings>>;
  articles: Article[];
  setArticles: React.Dispatch<React.SetStateAction<Article[]>>;
}

const generateDemoReceipt = (order: Order, type: string) => {
  const dateStr = new Date().toLocaleString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit'
  }) + ' WIB';
  const rrn = 'RRN-' + Math.floor(100000000000 + Math.random() * 900000000000);
  const transId = 'TXN-' + Math.floor(10000000 + Math.random() * 90000000);
  
  let primaryColor = '#005caa'; // BCA Blue
  let logoText = 'm-BCA';
  let bannerText = 'M-TRANSFER BERHASIL';
  
  const typeUpper = type.toUpperCase();
  if (typeUpper.includes('MANDIRI')) {
    primaryColor = '#1a3d7c'; // Mandiri Blue
    logoText = "Livin' Mandiri";
    bannerText = 'TRANSFER BERHASIL';
  } else if (typeUpper.includes('BRI')) {
    primaryColor = '#00539c'; // BRI Blue
    logoText = 'BRImo';
    bannerText = 'TRANSFER BERHASIL';
  } else if (typeUpper.includes('BNI')) {
    primaryColor = '#f05a28'; // BNI Orange
    logoText = 'BNI Mobile';
    bannerText = 'TRANSFER BERHASIL';
  } else if (typeUpper.includes('CIMB')) {
    primaryColor = '#e11d48'; // CIMB Red
    logoText = 'OCTO Mobile';
    bannerText = 'TRANSFER BERHASIL';
  } else if (typeUpper.includes('PERMATA')) {
    primaryColor = '#af1680'; // Permata Violet
    logoText = 'PermataMobile';
    bannerText = 'TRANSFER BERHASIL';
  } else if (typeUpper.includes('DANA')) {
    primaryColor = '#108ee9'; // DANA Blue
    logoText = 'DANA';
    bannerText = 'TRANSAKSI BERHASIL';
  } else if (typeUpper.includes('OVO')) {
    primaryColor = '#4c2a86'; // OVO Purple
    logoText = 'OVO';
    bannerText = 'TRANSAKSI BERHASIL';
  } else if (typeUpper.includes('GOPAY')) {
    primaryColor = '#00a5cf'; // GoPay Teal
    logoText = 'GoPay';
    bannerText = 'TRANSAKSI BERHASIL';
  } else if (typeUpper.includes('SHOPEEPAY')) {
    primaryColor = '#ee4d2d'; // ShopeePay Orange
    logoText = 'ShopeePay';
    bannerText = 'TRANSAKSI BERHASIL';
  } else if (typeUpper.includes('QRIS')) {
    primaryColor = '#a21caf'; // QRIS Magenta/Purple
    logoText = 'QRIS';
    bannerText = 'PEMBAYARAN QRIS BERHASIL';
  }

  const svg = `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 580" width="100%" height="100%">
      <!-- Background Card -->
      <rect width="420" height="580" fill="#ffffff" rx="24" stroke="#e2e8f0" stroke-width="2"/>
      <rect width="420" height="135" fill="${primaryColor}" rx="24"/>
      <!-- Top rounded rectangle to mask top corners -->
      <path d="M 0 24 A 24 24 0 0 1 24 0 L 396 0 A 24 24 0 0 1 420 24 L 420 135 L 0 135 Z" fill="${primaryColor}"/>
      
      <!-- Bank/Provider Header -->
      <text x="30" y="45" fill="#ffffff" font-family="system-ui, sans-serif" font-size="22" font-weight="900" letter-spacing="1">${logoText}</text>
      <text x="30" y="72" fill="#e2e8f0" font-family="system-ui, sans-serif" font-size="11" font-weight="600" letter-spacing="1.5">FLORA PREMIUM RETAIL</text>
      
      <!-- Status Badge -->
      <rect x="30" y="90" width="180" height="24" fill="#ffffff" rx="12" fill-opacity="0.2"/>
      <circle cx="42" cy="102" r="5" fill="#4ade80"/>
      <text x="54" y="106" fill="#ffffff" font-family="system-ui, sans-serif" font-size="10" font-weight="bold" letter-spacing="0.5">${bannerText}</text>
      
      <!-- Ticket Cutouts (Receipt Look) -->
      <circle cx="0" cy="155" r="12" fill="#f5f5f0"/>
      <circle cx="420" cy="155" r="12" fill="#f5f5f0"/>
      <line x1="20" y1="155" x2="400" y2="155" stroke="#e2e8f0" stroke-width="2" stroke-dasharray="6 6"/>
      
      <!-- Receipt Info Grid -->
      <g font-family="system-ui, sans-serif" font-size="12">
        <!-- Date and Time -->
        <text x="30" y="195" fill="#94a3b8" font-weight="700" font-size="10" letter-spacing="0.5">WAKTU TRANSAKSI</text>
        <text x="30" y="215" fill="#1e293b" font-weight="bold">${dateStr}</text>
        
        <!-- Transaction Codes -->
        <text x="30" y="255" fill="#94a3b8" font-weight="700" font-size="10" letter-spacing="0.5">NOMOR INVOICE / ID TRANSAKSI</text>
        <text x="30" y="275" fill="#1e293b" font-weight="bold" font-family="monospace">${order.order_code} (${transId})</text>
        
        <!-- Reference Numbers -->
        <text x="30" y="315" fill="#94a3b8" font-weight="700" font-size="10" letter-spacing="0.5">NOMOR REFERENSI (RRN)</text>
        <text x="30" y="335" fill="#1e293b" font-weight="bold" font-family="monospace">${rrn}</text>
        
        <!-- Receiver -->
        <text x="30" y="375" fill="#94a3b8" font-weight="700" font-size="10" letter-spacing="0.5">PENERIMA TRANSFER</text>
        <text x="30" y="395" fill="#1e293b" font-weight="bold">SITI NURBAYANTI (FLORA PREMIUM STORE)</text>
        
        <!-- Sender / Customer -->
        <text x="30" y="435" fill="#94a3b8" font-weight="700" font-size="10" letter-spacing="0.5">NAMA PENGIRIM</text>
        <text x="30" y="455" fill="#1e293b" font-weight="bold" font-size="13">${order.recipient_name}</text>
      </g>
      
      <line x1="30" y1="485" x2="390" y2="485" stroke="#f1f5f9" stroke-width="2"/>
      
      <!-- Total Amount -->
      <text x="30" y="515" fill="#94a3b8" font-family="system-ui, sans-serif" font-weight="700" font-size="10" letter-spacing="0.5">JUMLAH TRANSFER LUNAS</text>
      <text x="30" y="548" fill="${primaryColor}" font-family="system-ui, sans-serif" font-size="26" font-weight="900" font-style="normal">Rp${order.total_payment.toLocaleString('id-ID')}</text>
      
      <!-- Success Stamp/Seal inside receipt -->
      <g transform="translate(290, 480) rotate(-12)" opacity="0.85">
        <rect x="0" y="0" width="100" height="42" fill="none" stroke="#22c55e" stroke-width="3" rx="8"/>
        <text x="50" y="18" fill="#22c55e" font-family="system-ui, sans-serif" font-size="10" font-weight="900" text-anchor="middle" letter-spacing="1">SUCCESS</text>
        <text x="50" y="32" fill="#22c55e" font-family="system-ui, sans-serif" font-size="9" font-weight="800" text-anchor="middle" letter-spacing="0.5">LUNAS / PAID</text>
      </g>
    </svg>
  `;
  return `data:image/svg+xml;utf8,${encodeURIComponent(svg)}`;
};

export default function AdminPanel({
  categories,
  setCategories,
  products,
  setProducts,
  orders,
  setOrders,
  settings,
  setSettings,
  articles,
  setArticles
}: AdminPanelProps) {
  const [activeSubTab, setActiveSubTab] = useState<'dashboard' | 'products' | 'categories' | 'orders' | 'settings' | 'flashsale' | 'education'>('dashboard');

  // Product CRUD states
  const [editingProduct, setEditingProduct] = useState<Product | null>(null);
  const [newProdName, setNewProdName] = useState('');
  const [newProdCategory, setNewProdCategory] = useState(1);
  const [newProdPrice, setNewProdPrice] = useState(250000);
  const [newProdStock, setNewProdStock] = useState(10);
  const [newProdDesc, setNewProdDesc] = useState('');
  const [newProdCare, setNewProdCare] = useState('');
  const [newProdImage, setNewProdImage] = useState('');
  const [newProdImagePreview, setNewProdImagePreview] = useState<string | null>(null);
  const [newProdBest, setNewProdBest] = useState(false);
  const [newProdPrem, setNewProdPrem] = useState(false);
  const [newProdFlash, setNewProdFlash] = useState(false);
  const [newProdFlashPrice, setNewProdFlashPrice] = useState(150000);
  const fileInputRef = useRef<HTMLInputElement>(null);

  // Category CRUD states
  const [editingCategory, setEditingCategory] = useState<Category | null>(null);
  const [newCatName, setNewCatName] = useState('');

  // Settings form states
  const [setAppName, setSetAppName] = useState(settings.app_name);
  const [setRecipient, setSetRecipient] = useState(settings.bank_recipient);
  const [setBca, setSetBca] = useState(settings.bank_account_no);
  const [setFlatFee, setSetFlatFee] = useState(settings.shipping_cost_flat);
  const [setQris, setSetQris] = useState(settings.qris_url);

  // Education CRUD states
  const [editingArticle, setEditingArticle] = useState<Article | null>(null);
  const [newArtTitle, setNewArtTitle] = useState('');
  const [newArtContent, setNewArtContent] = useState('');
  const [newArtImage, setNewArtImage] = useState('');
  const [newArtImagePreview, setNewArtImagePreview] = useState<string | null>(null);
  const [newArtAuthor, setNewArtAuthor] = useState('Admin');
  const [newArtPublished, setNewArtPublished] = useState(true);
  const artFileInputRef = useRef<HTMLInputElement>(null);

  // Flash sale settings local states
  const [flashSaleActive, setFlashSaleActive] = useState(settings.flash_sale_active ?? true);
  const [flashSaleStartTime, setFlashSaleStartTime] = useState(() => {
    if (settings.flash_sale_start_time) {
      return settings.flash_sale_start_time.substring(0, 16);
    }
    return '';
  });
  const [flashSaleEndTime, setFlashSaleEndTime] = useState(() => {
    if (settings.flash_sale_end_time) {
      return settings.flash_sale_end_time.substring(0, 16);
    }
    return '2026-07-13T10:00';
  });

  // Order update tracking states
  const [selectedOrderToEdit, setSelectedOrderToEdit] = useState<Order | null>(null);
  const [tempResi, setTempResi] = useState('');
  const [viewingReceipt, setViewingReceipt] = useState<Order | null>(null);

  // Financial statistics
  const totalRevenue = useMemo(() => {
    return orders.filter(o => o.payment_status === 'paid').reduce((sum, o) => sum + o.total_payment, 0);
  }, [orders]);

  const stats = useMemo(() => {
    return {
      revenue: totalRevenue,
      totalOrders: orders.length,
      lowStock: products.filter(p => p.stock <= 3).length,
      categoriesCount: categories.length
    };
  }, [totalRevenue, orders, products, categories]);

  // Calculate dynamic monthly performance (Revenue & Profit in IDR)
  const monthlyData = useMemo(() => {
    // We have all 12 months: Jan to Des
    // Start with 0 base value so that the chart strictly displays actual sold items/pemasukan
    const baseData = [
      { month: 'Jan', revenue: 0, profit: 0 },
      { month: 'Feb', revenue: 0, profit: 0 },
      { month: 'Mar', revenue: 0, profit: 0 },
      { month: 'Apr', revenue: 0, profit: 0 },
      { month: 'Mei', revenue: 0, profit: 0 },
      { month: 'Jun', revenue: 0, profit: 0 },
      { month: 'Jul', revenue: 0, profit: 0 },
      { month: 'Agu', revenue: 0, profit: 0 },
      { month: 'Sep', revenue: 0, profit: 0 },
      { month: 'Okt', revenue: 0, profit: 0 },
      { month: 'Nov', revenue: 0, profit: 0 },
      { month: 'Des', revenue: 0, profit: 0 },
    ];

    // Let's add actual user orders dynamically to the corresponding month
    orders.forEach(order => {
      if (order.payment_status === 'paid') {
        const date = new Date(order.created_at);
        const monthIndex = date.getMonth(); // 0 = Jan, 1 = Feb, 2 = Mar, 3 = Apr, etc.
        
        if (monthIndex >= 0 && monthIndex <= 11) {
          baseData[monthIndex].revenue += order.total_payment;
          // Simulated 45% net profit margin from actual sales
          baseData[monthIndex].profit += Math.round(order.total_payment * 0.45);
        }
      }
    });

    return baseData;
  }, [orders]);

  const maxVal = useMemo(() => {
    const highest = Math.max(...monthlyData.map(d => d.revenue), 5000000);
    // Round to nearest 1,000,000 above the highest
    return Math.ceil(highest / 1000000) * 1000000;
  }, [monthlyData]);

  const chartPoints = useMemo(() => {
    const revenuePoints = monthlyData.map((d, idx) => {
      const x = 60 + idx * 80;
      const y = 170 - (d.revenue / maxVal) * 150;
      return { x, y, value: d.revenue };
    });

    const profitPoints = monthlyData.map((d, idx) => {
      const x = 60 + idx * 80;
      const y = 170 - (d.profit / maxVal) * 150;
      return { x, y, value: d.profit };
    });

    const createPath = (points: { x: number; y: number }[]) => {
      return points.reduce((acc, p, idx) => {
        return idx === 0 ? `M ${p.x} ${p.y}` : `${acc} L ${p.x} ${p.y}`;
      }, '');
    };

    const createAreaPath = (points: { x: number; y: number }[]) => {
      if (points.length === 0) return '';
      const start = points[0];
      const end = points[points.length - 1];
      const linePath = createPath(points);
      return `${linePath} L ${end.x} 170 L ${start.x} 170 Z`;
    };

    return {
      revenueLine: createPath(revenuePoints),
      revenueArea: createAreaPath(revenuePoints),
      revenuePoints,
      profitLine: createPath(profitPoints),
      profitArea: createAreaPath(profitPoints),
      profitPoints,
    };
  }, [monthlyData, maxVal]);

  // Handle local file upload for product image
  const handleImageFileUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    
    // Validate file type
    if (!file.type.startsWith('image/')) {
      alert('Hanya file gambar yang diperbolehkan (JPG, PNG, WEBP, GIF).');
      return;
    }
    
    // Validate file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
      alert('Ukuran file maksimal 5MB.');
      return;
    }
    
    const reader = new FileReader();
    reader.onloadend = () => {
      const dataUrl = reader.result as string;
      setNewProdImage(dataUrl);
      setNewProdImagePreview(dataUrl);
    };
    reader.readAsDataURL(file);
  };

  // Clear uploaded image
  const handleClearUploadedImage = () => {
    setNewProdImage('');
    setNewProdImagePreview(null);
    if (fileInputRef.current) {
      fileInputRef.current.value = '';
    }
  };

  // API helper functions
  const apiCall = async (url: string, options: RequestInit = {}) => {
    try {
      const res = await fetch(url, {
        headers: { 'Content-Type': 'application/json' },
        ...options
      });
      const data = await res.json();
      return data;
    } catch (err) {
      console.error(`API Error (${url}):`, err);
      return null;
    }
  };

  // Product Save/Update — syncs with backend API
  const handleSaveProduct = async () => {
    const prodData = {
      id: editingProduct?.id || 0,
      category_id: Number(newProdCategory),
      name: newProdName,
      price: Number(newProdPrice),
      stock: Number(newProdStock),
      description: newProdDesc,
      care_instructions: newProdCare,
      image_url: newProdImage || 'https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=600',
      is_best_seller: newProdBest,
      is_premium: newProdPrem,
      is_flash_sale: newProdFlash,
      flash_sale_price: newProdFlash ? Number(newProdFlashPrice) : null
    };

    const result = await apiCall('/api/products', {
      method: 'POST',
      body: JSON.stringify(prodData)
    });

    if (result) {
      if (editingProduct) {
        // update local state
        setProducts(prev => prev.map(p => p.id === editingProduct.id ? { ...p, ...result } : p));
        setEditingProduct(null);
      } else {
        // add new product to local state
        setProducts(prev => [result, ...prev]);
      }
    }

    // reset form
    setNewProdName('');
    setNewProdDesc('');
    setNewProdCare('');
    setNewProdImage('');
    setNewProdImagePreview(null);
    setNewProdBest(false);
    setNewProdPrem(false);
    setNewProdFlash(false);
    if (fileInputRef.current) fileInputRef.current.value = '';
  };

  const startEditProduct = (p: Product) => {
    setEditingProduct(p);
    setNewProdName(p.name);
    setNewProdCategory(p.category_id);
    setNewProdPrice(p.price);
    setNewProdStock(p.stock);
    setNewProdDesc(p.description);
    setNewProdCare(p.care_instructions);
    setNewProdImage(p.image_url);
    setNewProdImagePreview(null);
    setNewProdBest(p.is_best_seller);
    setNewProdPrem(p.is_premium);
    setNewProdFlash(p.is_flash_sale);
    setNewProdFlashPrice(p.flash_sale_price || 150000);
    if (fileInputRef.current) fileInputRef.current.value = '';
  };

  const handleDeleteProduct = async (id: number) => {
    const result = await apiCall(`/api/products/${id}`, { method: 'DELETE' });
    if (result) {
      setProducts(prev => prev.filter(p => p.id !== id));
    }
  };

  // Category Save/Update — syncs with backend API
  const handleSaveCategory = async () => {
    if (editingCategory) {
      const result = await apiCall(`/api/categories/${editingCategory.id}`, {
        method: 'PUT',
        body: JSON.stringify({ name: newCatName, description: editingCategory.description || '' })
      });
      if (result) {
        setCategories(prev => prev.map(c => c.id === editingCategory.id ? { ...c, ...result } : c));
        setEditingCategory(null);
      }
    } else {
      const result = await apiCall('/api/categories', {
        method: 'POST',
        body: JSON.stringify({ name: newCatName, description: '' })
      });
      if (result) {
        setCategories(prev => [...prev, result]);
      }
    }
    setNewCatName('');
  };

  const handleDeleteCategory = async (id: number) => {
    const result = await apiCall(`/api/categories/${id}`, { method: 'DELETE' });
    if (result) {
      setCategories(prev => prev.filter(c => c.id !== id));
    }
  };

  // Education Article handlers
  const handleArticleImageUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    if (!file.type.startsWith('image/')) {
      alert('Hanya file gambar yang diperbolehkan (JPG, PNG, WEBP, GIF).');
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      alert('Ukuran file maksimal 5MB.');
      return;
    }
    const reader = new FileReader();
    reader.onloadend = () => {
      const dataUrl = reader.result as string;
      setNewArtImage(dataUrl);
      setNewArtImagePreview(dataUrl);
    };
    reader.readAsDataURL(file);
  };

  const handleClearArticleImage = () => {
    setNewArtImage('');
    setNewArtImagePreview(null);
    if (artFileInputRef.current) artFileInputRef.current.value = '';
  };
  const handleSaveSettings = async () => {
    const newSettings = {
      app_name: setAppName,
      bank_recipient: setRecipient,
      bank_account_no: setBca,
      qris_url: setQris,
      shipping_cost_flat: Number(setFlatFee)
    };
    const result = await apiCall('/api/settings', {
      method: 'PUT',
      body: JSON.stringify(newSettings)
    });
    if (result) {
      setSettings(prev => ({ ...prev, ...result }));
    }
  };

  const handleSaveFlashSaleSettings = async () => {
    const result = await apiCall('/api/settings', {
      method: 'PUT',
      body: JSON.stringify({
        flash_sale_active: flashSaleActive,
        flash_sale_start_time: flashSaleStartTime ? new Date(flashSaleStartTime).toISOString() : '',
        flash_sale_end_time: flashSaleEndTime ? new Date(flashSaleEndTime).toISOString() : ''
      })
    });
    if (result) {
      setSettings(prev => ({ ...prev, ...result }));
    }
  };

  const handleToggleProductFlashSale = async (productId: number) => {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    const nextActive = !product.is_flash_sale;
    const updatedPrice = nextActive ? Math.round(product.price * 0.8) : null;
    
    const result = await apiCall('/api/products', {
      method: 'POST',
      body: JSON.stringify({
        id: productId,
        is_flash_sale: nextActive,
        flash_sale_price: updatedPrice
      })
    });
    if (result) {
      setProducts(prev => prev.map(p => p.id === productId ? { ...p, ...result } : p));
    }
  };

  const handleUpdateProductFlashPrice = async (productId: number, price: number) => {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    const result = await apiCall('/api/products', {
      method: 'POST',
      body: JSON.stringify({
        id: productId,
        flash_sale_price: price
      })
    });
    if (result) {
      setProducts(prev => prev.map(p => p.id === productId ? { ...p, ...result } : p));
    }
  };

  const applyQuickDiscount = (productId: number, originalPrice: number, percent: number) => {
    const discounted = Math.round(originalPrice * (1 - percent / 100));
    handleUpdateProductFlashPrice(productId, discounted);
  };

  // Update order status workflow — syncs with backend API
  const handleUpdateOrderStatus = async (orderId: number, nextStatus: 'processing' | 'shipped' | 'completed', resiNum?: string) => {
    const order = orders.find(o => o.id === orderId);
    if (!order) return;

    const updateData: any = {
      order_status: nextStatus,
      tracking_number: resiNum || order.tracking_number
    };
    if (nextStatus === 'completed') {
      updateData.payment_status = 'paid';
    }

    const result = await apiCall(`/api/orders/${orderId}`, {
      method: 'PUT',
      body: JSON.stringify(updateData)
    });
    if (result) {
      setOrders(prev => prev.map(o => o.id === orderId ? { ...o, ...result } : o));
    }
    setSelectedOrderToEdit(null);
  };

  const handleVerifyPayment = async (orderId: number) => {
    const result = await apiCall(`/api/orders/${orderId}`, {
      method: 'PUT',
      body: JSON.stringify({ payment_status: 'paid', order_status: 'processing' })
    });
    if (result) {
      setOrders(prev => prev.map(o => o.id === orderId ? { ...o, ...result } : o));
    }
  };

  return (
    <div className="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden min-h-[550px] flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-slate-100">
      
      {/* Left Sidebar Menu */}
      <aside className="w-full md:w-64 bg-slate-50/50 p-6 flex flex-col gap-1.5 shrink-0">
        <div className="text-slate-400 uppercase text-[10px] font-bold tracking-widest mb-4 px-2">KENDALI ADMINISTRATOR</div>
        
        <button
          onClick={() => setActiveSubTab('dashboard')}
          className={`w-full text-left px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ${
            activeSubTab === 'dashboard' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'
          }`}
        >
          <BarChart2 className="w-4 h-4" /> Ikhtisar Penjualan
        </button>

        <button
          onClick={() => setActiveSubTab('products')}
          className={`w-full text-left px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ${
            activeSubTab === 'products' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'
          }`}
        >
          <Leaf className="w-4 h-4" /> Kelola Produk
        </button>

        <button
          onClick={() => setActiveSubTab('flashsale')}
          className={`w-full text-left px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ${
            activeSubTab === 'flashsale' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'
          }`}
        >
          <TrendingUp className="w-4 h-4" /> Kelola Flash Sale
          {products.filter(p => p.is_flash_sale).length > 0 && (
            <span className="ml-auto bg-red-500 text-white px-1.5 py-0.5 rounded text-[9px] font-black">
              {products.filter(p => p.is_flash_sale).length} promo
            </span>
          )}
        </button>

        <button
          onClick={() => setActiveSubTab('categories')}
          className={`w-full text-left px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ${
            activeSubTab === 'categories' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'
          }`}
        >
          <Folder className="w-4 h-4" /> Kelola Kategori
        </button>

        <button
          onClick={() => setActiveSubTab('orders')}
          className={`w-full text-left px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ${
            activeSubTab === 'orders' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'
          }`}
        >
          <ClipboardList className="w-4 h-4" /> Kelola Pesanan
          {orders.filter(o => o.payment_status === 'pending').length > 0 && (
            <span className="ml-auto bg-amber-500 text-slate-950 px-1.5 py-0.5 rounded text-[9px] font-black">
              {orders.filter(o => o.payment_status === 'pending').length} baru
            </span>
          )}
        </button>

        <button
          onClick={() => setActiveSubTab('education')}
          className={`w-full text-left px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ${
            activeSubTab === 'education' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'
          }`}
        >
          <BookOpen className="w-4 h-4" /> Edukasi Perawatan
          {articles.length > 0 && (
            <span className="ml-auto bg-blue-500 text-white px-1.5 py-0.5 rounded text-[9px] font-black">
              {articles.length}
            </span>
          )}
        </button>

        <button
          onClick={() => setActiveSubTab('settings')}
          className={`w-full text-left px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ${
            activeSubTab === 'settings' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'
          }`}
        >
          <Settings className="w-4 h-4" /> Pengaturan Website
        </button>
      </aside>

      {/* Right Content Area */}
      <div className="flex-1 p-6 sm:p-8 overflow-x-hidden">

        {/* SUBTAB: DASHBOARD OVERVIEW */}
        {activeSubTab === 'dashboard' && (
          <div className="space-y-8">
            <div className="flex justify-between items-center flex-wrap gap-4">
              <div>
                <h2 className="text-xl font-bold font-serif text-slate-900">Dashboard Utama Siti Nurbayanti</h2>
                <p className="text-xs text-slate-500 mt-0.5">Analisis omset transaksi & kontrol stok pergudangan botanical.</p>
              </div>
              <div className="text-xs text-slate-400 font-medium font-mono">Real-time PHP API Simulation</div>
            </div>

            {/* Stats Cards Row */}
            <div className="grid grid-cols-1 sm:grid-cols-4 gap-6">
              <div className="bg-slate-50 p-5 rounded-2xl border border-slate-100/50 space-y-2">
                <span className="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Omset Penjualan</span>
                <span className="block text-xl font-black text-slate-900 font-mono">Rp{stats.revenue.toLocaleString('id-ID')}</span>
                <span className="text-[9px] font-bold text-emerald-600 flex items-center gap-0.5"><TrendingUp className="w-3 h-3" /> +14.2% Bulan ini</span>
              </div>
              <div className="bg-slate-50 p-5 rounded-2xl border border-slate-100/50 space-y-2">
                <span className="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pesanan Masuk</span>
                <span className="block text-xl font-black text-slate-900 font-mono">{stats.totalOrders} Transaksi</span>
                <span className="text-[9px] font-bold text-slate-400">Terbuka 24 Jam</span>
              </div>
              <div className="bg-slate-50 p-5 rounded-2xl border border-slate-100/50 space-y-2">
                <span className="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Stok Hampir Habis</span>
                <span className={`block text-xl font-black font-mono ${stats.lowStock > 0 ? 'text-red-500' : 'text-slate-950'}`}>{stats.lowStock} Varietas</span>
                <span className="text-[9px] font-bold text-slate-400">Batas stok kritis &lt; 3</span>
              </div>
              <div className="bg-slate-50 p-5 rounded-2xl border border-slate-100/50 space-y-2">
                <span className="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori Aktif</span>
                <span className="block text-xl font-black text-slate-900 font-mono">{stats.categoriesCount} Spesies</span>
                <span className="text-[9px] font-bold text-slate-400">Kelompok taksonomi</span>
              </div>
            </div>

            {/* Custom High-Fidelity SVG Sales & Profit Chart */}
            <div className="bg-white border border-slate-100 p-6 rounded-2xl space-y-4">
              <div className="flex justify-between items-center flex-wrap gap-2">
                <div>
                  <span className="block text-xs font-bold text-slate-400 uppercase tracking-wider">Grafik Kinerja Bulanan (Nusantara Flora)</span>
                  <p className="text-[10px] text-slate-400">Tren omset penjualan dan keuntungan bersih (rupiah) terhitung secara dinamis.</p>
                </div>
                {/* Legend */}
                <div className="flex items-center gap-4 text-[10px] font-bold">
                  <div className="flex items-center gap-1.5">
                    <span className="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                    <span className="text-slate-600">Total Omset</span>
                  </div>
                  <div className="flex items-center gap-1.5">
                    <span className="w-3 h-3 rounded-full bg-blue-500 inline-block"></span>
                    <span className="text-slate-600">Keuntungan Bersih (45%)</span>
                  </div>
                </div>
              </div>
              
              {/* SVG drawing */}
              <div className="relative h-64 w-full overflow-x-auto no-scrollbar">
                <svg className="h-full min-w-[1000px] w-full" viewBox="0 0 1000 220">
                  <defs>
                    <linearGradient id="revenueGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stopColor="#10b981" stopOpacity="0.15" />
                      <stop offset="100%" stopColor="#10b981" stopOpacity="0.0" />
                    </linearGradient>
                    <linearGradient id="profitGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stopColor="#3b82f6" stopOpacity="0.15" />
                      <stop offset="100%" stopColor="#3b82f6" stopOpacity="0.0" />
                    </linearGradient>
                  </defs>

                  {/* Grid Lines */}
                  <line x1="60" y1="20" x2="940" y2="20" stroke="#f1f5f9" strokeWidth="1" />
                  <line x1="60" y1="70" x2="940" y2="70" stroke="#f1f5f9" strokeWidth="1" strokeDasharray="3 3" />
                  <line x1="60" y1="120" x2="940" y2="120" stroke="#f1f5f9" strokeWidth="1" strokeDasharray="3 3" />
                  <line x1="60" y1="170" x2="940" y2="170" stroke="#e2e8f0" strokeWidth="1" />

                  {/* Filled Area Charts */}
                  <path d={chartPoints.revenueArea} fill="url(#revenueGrad)" />
                  <path d={chartPoints.profitArea} fill="url(#profitGrad)" />

                  {/* Smooth Line Curves */}
                  <path
                    d={chartPoints.revenueLine}
                    fill="none"
                    stroke="#10b981"
                    strokeWidth="3.5"
                    strokeLinecap="round"
                  />
                  <path
                    d={chartPoints.profitLine}
                    fill="none"
                    stroke="#3b82f6"
                    strokeWidth="3"
                    strokeLinecap="round"
                  />

                  {/* Revenue Point markers & Value labels */}
                  {chartPoints.revenuePoints.map((pt, idx) => (
                    <g key={`rev-${idx}`}>
                      <circle cx={pt.x} cy={pt.y} r="4" fill="#ffffff" stroke="#10b981" strokeWidth="2" />
                      <text
                        x={pt.x}
                        y={pt.y - 8}
                        fill="#059669"
                        fontSize="8"
                        fontWeight="bold"
                        textAnchor="middle"
                        className="font-mono"
                      >
                        Rp{(pt.value / 1000000).toFixed(1)}Jt
                      </text>
                    </g>
                  ))}

                  {/* Profit Point markers & Value labels */}
                  {chartPoints.profitPoints.map((pt, idx) => (
                    <g key={`prof-${idx}`}>
                      <circle cx={pt.x} cy={pt.y} r="4" fill="#ffffff" stroke="#3b82f6" strokeWidth="2" />
                      <text
                        x={pt.x}
                        y={pt.y + 12}
                        fill="#2563eb"
                        fontSize="8"
                        fontWeight="bold"
                        textAnchor="middle"
                        className="font-mono"
                      >
                        Rp{(pt.value / 1000000).toFixed(1)}Jt
                      </text>
                    </g>
                  ))}

                  {/* X Axis Labels */}
                  {monthlyData.map((d, idx) => {
                    const currentMonthIdx = new Date().getMonth(); // 6 = July
                    const isCurrentMonth = idx === currentMonthIdx;
                    return (
                      <text
                        key={`month-${idx}`}
                        x={60 + idx * 80}
                        y="195"
                        fill={isCurrentMonth ? "#10b981" : "#94a3b8"}
                        fontSize="9"
                        textAnchor="middle"
                        fontWeight="bold"
                      >
                        {isCurrentMonth ? `${d.month} (Aktif)` : d.month}
                      </text>
                    );
                  })}

                  {/* Y Axis Labels */}
                  <text x="50" y="24" fill="#94a3b8" fontSize="9" textAnchor="end" fontWeight="bold">
                    Rp{(maxVal / 1000000).toFixed(1)} Jt
                  </text>
                  <text x="50" y="74" fill="#94a3b8" fontSize="9" textAnchor="end" fontWeight="bold">
                    Rp{((maxVal * 2 / 3) / 1000000).toFixed(1)} Jt
                  </text>
                  <text x="50" y="124" fill="#94a3b8" fontSize="9" textAnchor="end" fontWeight="bold">
                    Rp{((maxVal / 3) / 1000000).toFixed(1)} Jt
                  </text>
                  <text x="50" y="174" fill="#94a3b8" fontSize="9" textAnchor="end" fontWeight="bold">
                    Rp0
                  </text>
                </svg>
              </div>
            </div>

            {/* Nusantara Flora Low Stock & Income Review Grid */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              {/* Box 1: Low Stock Review */}
              <div className="bg-white border border-slate-100 p-6 rounded-2xl space-y-4 shadow-sm">
                <div className="flex justify-between items-center border-b border-slate-100 pb-3">
                  <div>
                    <h3 className="text-sm font-bold text-slate-800 flex items-center gap-1.5">
                      <span className="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
                      Tinjauan Stok Hampir Habis
                    </h3>
                    <p className="text-[10px] text-slate-400">Tinjau & tambah kuantitas tanaman yang kritis secara langsung.</p>
                  </div>
                  <span className="bg-red-50 text-red-600 font-bold font-mono text-[10px] px-2 py-0.5 rounded-full">
                    {products.filter(p => p.stock <= 5).length} Kritis
                  </span>
                </div>

                <div className="space-y-3 max-h-[320px] overflow-y-auto pr-1">
                  {products.filter(p => p.stock <= 5).length === 0 ? (
                    <div className="text-center py-12 space-y-2">
                      <div className="w-10 h-10 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center mx-auto">
                        <Check className="w-5 h-5" />
                      </div>
                      <p className="text-xs font-bold text-slate-600">Semua Stok Aman!</p>
                      <p className="text-[10px] text-slate-400">Seluruh persediaan flora tercukupi (&gt; 5 pcs).</p>
                    </div>
                  ) : (
                    products.filter(p => p.stock <= 5).map(prod => {
                      const cat = categories.find(c => c.id === prod.category_id);
                      return (
                        <div key={prod.id} className="flex items-center justify-between p-3 bg-slate-50 border border-slate-100 rounded-xl hover:shadow-sm transition-all">
                          <div className="flex items-center gap-3">
                            <img src={prod.image_url} alt={prod.name} className="w-10 h-10 rounded-lg object-cover bg-white border border-slate-100 shrink-0" />
                            <div>
                              <h4 className="text-xs font-bold text-slate-900 line-clamp-1">{prod.name}</h4>
                              <p className="text-[9px] text-slate-400">{cat?.name || 'Spesies'}</p>
                              <div className="mt-1 flex items-center gap-1.5">
                                <span className={`text-[9px] font-black px-1.5 py-0.2 rounded-full uppercase ${
                                  prod.stock === 0 
                                    ? 'bg-red-100 text-red-700' 
                                    : prod.stock <= 3 
                                    ? 'bg-red-50 text-red-600' 
                                    : 'bg-amber-50 text-amber-600'
                                }`}>
                                  {prod.stock === 0 ? 'Habis' : `Sisa ${prod.stock} Pcs`}
                                </span>
                              </div>
                            </div>
                          </div>

                          {/* Quick Restock Controller */}
                          <div className="flex items-center gap-2">
                            <button
                              onClick={() => {
                                if (prod.stock > 0) {
                                  setProducts(prev => prev.map(p => p.id === prod.id ? { ...p, stock: p.stock - 1 } : p));
                                }
                              }}
                              disabled={prod.stock === 0}
                              className="w-6 h-6 rounded bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center disabled:opacity-30 disabled:cursor-not-allowed transition-all font-bold text-xs"
                            >
                              -
                            </button>
                            <input
                              type="number"
                              min="0"
                              value={prod.stock}
                              onChange={(e) => {
                                const val = Math.max(0, parseInt(e.target.value) || 0);
                                setProducts(prev => prev.map(p => p.id === prod.id ? { ...p, stock: val } : p));
                              }}
                              className="w-10 text-center font-bold text-xs bg-white border border-slate-200 rounded py-0.5 focus:outline-emerald-500 font-mono text-slate-900"
                            />
                            <button
                              onClick={() => {
                                setProducts(prev => prev.map(p => p.id === prod.id ? { ...p, stock: p.stock + 1 } : p));
                              }}
                              className="w-6 h-6 rounded bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center transition-all font-bold text-xs"
                            >
                              +
                            </button>
                          </div>
                        </div>
                      );
                    })
                  )}
                </div>
              </div>

              {/* Box 2: Paid Sales Log / Pemasukan Nusantara Flora */}
              <div className="bg-white border border-slate-100 p-6 rounded-2xl space-y-4 shadow-sm">
                <div className="flex justify-between items-center border-b border-slate-100 pb-3">
                  <div>
                    <h3 className="text-sm font-bold text-slate-800 flex items-center gap-1.5">
                      <TrendingUp className="w-4 h-4 text-emerald-500" />
                      Rincian Pemasukan Terkini
                    </h3>
                    <p className="text-[10px] text-slate-400">Pembayaran terverifikasi yang menyusun kurva kinerja Nusantara Flora.</p>
                  </div>
                  <span className="bg-emerald-50 text-emerald-600 font-bold font-mono text-[10px] px-2 py-0.5 rounded-full">
                    {orders.filter(o => o.payment_status === 'paid').length} Lunas
                  </span>
                </div>

                <div className="space-y-3 max-h-[320px] overflow-y-auto pr-1">
                  {orders.filter(o => o.payment_status === 'paid').length === 0 ? (
                    <div className="text-center py-12 space-y-1 text-slate-400">
                      <ClipboardList className="w-10 h-10 mx-auto text-slate-200" />
                      <p className="text-xs font-bold">Belum Ada Pemasukan Lunas</p>
                      <p className="text-[9px]">Transaksi berstatus LUNAS akan tampil di sini.</p>
                    </div>
                  ) : (
                    orders
                      .filter(o => o.payment_status === 'paid')
                      .sort((a, b) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime())
                      .map(o => (
                        <div key={o.id} className="flex items-center justify-between p-3 bg-emerald-50/20 border border-emerald-500/10 rounded-xl hover:bg-emerald-50/30 transition-all">
                          <div>
                            <div className="flex items-center gap-2">
                              <span className="text-xs font-bold text-slate-900 font-mono">{o.order_code}</span>
                              <span className="text-[9px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-1.5 py-0.2 rounded uppercase">
                                Lunas
                              </span>
                            </div>
                            <p className="text-[10px] font-bold text-slate-700 mt-1">{o.recipient_name} • <span className="font-medium text-slate-400 font-mono text-[9px]">{o.created_at.substring(0, 10)}</span></p>
                            <p className="text-[9px] text-slate-400">{o.shipping_city} via {o.courier}</p>
                          </div>
                          
                          <div className="text-right">
                            <span className="block text-xs font-black text-emerald-600 font-mono">
                              +Rp{o.total_payment.toLocaleString('id-ID')}
                            </span>
                            <span className="text-[9px] font-semibold text-slate-400 uppercase tracking-wider block mt-0.5">
                              {o.payment_method}
                            </span>
                          </div>
                        </div>
                      ))
                  )}
                </div>
              </div>
            </div>
          </div>
        )}

        {/* SUBTAB: PRODUCT CRUD */}
        {activeSubTab === 'products' && (
          <div className="space-y-6">
            <div className="flex justify-between items-center">
              <h2 className="text-xl font-bold font-serif text-slate-900">Kelola Produk Flora</h2>
                <button 
                  onClick={() => {
                    setEditingProduct(null);
                    setNewProdName('');
                    setNewProdDesc('');
                    setNewProdCare('');
                    setNewProdImage('');
                    setNewProdImagePreview(null);
                    setNewProdStock(10);
                    setNewProdPrice(250000);
                    setNewProdBest(false);
                    setNewProdPrem(false);
                    setNewProdFlash(false);
                    if (fileInputRef.current) fileInputRef.current.value = '';
                  }}
                  className="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl flex items-center gap-1"
                >
                <Plus className="w-4 h-4" /> Tambah Produk Baru
              </button>
            </div>

            {/* Interactive Add/Edit Form */}
            <div className="bg-slate-50 border border-slate-100/80 p-5 rounded-2xl space-y-4">
              <h3 className="text-xs font-bold text-slate-600 uppercase tracking-wider">
                {editingProduct ? `Edit Produk: ${editingProduct.name}` : 'Form Tambah Produk Baru'}
              </h3>
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <input 
                  type="text" 
                  placeholder="Nama Tanaman" 
                  value={newProdName} 
                  onChange={(e) => setNewProdName(e.target.value)}
                  className="border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white"
                />
                <select
                  value={newProdCategory}
                  onChange={(e) => setNewProdCategory(Number(e.target.value))}
                  className="border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white font-bold text-slate-700"
                >
                  {categories.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
                </select>
                <input 
                  type="number" 
                  placeholder="Harga (Rp)" 
                  value={newProdPrice} 
                  onChange={(e) => setNewProdPrice(Number(e.target.value))}
                  className="border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white"
                />
                <input 
                  type="number" 
                  placeholder="Stok" 
                  value={newProdStock} 
                  onChange={(e) => setNewProdStock(Number(e.target.value))}
                  className="border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white"
                />
                <input 
                  type="text" 
                  placeholder="URL Foto Gambar (Unsplash)" 
                  value={newProdImage} 
                  onChange={(e) => { setNewProdImage(e.target.value); setNewProdImagePreview(null); }}
                  className="border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white sm:col-span-2"
                />
                
                {/* File Upload Section */}
                <div className="sm:col-span-3 space-y-2">
                  <div className="flex items-center gap-3">
                    <div className="flex-1">
                      <label className="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                        Atau Upload Gambar dari Komputer
                      </label>
                      <div className="flex gap-2">
                        <input
                          ref={fileInputRef}
                          type="file"
                          accept="image/*"
                          onChange={handleImageFileUpload}
                          className="hidden"
                        />
                        <button
                          type="button"
                          onClick={() => fileInputRef.current?.click()}
                          className="flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50 hover:border-emerald-300 transition-all"
                        >
                          <Upload className="w-4 h-4" />
                          Pilih File Gambar
                        </button>
                        {(newProdImagePreview || (newProdImage && newProdImage.startsWith('data:'))) && (
                          <button
                            type="button"
                            onClick={handleClearUploadedImage}
                            className="px-3 py-2 bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-100 transition-all"
                          >
                            Hapus
                          </button>
                        )}
                      </div>
                      <p className="text-[9px] text-slate-400 mt-1">Format: JPG, PNG, WEBP, GIF. Maks 5MB.</p>
                    </div>
                  </div>
                  
                  {/* Image Preview */}
                  {(newProdImagePreview || newProdImage) && (
                    <div className="relative inline-block border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                      <img
                        src={newProdImagePreview || newProdImage}
                        alt="Preview"
                        className="h-28 w-28 object-cover"
                        onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }}
                      />
                      <span className="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-[8px] font-bold text-center py-0.5">
                        {newProdImagePreview ? 'Gambar Upload' : 'Gambar Saat Ini'}
                      </span>
                    </div>
                  )}
                </div>
                <textarea 
                  placeholder="Deskripsi Singkat" 
                  value={newProdDesc} 
                  onChange={(e) => setNewProdDesc(e.target.value)}
                  rows={2}
                  className="border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white sm:col-span-3"
                />
                <textarea 
                  placeholder="Instruksi Penyiraman & Sinar Matahari (Care Instructions)" 
                  value={newProdCare} 
                  onChange={(e) => setNewProdCare(e.target.value)}
                  rows={2}
                  className="border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white sm:col-span-3"
                />
              </div>

              {/* Badges / special selectors */}
              <div className="flex flex-wrap gap-4 items-center pt-2 text-xs font-bold text-slate-600">
                <label className="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" checked={newProdBest} onChange={(e) => setNewProdBest(e.target.checked)} className="rounded text-emerald-500" />
                  Terlaris (Best Seller)
                </label>
                <label className="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" checked={newProdPrem} onChange={(e) => setNewProdPrem(e.target.checked)} className="rounded text-emerald-500" />
                  Tanaman Premium (Amber Badge)
                </label>
                <label className="flex items-center gap-1.5 cursor-pointer">
                  <input type="checkbox" checked={newProdFlash} onChange={(e) => setNewProdFlash(e.target.checked)} className="rounded text-emerald-500" />
                  Sesi Flash Sale
                </label>
                {newProdFlash && (
                  <input 
                    type="number" 
                    placeholder="Harga Flash Sale" 
                    value={newProdFlashPrice} 
                    onChange={(e) => setNewProdFlashPrice(Number(e.target.value))}
                    className="border border-slate-200 rounded-xl px-2.5 py-1 text-xs focus:outline-emerald-500 bg-white max-w-[120px]"
                  />
                )}
              </div>

              <div className="flex gap-2 justify-end pt-3">
                {editingProduct && (
                  <button onClick={() => { setEditingProduct(null); setNewProdImagePreview(null); if (fileInputRef.current) fileInputRef.current.value = ''; }} className="px-4 py-2 bg-slate-200 hover:bg-slate-300 rounded-xl text-xs font-bold text-slate-700">Batal</button>
                )}
                <button 
                  onClick={handleSaveProduct} 
                  disabled={!newProdName}
                  className="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 disabled:bg-slate-100 disabled:text-slate-400 text-white text-xs font-bold rounded-xl transition-all"
                >
                  {editingProduct ? 'Simpan Perubahan' : 'Terbitkan Tanaman'}
                </button>
              </div>
            </div>

            {/* Product Table List */}
            <div className="overflow-x-auto bg-white border border-slate-100 rounded-2xl shadow-sm">
              <table className="w-full text-left border-collapse text-xs">
                <thead>
                  <tr className="bg-slate-50 text-slate-400 uppercase font-bold border-b border-slate-100">
                    <th className="p-4">Tanaman</th>
                    <th className="p-4">Kategori</th>
                    <th className="p-4">Harga Normal</th>
                    <th className="p-4">Stok</th>
                    <th className="p-4 text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 font-medium">
                  {products.map(p => (
                    <tr key={p.id} className="hover:bg-slate-50/50">
                      <td className="p-4 flex items-center gap-3">
                        <img src={p.image_url} alt={p.name} className="w-10 h-10 object-cover rounded-lg" />
                        <div>
                          <span className="font-bold text-slate-900 block">{p.name}</span>
                          {p.is_premium && <span className="inline-block bg-amber-50 text-amber-600 text-[8px] font-black uppercase px-1.5 py-0.5 rounded tracking-wide mt-0.5">PREMIUM</span>}
                        </div>
                      </td>
                      <td className="p-4 text-slate-500">{categories.find(c => c.id === p.category_id)?.name}</td>
                      <td className="p-4 text-slate-900 font-bold font-mono">Rp{p.price.toLocaleString('id-ID')}</td>
                      <td className={`p-4 font-bold font-mono ${p.stock <= 3 ? 'text-red-500' : 'text-slate-700'}`}>{p.stock}</td>
                      <td className="p-4 text-center space-x-1.5">
                        <button onClick={() => startEditProduct(p)} className="p-1.5 hover:bg-emerald-50 text-emerald-600 rounded-lg transition-all"><Edit className="w-4 h-4" /></button>
                        <button onClick={() => handleDeleteProduct(p.id)} className="p-1.5 hover:bg-rose-50 text-rose-500 rounded-lg transition-all"><Trash2 className="w-4 h-4" /></button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {/* SUBTAB: CATEGORY CRUD */}
        {activeSubTab === 'categories' && (
          <div className="space-y-6">
            <h2 className="text-xl font-bold font-serif text-slate-900">Kelola Kategori Spesies</h2>
            
            <div className="flex gap-2 max-w-md bg-slate-50 p-4 rounded-2xl border border-slate-100/50">
              <input 
                type="text" 
                placeholder="Nama Kategori Baru" 
                value={newCatName} 
                onChange={(e) => setNewCatName(e.target.value)}
                className="flex-1 border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white"
              />
              <button 
                onClick={handleSaveCategory}
                disabled={!newCatName}
                className="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 disabled:bg-slate-100 disabled:text-slate-400 text-white font-bold text-xs rounded-xl transition-all"
              >
                {editingCategory ? 'Update' : 'Tambah'}
              </button>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl">
              {categories.map(c => (
                <div key={c.id} className="bg-white border border-slate-100 p-4 rounded-xl shadow-sm flex items-center justify-between">
                  <span className="font-bold text-slate-800 text-sm">{c.name}</span>
                  <div className="flex gap-1">
                    <button onClick={() => { setEditingCategory(c); setNewCatName(c.name); }} className="p-1 text-slate-400 hover:text-emerald-500 transition-colors"><Edit className="w-4 h-4" /></button>
                    <button onClick={() => handleDeleteCategory(c.id)} className="p-1 text-slate-400 hover:text-rose-500 transition-colors"><Trash2 className="w-4 h-4" /></button>
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}

        {/* SUBTAB: ORDER REVIEW & WORKFLOWS */}
        {activeSubTab === 'orders' && (
          <div className="space-y-6">
            <h2 className="text-xl font-bold font-serif text-slate-900">Kelola Pengiriman & Pembayaran</h2>

            <div className="overflow-x-auto bg-white border border-slate-100 rounded-2xl shadow-sm">
              <table className="w-full text-left border-collapse text-xs">
                <thead>
                  <tr className="bg-slate-50 text-slate-400 uppercase font-bold border-b border-slate-100">
                    <th className="p-4">Faktur</th>
                    <th className="p-4">Penerima</th>
                    <th className="p-4">Total</th>
                    <th className="p-4">Bayar</th>
                    <th className="p-4">Kirim</th>
                    <th className="p-4 text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100 font-medium">
                  {orders.map(o => (
                    <tr key={o.id} className="hover:bg-slate-50/50">
                      <td className="p-4 font-bold text-slate-900 font-mono">{o.order_code}</td>
                      <td className="p-4">
                        <span className="block font-bold text-slate-900">{o.recipient_name}</span>
                        <span className="block text-[10px] text-slate-400">{o.shipping_city} • {o.courier}</span>
                      </td>
                      <td className="p-4 font-black text-slate-950 font-mono">Rp{o.total_payment.toLocaleString('id-ID')}</td>
                      <td className="p-4 space-y-1.5">
                        <span className={`px-2.5 py-1 rounded text-[9px] font-black uppercase block w-fit ${
                          o.payment_status === 'paid' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600'
                        }`}>{o.payment_status === 'paid' ? 'LUNAS' : 'PENDING'}</span>
                        
                        {o.payment_method !== 'COD' && (
                          o.payment_proof ? (
                            <button
                              onClick={() => setViewingReceipt(o)}
                              className="flex items-center gap-1 text-[10px] font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded transition-all w-fit"
                            >
                              <Eye className="w-3.5 h-3.5" /> Lihat Bukti
                            </button>
                          ) : (
                            <span className="text-[9px] font-bold text-slate-400 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded block w-fit">
                              Belum Kirim Bukti
                            </span>
                          )
                        )}
                      </td>
                      <td className="p-4">
                        <span className="font-semibold text-slate-700 capitalize">{o.order_status}</span>
                      </td>
                      <td className="p-4 text-center space-x-1.5 space-y-1">
                        {/* If order is COD and pending, we can confirm & pack it immediately */}
                        {o.payment_method === 'COD' && o.order_status === 'pending' && (
                          <button 
                            onClick={() => handleUpdateOrderStatus(o.id, 'processing')}
                            className="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[10px] font-bold"
                          >
                            Konfirmasi COD & Kemas
                          </button>
                        )}

                        {/* For non-COD orders, we verify bank transfer first */}
                        {o.payment_method !== 'COD' && o.payment_status === 'pending' && (
                          <button 
                            onClick={() => handleVerifyPayment(o.id)}
                            className="px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 rounded text-[10px] font-bold"
                          >
                            Verifikasi Lunas
                          </button>
                        )}

                        {/* Any processing order (whether paid transfer or confirmed COD) can be shipped */}
                        {o.order_status === 'processing' && (
                          <button 
                            onClick={() => { setSelectedOrderToEdit(o); setTempResi(''); }}
                            className="px-2.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded text-[10px] font-bold"
                          >
                            Serahkan Ke Kurir
                          </button>
                        )}

                        {/* If shipped, mark completed */}
                        {o.order_status === 'shipped' && (
                          <button 
                            onClick={() => handleUpdateOrderStatus(o.id, 'completed')}
                            className="px-2.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded text-[10px] font-bold"
                          >
                            Tandai Selesai & Lunas
                          </button>
                        )}
                        <div className="text-[10px] text-slate-500 font-medium pt-1">
                          Resi: <span className="font-mono font-bold text-slate-800">{o.tracking_number || '—'}</span>
                        </div>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            {/* Modal Assign Resi */}
            {selectedOrderToEdit && (
              <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
                <div className="bg-white rounded-2xl p-6 max-w-sm w-full space-y-4 shadow-xl">
                  <h3 className="font-serif font-bold text-slate-900 text-base">Serahkan Paket {selectedOrderToEdit.order_code} Ke Kurir</h3>
                  <div className="space-y-1.5">
                    <label className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Masukkan Nomor Resi Kurir ({selectedOrderToEdit.courier})</label>
                    <input 
                      type="text" 
                      placeholder="Contoh: JNE012984128" 
                      value={tempResi} 
                      onChange={(e) => setTempResi(e.target.value)}
                      className="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 font-mono font-bold"
                    />
                  </div>
                  <div className="flex gap-2 justify-end text-xs">
                    <button onClick={() => setSelectedOrderToEdit(null)} className="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold text-slate-600">Batal</button>
                    <button 
                      onClick={() => handleUpdateOrderStatus(selectedOrderToEdit.id, 'shipped', tempResi || 'RESI' + Math.floor(Math.random() * 100000))} 
                      className="px-4 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold"
                    >
                      Kirim Sekarang
                    </button>
                  </div>
                </div>
              </div>
            )}

            {/* Modal View Bukti Pembayaran */}
            {viewingReceipt && (
              <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs">
                <div className="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full space-y-6 shadow-2xl relative border border-slate-100">
                  <div className="flex justify-between items-center border-b border-slate-100 pb-3">
                    <div>
                      <h3 className="font-serif font-bold text-slate-900 text-lg">Bukti Pembayaran</h3>
                      <p className="text-[10px] text-slate-400 font-mono mt-0.5">Order Code: {viewingReceipt.order_code}</p>
                    </div>
                    <button 
                      onClick={() => setViewingReceipt(null)}
                      className="text-slate-400 hover:text-slate-600 font-bold text-sm bg-slate-50 hover:bg-slate-100 w-8 h-8 rounded-full flex items-center justify-center transition-all"
                    >
                      ✕
                    </button>
                  </div>

                  <div className="space-y-4">
                    <div className="grid grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-2xl border border-slate-100">
                      <div>
                        <span className="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Nama Penerima</span>
                        <span className="font-bold text-slate-800">{viewingReceipt.recipient_name}</span>
                      </div>
                      <div>
                        <span className="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total Pembayaran</span>
                        <span className="font-bold text-emerald-600 font-mono">Rp{viewingReceipt.total_payment.toLocaleString('id-ID')}</span>
                      </div>
                      <div>
                        <span className="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Metode Bayar</span>
                        <span className="font-bold text-slate-800">{viewingReceipt.payment_method}</span>
                      </div>
                      <div>
                        <span className="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Status Pembayaran</span>
                        <span className={`inline-block px-2 py-0.5 rounded text-[10px] font-black uppercase ${
                          viewingReceipt.payment_status === 'paid' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600'
                        }`}>{viewingReceipt.payment_status === 'paid' ? 'LUNAS' : 'PENDING'}</span>
                      </div>
                    </div>

                    <div className="border border-slate-100 rounded-3xl p-4 bg-slate-50 flex flex-col items-center">
                      <span className="text-[10px] font-bold uppercase text-slate-400 tracking-wider mb-2">Dokumen / Slip Transaksi</span>
                      {viewingReceipt.payment_proof ? (
                        <img 
                          src={viewingReceipt.payment_proof} 
                          alt="Bukti Transfer" 
                          className="max-h-80 object-contain rounded-2xl border border-slate-200 shadow-md bg-white"
                        />
                      ) : (
                        <div className="py-8 text-center text-slate-400 space-y-3 w-full">
                          <Database className="w-8 h-8 mx-auto stroke-slate-300" />
                          <div className="space-y-1">
                            <p className="text-xs font-semibold text-slate-500">Pelanggan belum mengunggah bukti pembayaran</p>
                            <p className="text-[10px] text-slate-400">Gunakan tombol di bawah ini untuk membuat bukti transfer demo secara instan.</p>
                          </div>
                          <div className="pt-2 max-w-xs mx-auto">
                            <button
                              onClick={async () => {
                                const type = viewingReceipt.payment_method || 'BCA';
                                const proof = generateDemoReceipt(viewingReceipt, type);
                                // Update via API
                                await apiCall(`/api/orders/${viewingReceipt.id}`, {
                                  method: 'PUT',
                                  body: JSON.stringify({ payment_proof: proof })
                                });
                                // Update global orders
                                setOrders(prev => prev.map(o => o.id === viewingReceipt.id ? { ...o, payment_proof: proof } : o));
                                // Update local state viewingReceipt
                                setViewingReceipt(prev => prev ? { ...prev, payment_proof: proof } : null);
                              }}
                              className="w-full px-4 py-2.5 bg-[#5a5a40] hover:bg-[#434331] text-white rounded-xl font-bold text-xs transition-all shadow-sm"
                            >
                              Buat Bukti Transfer Demo ({viewingReceipt.payment_method || 'BCA'})
                            </button>
                          </div>
                        </div>
                      )}
                    </div>
                  </div>

                  <div className="flex gap-3 text-xs justify-end">
                    <button 
                      onClick={() => setViewingReceipt(null)} 
                      className="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold text-slate-600 transition-all"
                    >
                      Tutup
                    </button>
                    {viewingReceipt.payment_status === 'pending' && viewingReceipt.payment_proof && (
                      <button 
                        onClick={() => {
                          handleVerifyPayment(viewingReceipt.id);
                          setViewingReceipt(null);
                        }} 
                        className="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold flex items-center gap-1.5 shadow-md shadow-emerald-500/10 transition-all"
                      >
                        <Check className="w-4 h-4" /> Setujui & Konfirmasi Lunas
                      </button>
                    )}
                  </div>
                </div>
              </div>
            )}
          </div>
        )}

        {/* SUBTAB: FLASHSALE FORM & PRODUCTS */}
        {activeSubTab === 'flashsale' && (
          <div className="space-y-8">
            {/* Header */}
            <div>
              <h2 className="text-xl font-bold font-serif text-slate-900">Manajemen Sesi Flash Sale (Promo Kilat)</h2>
              <p className="text-xs text-slate-500 mt-0.5">Atur status aktif, batas waktu mundur (countdown timer), dan pilih produk yang mendapatkan promo khusus.</p>
            </div>

            {/* Config Card */}
            <div className="max-w-xl bg-white border border-slate-100 p-6 sm:p-8 rounded-3xl shadow-sm space-y-6">
              <h3 className="text-sm font-bold uppercase text-slate-400 tracking-wider">Konfigurasi Waktu & Status Sesi</h3>
              
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
                {/* Active Toggle */}
                <div className="space-y-2">
                  <span className="block font-bold uppercase text-slate-400 tracking-wider">Status Flash Sale</span>
                  <label className="relative inline-flex items-center cursor-pointer select-none">
                    <input 
                      type="checkbox" 
                      checked={flashSaleActive}
                      onChange={(e) => setFlashSaleActive(e.target.checked)}
                      className="sr-only peer" 
                    />
                    <div className="w-11 h-6 bg-slate-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    <span className="ml-3 font-semibold text-slate-700">{flashSaleActive ? 'Sesi Aktif' : 'Sesi Dinonaktifkan'}</span>
                  </label>
                </div>

                {/* Start Time Input */}
                <div className="space-y-1.5">
                  <label className="font-bold uppercase text-slate-400 tracking-wider">Waktu Mulai Flash Sale</label>
                  <input 
                    type="datetime-local" 
                    value={flashSaleStartTime}
                    onChange={(e) => setFlashSaleStartTime(e.target.value)}
                    className="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-emerald-500 bg-slate-50 font-mono font-bold" 
                  />
                </div>

                {/* End Time Input */}
                <div className="space-y-1.5">
                  <label className="font-bold uppercase text-slate-400 tracking-wider">Waktu Selesai Flash Sale</label>
                  <input 
                    type="datetime-local" 
                    value={flashSaleEndTime}
                    onChange={(e) => setFlashSaleEndTime(e.target.value)}
                    className="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-emerald-500 bg-slate-50 font-mono font-bold" 
                  />
                </div>
              </div>

              <button
                onClick={handleSaveFlashSaleSettings}
                className="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5"
              >
                <Save className="w-4 h-4" /> Terapkan & Simpan Sesi
              </button>
            </div>

            {/* Products Selection Card */}
            <div className="bg-white border border-slate-100 p-6 sm:p-8 rounded-3xl shadow-sm space-y-6">
              <div className="flex justify-between items-center border-b border-slate-100 pb-4">
                <div>
                  <h3 className="text-sm font-bold uppercase text-slate-400 tracking-wider">Partisipasi & Harga Produk Promo</h3>
                  <p className="text-[11px] text-slate-400 mt-0.5">Toggle partisipasi produk dan sesuaikan harga khusus flash sale secara instan.</p>
                </div>
                <span className="bg-red-50 text-red-600 px-3 py-1 rounded-full text-xs font-bold font-mono">
                  {products.filter(p => p.is_flash_sale).length} Produk Aktif
                </span>
              </div>

              <div className="overflow-x-auto">
                <table className="w-full text-left text-xs border-collapse">
                  <thead>
                    <tr className="border-b border-slate-100 text-slate-400 uppercase font-bold tracking-wider text-[10px]">
                      <th className="p-4 w-12 text-left">Gambar</th>
                      <th className="p-4 text-left">Nama Produk</th>
                      <th className="p-4 text-left">Harga Normal</th>
                      <th className="p-4 text-left">Ikut Flash Sale</th>
                      <th className="p-4 text-left">Harga Promo</th>
                      <th className="p-4 text-center">Diskon Instan</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-50">
                    {products.map(prod => (
                      <tr key={prod.id} className="hover:bg-slate-50/50 transition-all">
                        <td className="p-4">
                          <img src={prod.image_url} alt={prod.name} className="w-10 h-10 object-cover rounded-lg shadow-sm" />
                        </td>
                        <td className="p-4">
                          <div className="font-bold text-slate-900">{prod.name}</div>
                          <div className="text-[10px] text-slate-400 font-medium">{categories.find(c => c.id === prod.category_id)?.name}</div>
                        </td>
                        <td className="p-4 font-mono font-bold text-slate-600">
                          Rp{prod.price.toLocaleString('id-ID')}
                        </td>
                        <td className="p-4">
                          <button
                            onClick={() => handleToggleProductFlashSale(prod.id)}
                            className={`px-3 py-1.5 rounded-xl font-bold text-[10px] transition-all ${
                              prod.is_flash_sale 
                                ? 'bg-red-100 text-red-600 hover:bg-red-200' 
                                : 'bg-slate-100 text-slate-500 hover:bg-slate-200'
                            }`}
                          >
                            {prod.is_flash_sale ? '✓ Ikut Promo' : '✖ Lewati'}
                          </button>
                        </td>
                        <td className="p-4">
                          <div className="relative w-36">
                            <span className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Rp</span>
                            <input 
                              type="number" 
                              value={prod.flash_sale_price || ''} 
                              placeholder="Belum diset"
                              onChange={(e) => handleUpdateProductFlashPrice(prod.id, Number(e.target.value))}
                              disabled={!prod.is_flash_sale}
                              className="w-full pl-8 pr-3 py-1.5 border border-slate-200 rounded-xl focus:outline-emerald-500 font-mono font-bold text-slate-900 bg-slate-50/50 disabled:opacity-50 disabled:bg-slate-100 disabled:cursor-not-allowed"
                            />
                          </div>
                        </td>
                        <td className="p-4 text-center space-x-1">
                          <button
                            onClick={() => applyQuickDiscount(prod.id, prod.price, 10)}
                            disabled={!prod.is_flash_sale}
                            className="px-2 py-1 bg-red-50 hover:bg-red-100 disabled:opacity-30 disabled:hover:bg-red-50 text-red-600 rounded text-[9px] font-black"
                          >
                            -10%
                          </button>
                          <button
                            onClick={() => applyQuickDiscount(prod.id, prod.price, 20)}
                            disabled={!prod.is_flash_sale}
                            className="px-2 py-1 bg-red-50 hover:bg-red-100 disabled:opacity-30 disabled:hover:bg-red-50 text-red-600 rounded text-[9px] font-black"
                          >
                            -20%
                          </button>
                          <button
                            onClick={() => applyQuickDiscount(prod.id, prod.price, 30)}
                            disabled={!prod.is_flash_sale}
                            className="px-2 py-1 bg-red-50 hover:bg-red-100 disabled:opacity-30 disabled:hover:bg-red-50 text-red-600 rounded text-[9px] font-black"
                          >
                            -30%
                          </button>
                          <button
                            onClick={() => applyQuickDiscount(prod.id, prod.price, 50)}
                            disabled={!prod.is_flash_sale}
                            className="px-2 py-1 bg-red-50 hover:bg-red-100 disabled:opacity-30 disabled:hover:bg-red-50 text-red-600 rounded text-[9px] font-black"
                          >
                            -50%
                          </button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* SUBTAB: SETTINGS FORM */}
        {activeSubTab === 'settings' && (
          <div className="space-y-6 max-w-xl bg-white border border-slate-100 p-6 sm:p-8 rounded-3xl shadow-sm">
            <h2 className="text-xl font-bold font-serif text-slate-900 border-b border-slate-100 pb-4">Pengaturan Toko & Atas Nama Siti</h2>

            <div className="space-y-4 text-xs">
              <div className="space-y-1.5">
                <label className="font-bold uppercase text-slate-400 tracking-wider">Nama Website E-Commerce</label>
                <input type="text" value={setAppName} onChange={(e) => setSetAppName(e.target.value)} className="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-emerald-500 bg-slate-50 font-bold" />
              </div>
              <div className="space-y-1.5">
                <label className="font-bold uppercase text-slate-400 tracking-wider">Nama Pemilik / Atas Nama Rekening</label>
                <input type="text" value={setRecipient} onChange={(e) => setSetRecipient(e.target.value)} className="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-emerald-500 bg-slate-50 font-bold" />
              </div>
              <div className="space-y-1.5">
                <label className="font-bold uppercase text-slate-400 tracking-wider">No Rekening BCA Toko</label>
                <input type="text" value={setBca} onChange={(e) => setSetBca(e.target.value)} className="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-emerald-500 bg-slate-50 font-mono font-bold" />
              </div>
              <div className="space-y-1.5">
                <label className="font-bold uppercase text-slate-400 tracking-wider">Tarif Ongkos Kirim Flat (Rp)</label>
                <input type="number" value={setFlatFee} onChange={(e) => setSetFlatFee(Number(e.target.value))} className="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-emerald-500 bg-slate-50 font-mono font-bold" />
              </div>
              <div className="space-y-1.5">
                <label className="font-bold uppercase text-slate-400 tracking-wider">URL Gambar Barcode QRIS</label>
                <input type="text" value={setQris} onChange={(e) => setSetQris(e.target.value)} className="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-emerald-500 bg-slate-50" />
              </div>
            </div>

            <button
              onClick={handleSaveSettings}
              className="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5"
            >
              <Save className="w-4 h-4" /> Simpan Pengaturan
            </button>
          </div>
        )}

        {/* SUBTAB: EDUKASI PERAWATAN (ARTICLES CRUD) */}
        {activeSubTab === 'education' && (
          <div className="space-y-6">
            <div className="flex justify-between items-center flex-wrap gap-4">
              <div>
                <h2 className="text-xl font-bold font-serif text-slate-900">Edukasi & Perawatan Tanaman</h2>
                <p className="text-xs text-slate-500 mt-0.5">Kelola artikel panduan botanikal yang tampil di halaman edukasi user.</p>
              </div>
              <button
                onClick={() => {
                  setEditingArticle(null);
                  setNewArtTitle('');
                  setNewArtContent('');
                  setNewArtImage('');
                  setNewArtImagePreview(null);
                  setNewArtAuthor('Admin');
                  setNewArtPublished(true);
                  if (artFileInputRef.current) artFileInputRef.current.value = '';
                }}
                className="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl flex items-center gap-1"
              >
                <Plus className="w-4 h-4" /> Tambah Artikel Baru
              </button>
            </div>

            {/* Add/Edit Form */}
            <div className="bg-slate-50 border border-slate-100/80 p-5 rounded-2xl space-y-4">
              <h3 className="text-xs font-bold text-slate-600 uppercase tracking-wider">
                {editingArticle ? `Edit Artikel: ${editingArticle.title}` : 'Form Tambah Artikel Edukasi'}
              </h3>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div className="sm:col-span-2 space-y-1.5">
                  <label className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Judul Artikel</label>
                  <input
                    type="text"
                    placeholder="Contoh: 5 Cara Merawat Monstera Variegata"
                    value={newArtTitle}
                    onChange={(e) => setNewArtTitle(e.target.value)}
                    className="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white"
                  />
                </div>

                <div className="space-y-1.5">
                  <label className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Penulis</label>
                  <input
                    type="text"
                    placeholder="Nama Penulis"
                    value={newArtAuthor}
                    onChange={(e) => setNewArtAuthor(e.target.value)}
                    className="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white"
                  />
                </div>

                <div className="space-y-1.5">
                  <label className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Status Publikasi</label>
                  <label className="relative inline-flex items-center cursor-pointer select-none pt-2">
                    <input
                      type="checkbox"
                      checked={newArtPublished}
                      onChange={(e) => setNewArtPublished(e.target.checked)}
                      className="sr-only peer"
                    />
                    <div className="w-11 h-6 bg-slate-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    <span className="ml-3 font-semibold text-slate-700 text-xs">{newArtPublished ? 'Terbitkan' : 'Draft'}</span>
                  </label>
                </div>

                <div className="sm:col-span-2 space-y-1.5">
                  <label className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">URL Gambar Artikel</label>
                  <input
                    type="text"
                    placeholder="https://images.unsplash.com/..."
                    value={newArtImage}
                    onChange={(e) => { setNewArtImage(e.target.value); setNewArtImagePreview(null); }}
                    className="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white"
                  />
                </div>

                {/* File Upload Section for Article Image */}
                <div className="sm:col-span-2 space-y-2">
                  <div className="flex items-center gap-3">
                    <div className="flex-1">
                      <label className="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                        Atau Upload Gambar dari Komputer
                      </label>
                      <div className="flex gap-2">
                        <input
                          ref={artFileInputRef}
                          type="file"
                          accept="image/*"
                          onChange={handleArticleImageUpload}
                          className="hidden"
                        />
                        <button
                          type="button"
                          onClick={() => artFileInputRef.current?.click()}
                          className="flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50 hover:border-emerald-300 transition-all"
                        >
                          <Upload className="w-4 h-4" />
                          Pilih File Gambar
                        </button>
                        {(newArtImagePreview || (newArtImage && newArtImage.startsWith('data:'))) && (
                          <button
                            type="button"
                            onClick={handleClearArticleImage}
                            className="px-3 py-2 bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-100 transition-all"
                          >
                            Hapus
                          </button>
                        )}
                      </div>
                      <p className="text-[9px] text-slate-400 mt-1">Format: JPG, PNG, WEBP, GIF. Maks 5MB.</p>
                    </div>
                  </div>

                  {/* Image Preview */}
                  {(newArtImagePreview || (newArtImage && newArtImage.startsWith('data:'))) && (
                    <div className="relative inline-block border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                      <img
                        src={newArtImagePreview || newArtImage}
                        alt="Preview Artikel"
                        className="h-28 w-28 object-cover"
                      />
                      <span className="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-[8px] font-bold text-center py-0.5">
                        Gambar Artikel
                      </span>
                    </div>
                  )}
                </div>

                <div className="sm:col-span-2 space-y-1.5">
                  <label className="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Konten Artikel (HTML / Deskripsi Perawatan)</label>
                  <textarea
                    placeholder="Tulis deskripsi perawatan tanaman, tips, panduan, dan informasi botanikal lengkap di sini..."
                    value={newArtContent}
                    onChange={(e) => setNewArtContent(e.target.value)}
                    rows={8}
                    className="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-emerald-500 bg-white leading-relaxed"
                  />
<p className="text-[9px] text-slate-400">Didukung format HTML: &lt;p&gt;, &lt;h5&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, dll.</p>
                </div>
              </div>

              <div className="flex gap-2 justify-end pt-3">
                {editingArticle && (
                  <button
                    onClick={() => {
                      setEditingArticle(null);
                      setNewArtTitle('');
                      setNewArtContent('');
                      setNewArtImage('');
                      setNewArtImagePreview(null);
                      setNewArtAuthor('Admin');
                      setNewArtPublished(true);
                      if (artFileInputRef.current) artFileInputRef.current.value = '';
                    }}
                    className="px-4 py-2 bg-slate-200 hover:bg-slate-300 rounded-xl text-xs font-bold text-slate-700"
                  >
                    Batal
                  </button>
                )}
                <button
                  onClick={async () => {
                    if (!newArtTitle.trim()) {
                      alert('Judul artikel wajib diisi!');
                      return;
                    }

                    const artData = {
                      id: editingArticle?.id || 0,
                      title: newArtTitle.trim(),
                      content: newArtContent || '<p>Belum ada konten.</p>',
                      image_url: newArtImage || 'https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=600',
                      author: newArtAuthor || 'Admin',
                      is_published: newArtPublished
                    };

                    if (editingArticle) {
                      // Update article via API
                      const result = await apiCall('/api/articles', {
                        method: 'POST',
                        body: JSON.stringify(artData)
                      });
                      if (result) {
                        setArticles(prev => prev.map(a => a.id === editingArticle.id ? { ...a, ...result } : a));
                      }
                    } else {
                      // Add new article via API
                      const result = await apiCall('/api/articles', {
                        method: 'POST',
                        body: JSON.stringify(artData)
                      });
                      if (result) {
                        setArticles(prev => [result, ...prev]);
                      }
                    }

                    // Reset form
                    setEditingArticle(null);
                    setNewArtTitle('');
                    setNewArtContent('');
                    setNewArtImage('');
                    setNewArtImagePreview(null);
                    setNewArtAuthor('Admin');
                    setNewArtPublished(true);
                    if (artFileInputRef.current) artFileInputRef.current.value = '';
                  }}
                  disabled={!newArtTitle.trim()}
                  className="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 disabled:bg-slate-100 disabled:text-slate-400 text-white text-xs font-bold rounded-xl transition-all"
                >
                  {editingArticle ? 'Simpan Perubahan Artikel' : 'Terbitkan Artikel'}
                </button>
              </div>
            </div>

            {/* Articles List */}
            <div className="space-y-4">
              <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 className="text-sm font-bold text-slate-800">
                  Semua Artikel Edukasi <span className="text-slate-400 font-mono">({articles.length})</span>
                </h3>
                <div className="flex gap-2">
                  <span className="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded">
                    {articles.filter(a => a.is_published).length} Terbit
                  </span>
                  <span className="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded">
                    {articles.filter(a => !a.is_published).length} Draft
                  </span>
                </div>
              </div>

              {articles.length === 0 ? (
                <div className="text-center py-16 bg-white border border-slate-100 rounded-2xl shadow-sm">
                  <BookOpen className="w-12 h-12 text-slate-300 mx-auto mb-3" />
                  <h4 className="font-bold text-slate-900">Belum Ada Artikel Edukasi</h4>
                  <p className="text-xs text-slate-500 mt-1">Klik "Tambah Artikel Baru" untuk membuat panduan perawatan tanaman pertama.</p>
                </div>
              ) : (
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-6">
                  {articles.map(art => (
                    <div key={art.id} className="group bg-white border border-slate-100 rounded-2xl overflow-hidden hover:shadow-md transition-all flex flex-col">
                      <div className="aspect-video overflow-hidden relative">
                        <img
                          src={art.image_url}
                          alt={art.title}
                          className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        />
                        <span className={`absolute top-3 right-3 px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider ${
                          art.is_published
                            ? 'bg-emerald-500/80 text-white'
                            : 'bg-amber-500/80 text-white'
                        }`}>
                          {art.is_published ? 'Terbit' : 'Draft'}
                        </span>
                      </div>
                      <div className="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                          <h3 className="text-sm font-bold font-serif text-slate-900 line-clamp-2">{art.title}</h3>
                          <div className="flex items-center gap-3 mt-1.5 text-[10px] text-slate-400 font-medium">
                            <span>✍ {art.author}</span>
                            <span>•</span>
                            <span>{art.created_at ? new Date(art.created_at).toLocaleDateString('id-ID') : '-'}</span>
                          </div>
                          <p className="text-xs text-slate-500 line-clamp-2 mt-2 leading-relaxed" dangerouslySetInnerHTML={{ __html: art.content }} />
                        </div>
                        <div className="flex gap-2 pt-2 border-t border-slate-50">
                          <button
                            onClick={() => {
                              setEditingArticle(art);
                              setNewArtTitle(art.title);
                              setNewArtContent(art.content);
                              setNewArtImage(art.image_url);
                              setNewArtImagePreview(null);
                              setNewArtAuthor(art.author);
                              setNewArtPublished(art.is_published);
                              if (artFileInputRef.current) artFileInputRef.current.value = '';
                            }}
                            className="flex-1 flex items-center justify-center gap-1 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-bold text-[10px] rounded-xl transition-all"
                          >
                            <Edit className="w-3.5 h-3.5" /> Edit
                          </button>
                          <button
                            onClick={async () => {
                              if (!confirm(`Hapus artikel "${art.title}"?`)) return;
                              const result = await apiCall(`/api/articles/${art.id}`, { method: 'DELETE' });
                              if (result) {
                                setArticles(prev => prev.filter(a => a.id !== art.id));
                              }
                            }}
                            className="flex-1 flex items-center justify-center gap-1 py-2 bg-rose-50 hover:bg-rose-100 text-rose-500 font-bold text-[10px] rounded-xl transition-all"
                          >
                            <Trash2 className="w-3.5 h-3.5" /> Hapus
                          </button>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              )}
            </div>
          </div>
        )}

      </div>
    </div>
  );
}

