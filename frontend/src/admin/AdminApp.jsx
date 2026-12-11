import { useCallback, useEffect, useMemo, useState } from 'react';
import { NavLink, Route, Routes, useLocation, useNavigate } from 'react-router-dom';
import axios from 'axios';
import {
  ArrowUpRight, Boxes, ChartNoAxesCombined,
  Check, ChevronDown, CircleHelp, ClipboardList, CreditCard, LayoutDashboard,
  LogOut, Menu, MessageSquareText, Package, Plus, Search, Settings, ShieldCheck,
  ShoppingBag, ShoppingCart, Sparkles, Tag, Trash2, Users,
  X, Pencil, Eye, AlertTriangle, LoaderCircle, RefreshCw, CalendarDays,
} from 'lucide-react';
import './admin.css';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '',
  withCredentials: true,
  withXSRFToken: true,
  headers: { Accept: 'application/json' },
});

const navItems = [
  { label: 'Overview', path: '/admin', icon: LayoutDashboard, exact: true },
  { label: 'Products', path: '/admin/products', icon: Package, resource: 'products' },
  { label: 'Orders', path: '/admin/orders', icon: ShoppingCart, resource: 'orders' },
  { label: 'Customers', path: '/admin/customers', icon: Users, resource: 'customers' },
  { label: 'Team members', path: '/admin/users', icon: ShieldCheck, resource: 'users' },
  { label: 'Offers', path: '/admin/offers', icon: Tag, resource: 'offers' },
  { label: 'Reviews', path: '/admin/reviews', icon: MessageSquareText, resource: 'reviews' },
  { label: 'Inventory', path: '/admin/inventory', icon: Boxes, resource: 'inventory' },
  { label: 'Analytics', path: '/admin/analytics', icon: ChartNoAxesCombined, resource: 'analytics' },
  { label: 'Settings', path: '/admin/settings', icon: Settings },
];

const money = (value) => new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(Number(value || 0));
const date = (value) => value ? new Date(value).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' }) : '—';
const statusClass = (value = '') => `status status-${String(value).toLowerCase()}`;

