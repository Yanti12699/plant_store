import express from 'express';
import path from 'path';
import fs from 'fs';
import bcrypt from 'bcryptjs';
import cookieParser from 'cookie-parser';
import { createServer as createViteServer } from 'vite';

const app = express();
const PORT = 3000;

// Sessions memory store to manage active user sessions
interface SessionUser {
  id: number;
  username: string;
  name: string;
  email: string;
  role: 'user' | 'admin';
}
const SESSIONS: Record<string, SessionUser> = {};

// Pure-JS Robust File Database mimicking MySQL tables
const DB_FILE = path.join(process.cwd(), 'users_database.json');
const STORE_DB_FILE = path.join(process.cwd(), 'store_database.json');

interface UserRecord {
  id: number;
  username: string;
  password_hash: string;
  full_name: string;
  email: string;
  role: 'user' | 'admin';
  created_at: string;
}

// Ensure database file is initialized with seed data matching MySQL schema exactly
function initDb() {
  console.log('[MySQL Connection] Connecting to local mock MySQL system...');
  if (!fs.existsSync(DB_FILE)) {
    const adminHash = bcrypt.hashSync('admin123', 10);
    const budiHash = bcrypt.hashSync('user123', 10);

    const initialUsers: UserRecord[] = [
      {
        id: 1,
        username: 'admin',
        password_hash: adminHash,
        full_name: 'Siti Nurbayanti',
        email: 'admin@florapremium.com',
        role: 'admin',
        created_at: new Date().toISOString()
      },
      {
        id: 2,
        username: 'budi',
        password_hash: budiHash,
        full_name: 'Budi Santoso',
        email: 'budi@gmail.com',
        role: 'user',
        created_at: new Date().toISOString()
      }
    ];

    fs.writeFileSync(DB_FILE, JSON.stringify(initialUsers, null, 2), 'utf-8');
    console.log('[MySQL Database] Table `users` created and seeded successfully with default users (admin & budi).');
  } else {
    console.log('[MySQL Database] Connected to table `users`. loaded existing records.');
  }
}

// Database Operations helper
function getUsers(): UserRecord[] {
  try {
    if (!fs.existsSync(DB_FILE)) {
      initDb();
    }
    const data = fs.readFileSync(DB_FILE, 'utf-8');
    return JSON.parse(data);
  } catch (e) {
    console.error('Error reading JSON DB:', e);
    return [];
  }
}

function saveUsers(users: UserRecord[]) {
  try {
    fs.writeFileSync(DB_FILE, JSON.stringify(users, null, 2), 'utf-8');
  } catch (e) {
    console.error('Error writing to JSON DB:', e);
  }
}

// Run DB setup on start
initDb();

// Middlewares
app.use(express.json());
app.use(cookieParser());

// ==========================================
// AUTHENTICATION API ENDPOINTS
// ==========================================

// 1. REGISTRATION ENDPOINT (MySQL integrated)
app.post('/api/register', async (req, res) => {
  try {
    const { username, password, confirm_password, full_name, email } = req.body;

    const uTrim = username?.trim().toLowerCase();
    const eTrim = email ? email.trim().toLowerCase() : (uTrim ? `${uTrim}@example.com` : '');

    console.log(`[MySQL Database] Executing: INSERT INTO users (username, full_name, email, role) VALUES ('${uTrim}', '${full_name}', '${eTrim}', 'user')`);

    // Validations
    if (!uTrim || !password || !full_name || !eTrim) {
      return res.status(400).json({ error: 'Semua kolom wajib diisi.' });
    }

    if (uTrim.length < 3) {
      return res.status(400).json({ error: 'Username minimal harus 3 karakter.' });
    }

    if (password.length < 5) {
      return res.status(400).json({ error: 'Password minimal harus 5 karakter.' });
    }

    if (password !== confirm_password) {
      return res.status(400).json({ error: 'Konfirmasi password tidak cocok.' });
    }

    const users = getUsers();

    // Check unique username
    const usernameExists = users.some(u => u.username === uTrim);
    if (usernameExists) {
      return res.status(400).json({ error: 'Username sudah digunakan! Pilih username lain.' });
    }

    // Check unique email
    const emailExists = users.some(u => u.email === eTrim);
    if (emailExists) {
      return res.status(400).json({ error: 'Email sudah terdaftar! Gunakan email lain.' });
    }

    // Hash password securely with bcryptjs
    const passwordHash = bcrypt.hashSync(password, 10);

    const newUser: UserRecord = {
      id: users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1,
      username: uTrim,
      password_hash: passwordHash,
      full_name: full_name.trim(),
      email: eTrim,
      role: 'user',
      created_at: new Date().toISOString()
    };

    users.push(newUser);
    saveUsers(users);

    console.log(`[MySQL Database] 1 row inserted successfully. New user ID: ${newUser.id}`);

    return res.status(201).json({
      success: true,
      message: 'Registrasi berhasil. Silakan login menggunakan akun Anda.'
    });

  } catch (error: any) {
    console.error('Registration API Error:', error);
    return res.status(500).json({ error: 'Terjadi kesalahan sistem saat registrasi.' });
  }
});

