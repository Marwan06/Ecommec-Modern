import { Link } from "react-router-dom";

const CUSTOMER_KEY = "shop_customer";

export default function Footer() {
  function handleLoginClick(event) {
    const savedCustomer = localStorage.getItem(CUSTOMER_KEY);

    if (savedCustomer) {
      event.preventDefault();
      window.alert("You are already logged in.");
    }
  }

  return (
    <footer className="mt-10 bg-[#0F4F46] text-white">
      <div className="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 py-10 md:grid-cols-3">
        <div>
          <h2 className="text-2xl font-black">
            Electro<span className="text-emerald-400">Flow</span>
          </h2>
          <p className="mt-3 text-sm text-white/70">
            Everything you need in technology, all in one place.
          </p>
        </div>

        <div>
          <h3 className="mb-3 font-bold">Shop</h3>
          <Link
            className="mb-2 block text-sm text-white/70 transition hover:text-white"
            to="/products"
          >
            Products
          </Link>
          <Link
            className="mb-2 block text-sm text-white/70 transition hover:text-white"
            to="/categories"
          >
            Categories
          </Link>
          <Link
            className="block text-sm text-white/70 transition hover:text-white"
            to="/offers"
          >
            Offers
          </Link>
        </div>

        <div>
          <h3 className="mb-3 font-bold">Help</h3>
          <Link
            className="mb-2 block text-sm text-white/70 transition hover:text-white"
            to="/track-order"
          >
            Track order
          </Link>
          <Link
            className="block text-sm text-white/70 transition hover:text-white"
            to="/login"
            onClick={handleLoginClick}
          >
            Login
          </Link>
        </div>
      </div>

      <div className="border-t border-white/10 py-4 text-center text-xs text-white/50">
        © 2026 ElectroFlow. All rights reserved.
      </div>
    </footer>
  );
}