function AdminApp() {
  const [user, setUser] = useState(null);
  const [checking, setChecking] = useState(true);
  const [mobileOpen, setMobileOpen] = useState(false);
  const location = useLocation();
  const navigate = useNavigate();
  const isLogin = location.pathname === '/admin/login';

  const loadUser = useCallback(async () => {
    try {
      await api.get('/api/admin/csrf');
      const response = await api.get('/api/admin/me');
      setUser(response.data.user);
    } catch {
      setUser(null);
    } finally {
      setChecking(false);
    }
  }, []);

  useEffect(() => { loadUser(); }, [loadUser]);

  const logout = async () => {
    try { await api.post('/api/admin/logout'); } catch { /* session may already be expired */ }
    setUser(null);
    navigate('/admin/login');
  };

  if (checking && !isLogin) return <div className="admin-loading"><LoaderCircle className="spin"/> Checking your session…</div>;
  if (!user && !isLogin) return <LoginPage onLogin={(nextUser) => { setUser(nextUser); navigate('/admin'); }} />;
  if (user && isLogin) return <NavigateToDashboard />;

  return (
    <div className="admin-shell">
      <aside className={`admin-sidebar ${mobileOpen ? 'is-open' : ''}`}>
        <div className="admin-brand"><div className="brand-mark"><ShoppingBag size={20}/></div><div><strong>MODERN<span>COMMERCE</span></strong><small>CONTROL CENTER</small></div><button className="icon-button sidebar-close" onClick={() => setMobileOpen(false)}><X size={18}/></button></div>
        <div className="sidebar-caption">WORKSPACE</div>
        <nav className="admin-nav">
          {navItems.map((item) => {
            const Icon = item.icon;
            return <NavLink key={item.path} to={item.path} end={item.exact} onClick={() => setMobileOpen(false)} className={({ isActive }) => `nav-item ${isActive ? 'active' : ''}`}><Icon size={18}/><span>{item.label}</span>{item.label === 'Orders' && <span className="nav-dot"/>}</NavLink>;
          })}
        </nav>
        <div className="sidebar-bottom"><div className="help-card"><div className="help-icon"><CircleHelp size={18}/></div><strong>Need a hand?</strong><p>Visit the help center for tips and guides.</p><button onClick={() => window.open('https://laravel.com/docs', '_blank')}>Help center <ArrowUpRight size={13}/></button></div><div className="sidebar-user"><div className="avatar">{user?.name?.slice(0, 1)?.toUpperCase() || 'A'}</div><div className="sidebar-user-info"><strong>{user?.name}</strong><small>{user?.role || 'Administrator'}</small></div><button className="icon-button" title="Sign out" onClick={logout}><LogOut size={17}/></button></div></div>
      </aside>
      {mobileOpen && <button aria-label="Close navigation" className="sidebar-scrim" onClick={() => setMobileOpen(false)}/>}
      <main className="admin-main">
        <header className="admin-topbar"><button className="icon-button mobile-menu" onClick={() => setMobileOpen(true)}><Menu size={21}/></button><div className="breadcrumbs"><span>Workspace</span><span>/</span><strong>{navItems.find((n) => n.path === location.pathname)?.label || (location.pathname === '/admin' ? 'Overview' : 'Dashboard')}</strong></div><div className="topbar-actions"><div className="topbar-date"><CalendarDays size={15}/>{new Date().toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric' })}</div><div className="topbar-avatar">{user?.name?.slice(0, 1)?.toUpperCase() || 'A'}</div></div></header>
        <div className="admin-content"><Routes>
          <Route index element={<OverviewPage/>}/>
          <Route path="products" element={<ResourcePage resource="products" title="Products" subtitle="Manage your catalog, pricing and product details."/>}/>
          <Route path="orders" element={<ResourcePage resource="orders" title="Orders" subtitle="Track purchases and keep every order moving."/>}/>
          <Route path="customers" element={<ResourcePage resource="customers" title="Customers" subtitle="Your customer directory and account details."/>}/>
          <Route path="users" element={<ResourcePage resource="users" title="Team members" subtitle="Manage the people who can access your workspace."/>}/>
          <Route path="offers" element={<ResourcePage resource="offers" title="Offers & discounts" subtitle="Create and manage promotional campaigns."/>}/>
          <Route path="reviews" element={<ResourcePage resource="reviews" title="Product reviews" subtitle="Review customer feedback and moderation status."/>}/>
          <Route path="inventory" element={<ResourcePage resource="inventory" title="Inventory" subtitle="Monitor stock levels and product availability."/>}/>
          <Route path="analytics" element={<AnalyticsPage/>}/>
          <Route path="settings" element={<SettingsPage user={user}/>}/>
          <Route path="*" element={<OverviewPage/>}/>
        </Routes></div>
      </main>
    </div>
  );
}

function NavigateToDashboard() { const navigate = useNavigate(); useEffect(() => navigate('/admin', { replace: true }), [navigate]); return null; }

function LoginPage({ onLogin }) {
  const [form, setForm] = useState({ email: '', password: '', remember: true });
  const [error, setError] = useState('');
  const [busy, setBusy] = useState(false);
  const submit = async (event) => {
    event.preventDefault(); setBusy(true); setError('');
    try { await api.get('/api/admin/csrf'); const result = await api.post('/api/admin/login', form); onLogin(result.data.user); }
    catch (err) { setError(err.response?.data?.message || 'Unable to sign in. Please check your details and try again.'); }
    finally { setBusy(false); }
  };
  return <div className="login-screen"><div className="login-decoration decoration-one"/><div className="login-decoration decoration-two"/><form className="login-card" onSubmit={submit}><div className="login-logo"><div className="brand-mark"><ShoppingBag size={21}/></div><span>MODERN<span>COMMERCE</span></span></div><div className="eyebrow"><Sparkles size={14}/> ADMIN WORKSPACE</div><h1>Welcome back</h1><p className="muted">Sign in to manage your store and keep things running smoothly.</p>{error && <div className="error-banner">{error}</div>}<label>Email address<input type="email" autoComplete="username" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} placeholder="admin@example.com" required/></label><label>Password<input type="password" autoComplete="current-password" value={form.password} onChange={(e) => setForm({ ...form, password: e.target.value })} placeholder="Enter your password" required/></label><label className="remember-row"><input type="checkbox" checked={form.remember} onChange={(e) => setForm({ ...form, remember: e.target.checked })}/> Keep me signed in</label><button className="primary-button login-submit" disabled={busy}>{busy ? <LoaderCircle className="spin" size={17}/> : 'Sign in to dashboard'} <ArrowUpRight size={16}/></button><small className="login-footnote">Secure administrator access · Modern Commerce</small></form></div>;
}