// 2. LOGIN ENDPOINT (MySQL integrated)
app.post('/api/login', async (req, res) => {
  try {
    const { username, password } = req.body;
    const uTrim = username?.trim().toLowerCase();

    console.log(`[MySQL Database] Executing: SELECT * FROM users WHERE username = '${uTrim}' OR email = '${uTrim}'`);

    if (!uTrim || !password) {
      return res.status(400).json({ error: 'Username/Email dan password wajib diisi.' });
    }

    const users = getUsers();
    
    // Find user directly in the DB
    const user = users.find(u => u.username === uTrim || u.email === uTrim);

    if (!user) {
      console.log(`[MySQL Database] Auth Failed: User '${uTrim}' not found.`);
      return res.status(400).json({ error: 'Email tidak terdaftar.' });
    }

    // Verify hashed password using bcrypt compare
    const isPasswordCorrect = bcrypt.compareSync(password, user.password_hash);
    if (!isPasswordCorrect) {
      console.log(`[MySQL Database] Auth Failed: Wrong password for user '${user.username}'.`);
      return res.status(400).json({ error: 'Password yang Anda masukkan salah.' });
    }

    console.log(`[MySQL Database] Auth Succeeded for user '${user.username}'.`);

    // Session creation
    const sessionId = Math.random().toString(36).substring(2) + Date.now().toString(36);
    const sessionData: SessionUser = {
      id: user.id,
      username: user.username,
      name: user.full_name,
      email: user.email,
      role: user.role
    };

    SESSIONS[sessionId] = sessionData;

    // Set secure cookie
    res.cookie('flora_session', sessionId, {
      httpOnly: true,
      maxAge: 24 * 60 * 60 * 1000, // 1 day
      sameSite: 'lax',
      secure: false
    });

    return res.json({
      success: true,
      message: `Login berhasil. Selamat datang, ${user.full_name}.`,
      user: sessionData
    });

  } catch (error: any) {
    console.error('Login API Error:', error);
    return res.status(500).json({ error: 'Terjadi kesalahan sistem saat login.' });
  }
});

// 3. GET CURRENT LOGGED IN USER SESSION
app.get('/api/me', (req, res) => {
  const sessionId = req.cookies?.flora_session;
  if (sessionId && SESSIONS[sessionId]) {
    return res.json({ loggedIn: true, user: SESSIONS[sessionId] });
  }
  return res.json({ loggedIn: false });
});

// 4. LOGOUT ENDPOINT
app.post('/api/logout', (req, res) => {
  const sessionId = req.cookies?.flora_session;
  if (sessionId) {
    delete SESSIONS[sessionId];
  }
  res.clearCookie('flora_session');
  return res.json({ success: true, message: 'Anda telah berhasil keluar dari sistem.' });
});

// ==========================================
// STORE DATABASE CRUD API (Categories, Products, Orders, Settings)
// ==========================================

// Helper: read store database
function getStoreDb(): any {
  try {
    if (!fs.existsSync(STORE_DB_FILE)) {
      const initialData = {
        categories: [],
        products: [],
        orders: [],
        settings: {
          app_name: 'FloraPremium',
          app_description: '',
          bank_name: 'BCA',
          bank_account_no: '8920194812',
          bank_recipient: 'Siti Nurbayanti',
          qris_url: '',
          ewallet_no: '081298765432',
          whatsapp_no: '6281298765432',
          address: '',
          shipping_cost_flat: 25000,
flash_sale_active: false,
          flash_sale_start_time: '',
          flash_sale_end_time: ''
        }
      };
      fs.writeFileSync(STORE_DB_FILE, JSON.stringify(initialData, null, 2), 'utf-8');
      return initialData;
    }
    const data = fs.readFileSync(STORE_DB_FILE, 'utf-8');
    return JSON.parse(data);
  } catch (e) {
    console.error('Error reading store DB:', e);
    return { categories: [], products: [], orders: [], settings: {} };
  }
}

