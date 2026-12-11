import { useEffect, useRef, useState } from "react";
import { Link, NavLink, useLocation, useNavigate } from "react-router-dom";
import {
  ChevronDown,
  ClipboardList,
  LogOut,
  Menu,
  Search,
  ShoppingBag,
  UserRound,
  X,
} from "lucide-react";
import axios from "axios";
import { getCartForCustomer, getSavedCustomer } from "../../utils/cartStorage";

const navItems = [
  { name: "Home", path: "/" },
  { name: "Products", path: "/products" },
  { name: "Categories", path: "/categories" },
  { name: "Offers", path: "/offers" },
];

function getCartCount(customer) {
  try {
    return getCartForCustomer(customer).reduce(
      (total, item) => total + Number(item.quantity || 0),
      0,
    );
  } catch {
    return 0;
  }
}

export default function Navbar({ customer = null, cartCount = 0 }) {
  const [search, setSearch] = useState("");
  const [isAccountOpen, setIsAccountOpen] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isCartAnimating, setIsCartAnimating] = useState(false);
  const [currentCustomer, setCurrentCustomer] = useState(
    customer || getSavedCustomer(),
  );
  const [currentCartCount, setCurrentCartCount] = useState(
    cartCount || getCartCount(customer || getSavedCustomer()),
  );
  const accountRef = useRef(null);
  const navigate = useNavigate();
  const location = useLocation();

  useEffect(() => {
    const params = new URLSearchParams(location.search);
    setSearch(params.get("search") || "");
  }, [location.search]);

  useEffect(() => {
    function updateCartCount() {
      setCurrentCartCount(getCartCount(getSavedCustomer()));
      setIsCartAnimating(true);
      window.clearTimeout(updateCartCount.timeoutId);
      updateCartCount.timeoutId = window.setTimeout(() => {
        setIsCartAnimating(false);
      }, 420);
    }

    function updateCustomer() {
      const nextCustomer = getSavedCustomer();
      setCurrentCustomer(nextCustomer);
      setCurrentCartCount(getCartCount(nextCustomer));
    }

    updateCartCount();
    updateCustomer();

    window.addEventListener("cart-updated", updateCartCount);
    window.addEventListener("storage", updateCartCount);
    window.addEventListener("customer-updated", updateCustomer);

    return () => {
      window.removeEventListener("cart-updated", updateCartCount);
      window.removeEventListener("storage", updateCartCount);
      window.removeEventListener("customer-updated", updateCustomer);
    };
  }, []);

  useEffect(() => {
    function closeAccountMenu(event) {
      if (accountRef.current && !accountRef.current.contains(event.target)) {
        setIsAccountOpen(false);
      }
    }

    document.addEventListener("mousedown", closeAccountMenu);
    return () => document.removeEventListener("mousedown", closeAccountMenu);
  }, []);

  function handleSearch(event) {
    event.preventDefault();
    const value = search.trim();
    const destination = value ? `/products?search=${encodeURIComponent(value)}` : "/products";
    navigate(destination);
    setIsMobileMenuOpen(false);
  }

  function handleCartClick() {
    // Keep the cart page accessible for guests; the page itself shows the
    // sign-in first design instead of redirecting immediately.
  }

  async function handleLogout() {
    try {
      await axios.post("/api/customer/logout", {}, { withCredentials: true });
    } catch (error) {
      console.error("Logout error:", error);
    } finally {
      localStorage.removeItem("shop_customer");
      setCurrentCustomer(null);
      setCurrentCartCount(0);
      setIsAccountOpen(false);
      window.dispatchEvent(new Event("customer-updated"));
      navigate("/");
    }
  }

  return (
    <header className="fixed left-0 right-0 top-0 z-[60] font-sans" dir="ltr">
      <div className="bg-[#0F4F46] text-white shadow-[0_10px_30px_rgba(15,79,70,0.16)]">
        <div className="mx-auto max-w-7xl px-3 sm:px-6">
          <div className="flex min-h-[4.5rem] items-center justify-between gap-2 sm:gap-6">
            <Link
              to="/"
              className="whitespace-nowrap text-[1.15rem] font-black tracking-tight sm:text-2xl"
            >
              Electro<span className="text-emerald-400">Flow</span>
            </Link>

            <form
              onSubmit={handleSearch}
              className="relative hidden max-w-xl flex-1 md:block"
            >
              <input
                type="text"
                value={search}
                onChange={(event) => setSearch(event.target.value)}
                placeholder="Search laptops, phones, accessories..."
                className="w-full rounded-xl border-0 bg-white/95 py-3 pl-11 pr-5 text-sm text-slate-800 placeholder-slate-400 shadow-inner outline-none focus:ring-2 focus:ring-emerald-300"
              />
              <Search
                size={18}
                className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"
              />
            </form>

            <div className="flex items-center gap-3">
              {currentCustomer ? (
                <div ref={accountRef} className="relative">
                  <button
                    type="button"
                    onClick={() => setIsAccountOpen((open) => !open)}
                    className="flex items-center gap-1.5 rounded-xl px-1.5 py-1 transition hover:bg-white/10 sm:gap-2 sm:px-2"
                    aria-expanded={isAccountOpen}
                    aria-haspopup="menu"
                  >
                    <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-300/20 text-emerald-200 sm:h-11 sm:w-11">
                      <UserRound size={20} className="sm:size-[21px]" />
                    </span>
                    <span className="hidden max-w-28 truncate text-xs font-bold text-white/90 sm:inline">
                      {currentCustomer.name}
                    </span>
                    <ChevronDown
                      size={15}
                      className={`hidden text-white/70 transition sm:block ${isAccountOpen ? "rotate-180" : ""}`}
                    />
                  </button>

                  {isAccountOpen && (
                    <div
                      role="menu"
                      className="absolute right-0 top-[calc(100%+12px)] z-50 w-56 overflow-hidden rounded-2xl border border-slate-100 bg-white p-2 text-slate-800 shadow-[0_18px_45px_rgba(15,79,70,0.18)]"
                    >
                      <div className="border-b border-slate-100 px-3 py-3">
                        <p className="text-[10px] font-bold uppercase tracking-widest text-[#0F4F46]">
                          Account
                        </p>
                        <p className="mt-1 truncate text-sm font-black">
                          {currentCustomer.name}
                        </p>
                      </div>
                      <Link
                        to="/track-order"
                        onClick={() => setIsAccountOpen(false)}
                        className="mt-2 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-600 transition hover:bg-emerald-50 hover:text-[#0F4F46]"
                        role="menuitem"
                      >
                        <ClipboardList size={18} /> My Orders
                      </Link>
                      <button
                        type="button"
                        onClick={handleLogout}
                        className="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-bold text-red-600 transition hover:bg-red-50"
                        role="menuitem"
                      >
                        <LogOut size={18} /> Logout
                      </button>
                    </div>
                  )}
                </div>
              ) : (
                <Link
                  to="/login"
                  className="flex items-center gap-1.5 rounded-xl px-1.5 py-1 transition hover:bg-white/10 sm:gap-2 sm:px-2"
                >
                  <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white sm:h-11 sm:w-11">
                    <UserRound size={20} className="sm:size-[21px]" />
                  </span>
                  <span className="hidden text-xs font-bold text-white/90 sm:inline">
                    Login
                  </span>
                </Link>
              )}

              <Link
                to="/cart"
                onClick={handleCartClick}
                className="flex items-center gap-1.5 rounded-xl px-1.5 py-1 text-[#0F4F46] transition hover:bg-emerald-50 sm:gap-2 sm:px-2"
                aria-label="Shopping cart"
              >
                <span className="relative flex h-10 w-10 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-slate-200/80 sm:h-11 sm:w-11">
                  <ShoppingBag size={20} className="text-[#0F4F46] sm:size-[21px]" />
                  {currentCartCount > 0 && (
                    <span
                      className={`cart-badge-animate absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full border-2 border-[#0F4F46] bg-red-500 text-[10px] font-bold text-white ${isCartAnimating ? "cart-badge-active" : ""}`}
                    >
                      {currentCartCount}
                    </span>
                  )}
                </span>
                <span className="hidden text-xs font-bold text-white sm:inline">
                  Cart
                </span>
              </Link>

              <button
                type="button"
                className="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white transition hover:bg-white/20 md:hidden"
                onClick={() => setIsMobileMenuOpen((open) => !open)}
                aria-label={isMobileMenuOpen ? "Close menu" : "Open menu"}
                aria-expanded={isMobileMenuOpen}
              >
                {isMobileMenuOpen ? <X size={20} /> : <Menu size={20} />}
              </button>
            </div>
          </div>

          <form onSubmit={handleSearch} className="relative pb-4 md:hidden">
            <input
              type="text"
              value={search}
              onChange={(event) => setSearch(event.target.value)}
              placeholder="Search products..."
              className="w-full rounded-xl border-0 bg-white/95 py-3 pl-11 pr-4 text-sm text-slate-800 placeholder-slate-400 outline-none focus:ring-2 focus:ring-emerald-300"
            />
            <Search
              className="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"
              size={18}
            />
          </form>
        </div>
      </div>

      <nav
        className={`${isMobileMenuOpen ? "block" : "hidden"} sticky top-[4.5rem] z-40 mx-auto border-b border-slate-200 bg-white px-4 py-2 shadow-sm md:block md:w-fit md:rounded-full md:border md:px-2 md:shadow-md`}
      >
        <div className="flex flex-col gap-1 md:h-12 md:flex-row md:items-center md:justify-center md:gap-1 md:px-2">
          {navItems.map((item) => (
            <NavLink
              key={item.path}
              to={item.path}
              className={({ isActive }) =>
                `relative flex h-10 items-center rounded-full px-4 text-sm font-bold transition ${isActive ? "bg-[#0F4F46] text-white shadow-sm" : "text-slate-500 hover:bg-emerald-50 hover:text-[#0F4F46]"}`
              }
            >
              {item.name}
            </NavLink>
          ))}
        </div>
      </nav>
    </header>
  );
}