function PageHeading({ eyebrow = 'STORE MANAGEMENT', title, subtitle, action }) { return <div className="page-heading"><div><div className="eyebrow">{eyebrow}</div><h1>{title}</h1><p>{subtitle}</p></div>{action}</div>; }

function OverviewPage() {
  const [data, setData] = useState(null); const [loading, setLoading] = useState(true); const [error, setError] = useState('');
  const refresh = useCallback(async () => { setLoading(true); setError(''); try { const r = await api.get('/api/admin/dashboard'); setData(r.data); } catch (e) { setError(e.response?.data?.message || 'Could not load dashboard data.'); } finally { setLoading(false); } }, []);
  useEffect(() => { refresh(); }, [refresh]);
  const stats = data?.stats || {};
  const cards = [
    { label: 'Total revenue', value: money(stats.revenue), icon: CreditCard, note: 'All non-cancelled orders', tone: 'violet' },
    { label: 'Total orders', value: stats.orders ?? '—', icon: ShoppingCart, note: `${stats.pending_orders || 0} awaiting processing`, tone: 'blue' },
    { label: 'Products', value: stats.products ?? '—', icon: Package, note: 'Active catalog items', tone: 'orange' },
    { label: 'Customers', value: stats.customers ?? '—', icon: Users, note: 'Registered accounts', tone: 'green' },
  ];
  return <><PageHeading title="Good day" subtitle="Here's what's happening with your store today." action={<button className="secondary-button" onClick={refresh}><RefreshCw size={15}/> Refresh</button>}/>{error && <div className="error-banner">{error}</div>}{loading && !data ? <Loading/> : <><div className="stats-grid">{cards.map((card) => <StatCard key={card.label} {...card}/>)}</div><div className="overview-grid"><section className="panel revenue-panel"><div className="panel-heading"><div><h2>Revenue overview</h2><p>Revenue performance over the last 6 months</p></div><span className="period-pill">Last 6 months</span></div><RevenueChart data={data?.revenue || []}/></section><section className="panel stock-panel"><div className="panel-heading"><div><h2>Stock alerts</h2><p>Products that need attention</p></div><span className="alert-count"><AlertTriangle size={14}/>{stats.low_stock || 0}</span></div>{(data?.low_stock_products || []).length ? data.low_stock_products.map((p) => <div className="stock-row" key={p.id}><div className="product-mini-icon"><Package size={16}/></div><div className="stock-product"><strong>{p.name}</strong><small>{p.category || 'Uncategorized'}</small></div><span className={`stock-count ${Number(p.stock) <= 3 ? 'critical' : ''}`}>{p.stock} left</span></div>) : <EmptyState text="All products are well stocked."/>}</section></div><section className="panel table-panel"><div className="panel-heading"><div><h2>Recent orders</h2><p>A quick look at the latest activity</p></div><NavLink className="text-link" to="/admin/orders">View all orders <ArrowUpRight size={14}/></NavLink></div><OrdersTable rows={data?.latest_orders || []}/></section></>}</>;
}