function saveStoreDb(data: any) {
  try {
    fs.writeFileSync(STORE_DB_FILE, JSON.stringify(data, null, 2), 'utf-8');
  } catch (e) {
    console.error('Error writing to store DB:', e);
  }
}

// -------------------------------------------------------
// CATEGORIES API
// -------------------------------------------------------

// GET all categories
app.get('/api/categories', (req, res) => {
  const db = getStoreDb();
  res.json(db.categories);
});

// POST add category
app.post('/api/categories', (req, res) => {
  const db = getStoreDb();
  const { name, description } = req.body;
  if (!name || !name.trim()) {
    return res.status(400).json({ error: 'Nama kategori wajib diisi.' });
  }
  const slug = name.toLowerCase().replace(/ /g, '-').replace(/[^a-z0-9-]/g, '');
  const nextId = db.categories.length > 0 ? Math.max(...db.categories.map((c: any) => c.id)) + 1 : 1;
  const newCat = {
    id: nextId,
    name: name.trim(),
    slug,
    description: description || ''
  };
  db.categories.push(newCat);
  saveStoreDb(db);
  console.log(`[Store DB] Category added: ${newCat.name} (ID: ${newCat.id})`);
  res.status(201).json(newCat);
});

// PUT update category
app.put('/api/categories/:id', (req, res) => {
  const db = getStoreDb();
  const id = parseInt(req.params.id);
  const { name, description } = req.body;
  const index = db.categories.findIndex((c: any) => c.id === id);
  if (index === -1) {
    return res.status(404).json({ error: 'Kategori tidak ditemukan.' });
  }
  if (!name || !name.trim()) {
    return res.status(400).json({ error: 'Nama kategori wajib diisi.' });
  }
  const slug = name.toLowerCase().replace(/ /g, '-').replace(/[^a-z0-9-]/g, '');
  db.categories[index] = {
    ...db.categories[index],
    name: name.trim(),
    slug,
    description: description || db.categories[index].description
  };
  saveStoreDb(db);
  console.log(`[Store DB] Category updated: ${db.categories[index].name} (ID: ${id})`);
  res.json(db.categories[index]);
});

// DELETE category
app.delete('/api/categories/:id', (req, res) => {
  const db = getStoreDb();
  const id = parseInt(req.params.id);
  const index = db.categories.findIndex((c: any) => c.id === id);
  if (index === -1) {
    return res.status(404).json({ error: 'Kategori tidak ditemukan.' });
  }
  const deleted = db.categories.splice(index, 1)[0];
  saveStoreDb(db);
  console.log(`[Store DB] Category deleted: ${deleted.name} (ID: ${id})`);
  res.json({ success: true, message: 'Kategori berhasil dihapus.' });
});

// -------------------------------------------------------
// PRODUCTS API
// -------------------------------------------------------

// GET all products
app.get('/api/products', (req, res) => {
  const db = getStoreDb();
  res.json(db.products);
});

// POST add/update product (if body has id > 0, update; else add)
app.post('/api/products', (req, res) => {
  const db = getStoreDb();
  const prod = req.body;

  if (!prod.name || !prod.name.trim() || !prod.price || prod.price <= 0) {
    return res.status(400).json({ error: 'Nama dan harga produk wajib diisi dengan benar.' });
  }

  const slug = prod.name.toLowerCase().replace(/ /g, '-').replace(/[^a-z0-9-]/g, '');

  if (prod.id && prod.id > 0) {
    // UPDATE existing product
    const index = db.products.findIndex((p: any) => p.id === prod.id);
    if (index === -1) {
      return res.status(404).json({ error: 'Produk tidak ditemukan.' });
    }
    db.products[index] = {
      ...db.products[index],
      category_id: prod.category_id || db.products[index].category_id,
      name: prod.name.trim(),
      slug,
      price: prod.price,
      description: prod.description || '',
      care_instructions: prod.care_instructions || '',
      image_url: prod.image_url || 'https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=600',
      stock: prod.stock !== undefined ? prod.stock : db.products[index].stock,
      is_flash_sale: prod.is_flash_sale || false,
      flash_sale_price: prod.is_flash_sale ? (prod.flash_sale_price || null) : null,
      is_best_seller: prod.is_best_seller || false,
      is_premium: prod.is_premium || false
    };
    saveStoreDb(db);
    console.log(`[Store DB] Product updated: ${db.products[index].name} (ID: ${prod.id})`);
    res.json(db.products[index]);
  } else {
    // ADD new product
    const nextId = db.products.length > 0 ? Math.max(...db.products.map((p: any) => p.id)) + 1 : 1;
    const newProd = {
      id: nextId,
      category_id: prod.category_id || 1,
      name: prod.name.trim(),
      slug,
      price: prod.price,
      description: prod.description || '',
      care_instructions: prod.care_instructions || '',
      image_url: prod.image_url || 'https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=600',
      stock: prod.stock !== undefined ? prod.stock : 0,
      is_flash_sale: prod.is_flash_sale || false,
      flash_sale_price: prod.is_flash_sale ? (prod.flash_sale_price || null) : null,
      is_best_seller: prod.is_best_seller || false,
      is_premium: prod.is_premium || false
    };
    db.products.push(newProd);
    saveStoreDb(db);
    console.log(`[Store DB] Product added: ${newProd.name} (ID: ${nextId})`);
    res.status(201).json(newProd);
  }
});

// DELETE product
app.delete('/api/products/:id', (req, res) => {
  const db = getStoreDb();
  const id = parseInt(req.params.id);
  const index = db.products.findIndex((p: any) => p.id === id);
  if (index === -1) {
    return res.status(404).json({ error: 'Produk tidak ditemukan.' });
  }
  const deleted = db.products.splice(index, 1)[0];
  saveStoreDb(db);
  console.log(`[Store DB] Product deleted: ${deleted.name} (ID: ${id})`);
  res.json({ success: true, message: 'Produk berhasil dihapus.' });
});

// -------------------------------------------------------
// ORDERS API
// -------------------------------------------------------

// GET all orders
app.get('/api/orders', (req, res) => {
  const db = getStoreDb();
  res.json(db.orders);
});

// PUT update order (status, tracking, payment)
app.put('/api/orders/:id', (req, res) => {
  const db = getStoreDb();
  const id = parseInt(req.params.id);
  const index = db.orders.findIndex((o: any) => o.id === id);
  if (index === -1) {
    return res.status(404).json({ error: 'Pesanan tidak ditemukan.' });
  }
  const update = req.body;
  db.orders[index] = {
    ...db.orders[index],
    ...update,
    id // ensure id doesn't change
  };
  saveStoreDb(db);
  console.log(`[Store DB] Order updated: ${db.orders[index].order_code} (ID: ${id})`);
  res.json(db.orders[index]);
});

// -------------------------------------------------------
// SETTINGS API
// -------------------------------------------------------

// GET settings
app.get('/api/settings', (req, res) => {
  const db = getStoreDb();
  
  // Auto-expiry: flash sale only active if current time is BETWEEN start and end time
  if (db.settings.flash_sale_active) {
    const now = new Date();
    
    // If start time is set and hasn't been reached yet, deactivate
    if (db.settings.flash_sale_start_time) {
      const startTime = new Date(db.settings.flash_sale_start_time);
      if (now < startTime) {
        db.settings.flash_sale_active = false;
        saveStoreDb(db);
        console.log(`[Store DB] Flash sale not yet started. Start at ${db.settings.flash_sale_start_time}`);
      }
    }
    
    // If end time is set and has passed, deactivate
    if (db.settings.flash_sale_end_time) {
      const endTime = new Date(db.settings.flash_sale_end_time);
      if (endTime <= now) {
        db.settings.flash_sale_active = false;
        saveStoreDb(db);
        console.log(`[Store DB] Flash sale auto-expired at ${now.toISOString()}`);
      }
    }
  }
  
  res.json(db.settings);
});

// PUT update settings
app.put('/api/settings', (req, res) => {
  const db = getStoreDb();
  const updates = req.body;
  db.settings = {
    ...db.settings,
    ...updates
  };
  saveStoreDb(db);
  console.log(`[Store DB] Settings updated.`);
  res.json(db.settings);
});

// -------------------------------------------------------
// ARTICLES (Edukasi Perawatan) API
// -------------------------------------------------------

// GET all articles
app.get('/api/articles', (req, res) => {
  const db = getStoreDb();
  res.json(db.articles || []);
});