function StatCard({ label, value, icon: Icon, note, tone }) { return <div className="stat-card"><div className="stat-top"><span>{label}</span><div className={`stat-icon ${tone}`}><Icon size={19}/></div></div><div className="stat-value">{value}</div><div className="stat-note"><span className="note-dot"/>{note}</div></div>; }
function RevenueChart({ data }) { const max = Math.max(1, ...data.map((d) => Number(d.value || 0))); const points = data.map((d, i) => `${data.length < 2 ? 50 : 30 + (i * 540) / (data.length - 1)},${148 - (Number(d.value || 0) / max) * 118}`).join(' '); return <div className="chart-wrap"><div className="chart-y-labels"><span>{money(max)}</span><span>{money(max * .66)}</span><span>{money(max * .33)}</span><span>$0</span></div><div className="chart-main"><svg viewBox="0 0 600 165" preserveAspectRatio="none" role="img" aria-label="Revenue chart"><defs><linearGradient id="revenueFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stopColor="#7367f0" stopOpacity=".22"/><stop offset="100%" stopColor="#7367f0" stopOpacity="0"/></linearGradient></defs>{[30,68,106,148].map((y) => <line key={y} x1="0" x2="600" y1={y} y2={y} stroke="#edf0f5" strokeDasharray="4 5"/>)}<polygon points={`30,148 ${points} 570,148`} fill="url(#revenueFill)"/><polyline points={points} fill="none" stroke="#7367f0" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round"/>{data.map((d,i) => <circle key={d.label} cx={data.length < 2 ? 300 : 30 + (i * 540) / (data.length - 1)} cy={148 - (Number(d.value || 0) / max) * 118} r="4" fill="#fff" stroke="#7367f0" strokeWidth="2"/>)}</svg><div className="chart-x-labels">{data.map((d) => <span key={d.label}>{d.label}</span>)}</div></div></div>; }
function OrdersTable({ rows, onStatus, onEdit, onDelete }) { return <div className="table-scroll"><table className="data-table"><thead><tr><th>ORDER</th><th>CUSTOMER</th><th>PRODUCT</th><th>DATE</th><th>AMOUNT</th><th>STATUS</th>{onEdit && <th>ACTIONS</th>}</tr></thead><tbody>{rows.map((o) => <tr key={o.id}><td className="strong-cell">#{o.id}</td><td><strong>{o.customer?.name || 'Customer'}</strong><small className="cell-sub">{o.customer?.email || ''}</small></td><td>{o.product?.name || '—'}</td><td>{date(o.created_at)}</td><td className="strong-cell">{money(o.total_price)}</td><td>{onStatus ? <select className="status-select" value={o.status} onChange={(e) => onStatus(o,e.target.value)}><option value="pending">Pending</option><option value="processing">Processing</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select> : <span className={statusClass(o.status)}>{o.status}</span>}</td>{onEdit && <td><div className="row-actions"><button className="icon-button" title="Edit" onClick={() => onEdit(o)}><Pencil size={15}/></button><button className="icon-button danger-hover" title="Delete" onClick={() => onDelete(o)}><Trash2 size={15}/></button></div></td>}</tr>)}{!rows.length && <tr><td colSpan={onEdit ? 7 : 6}><EmptyState text="No orders yet."/></td></tr>}</tbody></table></div>; }

const configs = {
  products: { columns: ['Product', 'Category', 'Price', 'Stock', 'Units sold'], create: true, fields: [{ name:'name', label:'Product name', required:true }, { name:'company', label:'Brand / Company', required:true }, { name:'category', label:'Category', required:true }, { name:'price', label:'Price', type:'number', required:true }, { name:'stock', label:'Stock quantity', type:'number', required:true }, { name:'count', label:'Units sold', type:'number' }, { name:'description', label:'Description', type:'textarea' }, { name:'img', label:'Product images (JPG, PNG, WEBP · max 2MB each)', type:'file', multiple:true, required:true, editOptional:true }] },
  customers: { columns: ['Customer', 'Email', 'Phone', 'Address', 'Joined'], create: true, fields: [{ name:'name', label:'Full name', required:true }, { name:'email', label:'Email', type:'email', required:true }, { name:'phone', label:'Phone' }, { name:'address', label:'Address', type:'textarea' }, { name:'password', label:'Password', type:'password', required:true, editOptional:true }, { name:'role', label:'Account type', type:'select', options:['user','admin'], required:true }] },
  users: { columns: ['Team member', 'Email', 'Role', 'Joined'], create: true, fields: [{ name:'name', label:'Full name', required:true }, { name:'email', label:'Email', type:'email', required:true }, { name:'password', label:'Password', type:'password', required:true, editOptional:true }, { name:'role', label:'Access role', type:'select', options:['owner','admin','editor'], required:true }] },
  offers: { columns: ['Product', 'Discount', 'Old price', 'New price', 'Period', 'Status'], create: true, fields: [{ name:'product_id', label:'Product ID', type:'number', required:true }, { name:'discount', label:'Discount %', type:'number', required:true }, { name:'start_date', label:'Start date', type:'date', required:true }, { name:'end_date', label:'End date', type:'date', required:true }] },
  orders: { columns: ['Order', 'Customer', 'Product', 'Date', 'Amount', 'Status'], create: true, fields: [{ name:'customer_id', label:'Customer ID', type:'number', required:true }, { name:'product_id', label:'Product ID', type:'number', required:true }, { name:'quantity', label:'Quantity', type:'number', required:true }, { name:'status', label:'Order status', type:'select', options:['pending','processing','completed','cancelled'], required:true }] },
  reviews: { columns: ['Review', 'Product', 'Rating', 'Comment', 'Date', 'Status'] },
  inventory: { columns: ['Product', 'Category', 'In stock', 'Units sold', 'Availability'] },
};

function ResourcePage({ resource, title, subtitle }) {
  const config = configs[resource]; const [rows, setRows] = useState([]); const [meta, setMeta] = useState(null); const [loading, setLoading] = useState(true); const [search, setSearch] = useState(''); const [page, setPage] = useState(1); const [modal, setModal] = useState(null); const [saving, setSaving] = useState(false); const [error, setError] = useState(''); const [notice, setNotice] = useState('');
  const load = useCallback(async () => { setLoading(true); setError(''); try { const r = await api.get(`/api/admin/${resource}`, { params: { search, page } }); setRows(r.data.data || []); setMeta(r.data); } catch (e) { setError(e.response?.data?.message || 'Could not load records.'); } finally { setLoading(false); } }, [resource, search, page]);
  useEffect(() => { const timer = setTimeout(load, 220); return () => clearTimeout(timer); }, [load]);
  const remove = async (row) => { if (!window.confirm(`Delete ${resource.slice(0,-1)} #${row.id}? This action cannot be undone.`)) return; try { await api.delete(`/api/admin/${resource}/${row.id}`); setNotice('Record deleted successfully.'); load(); } catch (e) { setError(e.response?.data?.message || 'Delete failed.'); } };
  const changeStatus = async (row, status) => { try { await api.patch(`/api/admin/${resource}/${row.id}/status`, { status }); setNotice('Status updated.'); load(); } catch (e) { setError(e.response?.data?.message || 'Could not update status.'); } };
  const save = async (event) => { event.preventDefault(); setSaving(true); setError(''); const form = event.currentTarget; const body = new FormData(form); if (resource === 'products' && !body.has('count')) body.set('count', '0'); try { if (modal?.row) { body.append('_method', 'PUT'); await api.post(`/api/admin/${resource}/${modal.row.id}`, body); } else { await api.post(`/api/admin/${resource}`, body); } setModal(null); setNotice('Changes saved successfully.'); load(); } catch (e) { const errors = e.response?.data?.errors; setError(errors ? Object.values(errors).flat().join(' ') : (e.response?.data?.message || 'Could not save changes.')); } finally { setSaving(false); } };
  const pageAction = config.create ? <button className="primary-button" onClick={() => { setError(''); setModal({ row:null }); }}><Plus size={16}/> Add {resource === 'users' ? 'member' : resource === 'offers' ? 'offer' : resource === 'orders' ? 'order' : resource.slice(0,-1)}</button> : null;
  return <><PageHeading title={title} subtitle={subtitle} action={pageAction}/>{error && <div className="error-banner">{error}<button onClick={() => setError('')}><X size={14}/></button></div>}{notice && <div className="success-banner"><Check size={15}/>{notice}<button onClick={() => setNotice('')}><X size={14}/></button></div>}<section className="panel resource-panel"><div className="resource-toolbar"><div className="search-box"><Search size={16}/><input placeholder={`Search ${title.toLowerCase()}…`} value={search} onChange={(e) => { setSearch(e.target.value); setPage(1); }}/>{search && <button onClick={() => { setSearch(''); setPage(1); }}><X size={14}/></button>}</div><div className="toolbar-right"><span>{meta?.total ?? rows.length} records</span><button className="icon-button" onClick={load} title="Refresh"><RefreshCw size={16}/></button></div></div>{loading ? <Loading/> : <ResourceTable resource={resource} rows={rows} onDelete={remove} onStatus={changeStatus} onEdit={(row) => { setError(''); setModal({ row }); }}/>}{meta?.last_page > 1 && <div className="pagination-footer"><span>Showing {meta.from || 0}–{meta.to || 0} of {meta.total} records</span><div><button className="secondary-button" disabled={page <= 1} onClick={() => setPage((v) => Math.max(1, v - 1))}>Previous</button><span>Page {meta.current_page} of {meta.last_page}</span><button className="secondary-button" disabled={page >= meta.last_page} onClick={() => setPage((v) => Math.min(meta.last_page, v + 1))}>Next</button></div></div>}</section>{modal && <RecordModal resource={resource} config={config} row={modal.row} onClose={() => setModal(null)} onSubmit={save} saving={saving} error={error} setError={setError}/>}</>;
}

function ResourceTable({ resource, rows, onDelete, onStatus, onEdit }) {
  if (resource === 'orders') return <OrdersTable rows={rows} onStatus={onStatus} onEdit={onEdit} onDelete={onDelete}/>;
  const cols = configs[resource].columns;
  return <div className="table-scroll"><table className="data-table"><thead><tr>{cols.map((c) => <th key={c}>{c}</th>)}{['products','customers','users','offers','reviews'].includes(resource) && <th>ACTIONS</th>}</tr></thead><tbody>{rows.map((r) => <tr key={r.id}>
    {resource === 'products' && <><td><div className="product-cell"><div className="table-product-icon"><Package size={16}/></div><div><strong>{r.name}</strong><small className="cell-sub">{r.company || `SKU-${r.id}`}</small></div></div></td><td>{r.category || '—'}</td><td className="strong-cell">{money(r.price)}</td><td><span className={Number(r.stock) <= 10 ? 'stock-count critical' : 'stock-count'}>{r.stock}</span></td><td>{r.count ?? 0}</td></>}
    {resource === 'customers' && <><td><div className="person-cell"><div className="avatar soft">{r.name?.slice(0,1)?.toUpperCase()}</div><strong>{r.name}</strong></div></td><td>{r.email}</td><td>{r.phone || '—'}</td><td className="truncate-cell">{r.address || '—'}</td><td>{date(r.created_at)}</td></>}
    {resource === 'users' && <><td><div className="person-cell"><div className="avatar soft">{r.name?.slice(0,1)?.toUpperCase()}</div><strong>{r.name}</strong></div></td><td>{r.email}</td><td><span className="role-pill">{r.role}</span></td><td>{date(r.created_at)}</td></>}
    {resource === 'offers' && <><td><strong>{r.product?.name || `Product #${r.product_id}`}</strong></td><td>{r.discount}%</td><td>{money(r.old_price)}</td><td className="strong-cell">{money(r.new_price)}</td><td>{date(r.start_date)} – {date(r.end_date)}</td><td><span className={statusClass(r.status)}>{r.status}</span></td></>}
    {resource === 'reviews' && <><td><strong>{r.customer_name}</strong></td><td>{r.product?.name || '—'}</td><td><span className="rating-stars">★ {r.rating}/5</span></td><td className="truncate-cell">{r.comment}</td><td>{date(r.created_at)}</td><td><select className="status-select" value={r.status} onChange={(e) => onStatus(r,e.target.value)}><option value="pending">Pending</option><option value="approved">Approved</option><option value="rejected">Rejected</option></select></td></>}
    {resource === 'inventory' && <><td><strong>{r.name}</strong></td><td>{r.category || '—'}</td><td><span className={Number(r.stock) <= 10 ? 'stock-count critical' : 'stock-count'}>{r.stock}</span></td><td>{r.count ?? 0}</td><td><span className={statusClass(Number(r.stock) <= 0 ? 'cancelled' : Number(r.stock) <= 10 ? 'pending' : 'completed')}>{Number(r.stock) <= 0 ? 'Out of stock' : Number(r.stock) <= 10 ? 'Low stock' : 'In stock'}</span></td></>}
    {['products','customers','users','offers','orders'].includes(resource) && <td><div className="row-actions"><button className="icon-button" title="Edit" onClick={() => onEdit(r)}><Pencil size={15}/></button><button className="icon-button danger-hover" title="Delete" onClick={() => onDelete(r)}><Trash2 size={15}/></button></div></td>}
  </tr>)}{!rows.length && <tr><td colSpan={cols.length + 1}><EmptyState text="No records found. Try changing your search or add a new record."/></td></tr>}</tbody></table></div>;
}

function RecordModal({ resource, config, row, onClose, onSubmit, saving, error, setError }) {
  const fields = config.fields;
  return <div className="modal-backdrop" onMouseDown={(e) => e.target === e.currentTarget && onClose()}><form className="record-modal" onSubmit={onSubmit}><div className="modal-heading"><div><div className="eyebrow">{row ? 'UPDATE RECORD' : 'NEW RECORD'}</div><h2>{row ? 'Edit' : 'Add'} {resource === 'users' ? 'team member' : resource === 'offers' ? 'offer' : resource === 'orders' ? 'order' : resource.slice(0,-1)}</h2></div><button type="button" className="icon-button" onClick={onClose}><X size={19}/></button></div>{error && <div className="error-banner">{error}</div>}<div className="form-grid">{fields.map((field) => { const val = row?.[field.name] ?? (field.type === 'select' ? field.options?.[0] : ''); const required = field.required && !(row && field.editOptional); return <label key={field.name} className={field.type === 'textarea' || field.type === 'file' ? 'form-wide' : ''}>{field.label}{field.type === 'textarea' ? <textarea name={field.name} defaultValue={val} rows="3" required={required}/> : field.type === 'select' ? <select name={field.name} defaultValue={val}>{field.options.map((o) => <option key={o} value={o}>{o}</option>)}</select> : <input name={field.name === 'img' ? 'img[]' : field.name} type={field.type || 'text'} defaultValue={field.type === 'file' ? undefined : val} required={required} min={field.type === 'number' ? '0' : undefined} multiple={field.multiple} accept={field.type === 'file' ? 'image/jpeg,image/png,image/webp,image/gif' : undefined}/>}</label>; })}</div><div className="modal-footer"><button type="button" className="secondary-button" onClick={onClose}>Cancel</button><button className="primary-button" disabled={saving}>{saving ? <LoaderCircle className="spin" size={16}/> : <Check size={16}/>} {saving ? 'Saving…' : 'Save changes'}</button></div></form></div>;
}

function AnalyticsPage() { const [data,setData] = useState(null); const [error,setError] = useState(''); useEffect(() => { api.get('/api/admin/analytics').then((r) => setData(r.data)).catch((e) => setError(e.response?.data?.message || 'Could not load analytics.')); }, []); return <><PageHeading title="Analytics" subtitle="A high-level view of store performance and operations."/>{error && <div className="error-banner">{error}</div>}{!data ? <Loading/> : <><div className="stats-grid">{[['Revenue',money(data.revenue)],['Orders',data.orders],['Products',data.products],['Customers',data.customers]].map(([label,value],i) => <StatCard key={label} label={label} value={value} icon={[CreditCard,ShoppingCart,Package,Users][i]} note="Current store totals" tone={['violet','blue','orange','green'][i]}/>)}</div><div className="overview-grid"><section className="panel"><div className="panel-heading"><div><h2>Best-selling products</h2><p>Ranked by units sold</p></div></div>{(data.top_products || []).map((p,i) => <div className="rank-row" key={p.id}><span className="rank-number">0{i+1}</span><strong>{p.name}</strong><span>{p.count || 0} sold</span></div>)}</section><section className="panel"><div className="panel-heading"><div><h2>Low inventory</h2><p>Items with 10 or fewer units</p></div></div>{(data.low_stock || []).map((p) => <div className="stock-row" key={p.id}><div className="product-mini-icon"><Package size={16}/></div><div className="stock-product"><strong>{p.name}</strong><small>{p.category}</small></div><span className="stock-count critical">{p.stock} left</span></div>)}</section></div></>}</>; }
function SettingsPage({ user }) { return <><PageHeading title="Settings" subtitle="Your workspace profile and application information."/><section className="panel settings-panel"><div className="settings-avatar">{user?.name?.slice(0,1)?.toUpperCase()}</div><div><h2>{user?.name}</h2><p>{user?.email}</p><span className="role-pill">{user?.role}</span></div><div className="settings-divider"/><div className="setting-line"><div><strong>Store workspace</strong><small>Modern Commerce administration</small></div><span className="status status-completed">Connected</span></div><div className="setting-line"><div><strong>Application architecture</strong><small>React dashboard · Laravel API · MySQL</small></div><span className="status status-processing">Full stack</span></div><div className="setting-line"><div><strong>Session security</strong><small>Protected administrator session</small></div><ShieldCheck size={19} className="success-icon"/></div></section></>; }
function Loading() { return <div className="loading-state"><LoaderCircle className="spin" size={22}/> Loading data…</div>; }
function EmptyState({ text }) { return <div className="empty-state"><div className="empty-icon"><ClipboardList size={20}/></div><span>{text}</span></div>; }

export default AdminApp;