// POST add article
app.post('/api/articles', (req, res) => {
  const db = getStoreDb();
  const art = req.body;

  if (!art.title || !art.title.trim()) {
    return res.status(400).json({ error: 'Judul artikel wajib diisi.' });
  }

  const slug = art.title.toLowerCase().replace(/ /g, '-').replace(/[^a-z0-9-]/g, '');

  if (art.id && art.id > 0) {
    // UPDATE
    const index = (db.articles || []).findIndex((a: any) => a.id === art.id);
    if (index === -1) {
      return res.status(404).json({ error: 'Artikel tidak ditemukan.' });
    }
    if (!db.articles) db.articles = [];
    db.articles[index] = {
      ...db.articles[index],
      title: art.title.trim(),
      slug,
      content: art.content || '',
      image_url: art.image_url || '',
      author: art.author || 'Admin',
      is_published: art.is_published !== undefined ? art.is_published : true
    };
    saveStoreDb(db);
    console.log(`[Store DB] Article updated: ${db.articles[index].title} (ID: ${art.id})`);
    res.json(db.articles[index]);
  } else {
    // ADD
    if (!db.articles) db.articles = [];
    const nextId = db.articles.length > 0 ? Math.max(...db.articles.map((a: any) => a.id)) + 1 : 1;
    const newArt = {
      id: nextId,
      title: art.title.trim(),
      slug,
      content: art.content || '',
      image_url: art.image_url || '',
      author: art.author || 'Admin',
      is_published: art.is_published !== undefined ? art.is_published : true,
      created_at: new Date().toISOString()
    };
    db.articles.push(newArt);
    saveStoreDb(db);
    console.log(`[Store DB] Article added: ${newArt.title} (ID: ${nextId})`);
    res.status(201).json(newArt);
  }
});

// DELETE article
app.delete('/api/articles/:id', (req, res) => {
  const db = getStoreDb();
  const id = parseInt(req.params.id);
  if (!db.articles) db.articles = [];
  const index = db.articles.findIndex((a: any) => a.id === id);
  if (index === -1) {
    return res.status(404).json({ error: 'Artikel tidak ditemukan.' });
  }
  const deleted = db.articles.splice(index, 1)[0];
  saveStoreDb(db);
  console.log(`[Store DB] Article deleted: ${deleted.title} (ID: ${id})`);
  res.json({ success: true, message: 'Artikel berhasil dihapus.' });
});

// -------------------------------------------------------
// IMAGE UPLOAD API (Base64 to file)
// -------------------------------------------------------
import { v4 as uuidv4 } from 'uuid';

const UPLOADS_DIR = path.join(process.cwd(), 'public', 'uploads');
if (!fs.existsSync(UPLOADS_DIR)) {
  fs.mkdirSync(UPLOADS_DIR, { recursive: true });
}

app.post('/api/upload', (req, res) => {
  try {
    const { image } = req.body; // base64 data URL
    if (!image) {
      return res.status(400).json({ error: 'Data gambar tidak ditemukan.' });
    }

    // Extract base64 data
    const matches = image.match(/^data:image\/([a-zA-Z]+);base64,(.+)$/);
    if (!matches || matches.length !== 3) {
      return res.status(400).json({ error: 'Format data gambar tidak valid.' });
    }

    const ext = matches[1] === 'jpeg' ? 'jpg' : matches[1];
    const buffer = Buffer.from(matches[2], 'base64');
    const filename = `article_${Date.now()}_${uuidv4().substring(0, 8)}.${ext}`;
    const filepath = path.join(UPLOADS_DIR, filename);

    fs.writeFileSync(filepath, buffer);

    const url = `/uploads/${filename}`;
    console.log(`[Upload] Image saved: ${url}`);
    res.json({ url });
  } catch (e: any) {
    console.error('Upload error:', e);
    res.status(500).json({ error: 'Gagal mengupload gambar.' });
  }
});

// Serve uploaded files statically
app.use('/uploads', express.static(UPLOADS_DIR));

// ==========================================
// VITE DEV SERVER AND PRODUCTION INDEX FLOW
// ==========================================

async function startServer() {
  if (process.env.NODE_ENV !== 'production') {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: 'spa'
    });
    app.use(vite.middlewares);
  } else {
    const distPath = path.join(process.cwd(), 'dist');
    app.use(express.static(distPath));
    app.get('*', (req, res) => {
      res.sendFile(path.join(distPath, 'index.html'));
    });
  }

  app.listen(PORT, '0.0.0.0', () => {
    console.log(`Server is running at http://localhost:${PORT}`);
  });
}

startServer();
