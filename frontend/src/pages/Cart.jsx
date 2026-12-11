import { useEffect, useMemo, useState } from "react";
import { ShoppingBag, Trash2 } from "lucide-react";
import { useNavigate } from "react-router-dom";
import ShopLayout from "../components/layout/ShopLayout";
import CartItem from "../components/cart/CartItem";
import CartSummary from "../components/cart/CartSummary";
import {
  getCartForCustomer,
  getSavedCustomer,
  saveCartForCustomer,
} from "../utils/cartStorage";

export default function Cart() {
  const [customer, setCustomer] = useState(getSavedCustomer);
  const [cartItems, setCartItems] = useState(() =>
    getCartForCustomer(getSavedCustomer()),
  );
  const navigate = useNavigate();

  useEffect(() => {
    function handleCustomerChanged() {
      const nextCustomer = getSavedCustomer();
      setCustomer(nextCustomer);
      setCartItems(getCartForCustomer(nextCustomer));
    }

    window.addEventListener("customer-updated", handleCustomerChanged);

    return () => {
      window.removeEventListener("customer-updated", handleCustomerChanged);
    };
  }, []);

  useEffect(() => {
    if (customer?.id) {
      saveCartForCustomer(cartItems, customer);
    }
  }, [cartItems, customer]);

  function increaseQuantity(id) {
    setCartItems((items) =>
      items.map((item) =>
        item.id === id
          ? { ...item, quantity: Number(item.quantity || 0) + 1 }
          : item,
      ),
    );
  }

  function decreaseQuantity(id) {
    setCartItems((items) =>
      items.map((item) =>
        item.id === id
          ? { ...item, quantity: Math.max(1, Number(item.quantity || 1) - 1) }
          : item,
      ),
    );
  }

  function removeItem(id) {
    setCartItems((items) => items.filter((item) => item.id !== id));
  }

  function clearCart() {
    const confirmed = window.confirm(
      "Are you sure you want to remove all products from your cart?",
    );

    if (confirmed) {
      setCartItems([]);
    }
  }

  const itemCount = useMemo(
    () =>
      cartItems.reduce((total, item) => total + Number(item.quantity || 0), 0),
    [cartItems],
  );

  const subtotal = useMemo(
    () =>
      cartItems.reduce(
        (total, item) =>
          total + Number(item.price || 0) * Number(item.quantity || 0),
        0,
      ),
    [cartItems],
  );

  if (!customer?.id) {
    return (
      <ShopLayout>
        <section className="mx-auto flex min-h-[60vh] w-full max-w-7xl items-center justify-center px-4 py-12 sm:px-6 md:py-14">
          <div className="w-full max-w-xl rounded-3xl border border-slate-200 bg-white p-10 text-center shadow-sm sm:p-14">
            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-[#0F4F46]">
              <ShoppingBag size={30} />
            </div>

            <h1 className="mt-5 text-3xl font-black tracking-tight text-slate-800">
              Please sign in first
            </h1>

            <p className="mt-3 text-slate-500">
              Sign in to view and manage your cart.
            </p>

            <button
              type="button"
              onClick={() => navigate("/login")}
              className="mt-6 inline-flex rounded-xl bg-[#0F4F46] px-5 py-3 font-bold text-white transition hover:bg-[#0B3C35]"
            >
              Sign in
            </button>
          </div>
        </section>
      </ShopLayout>
    );
  }

  return (
    <ShopLayout>
      <section className="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 md:py-14">
        <div className="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
          <div>
            <div className="mb-3 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#0F4F46]">
              <ShoppingBag size={13} />
              {customer ? `${customer.name}'s bag` : "Shopping bag"}
            </div>

            <h1 className="text-4xl font-black tracking-tight text-slate-800 md:text-5xl">
              Your cart
            </h1>

            <p className="mt-3 text-slate-600">
              Review your selected products before checkout.
            </p>
          </div>

          {cartItems.length > 0 && (
            <button
              type="button"
              onClick={clearCart}
              className="inline-flex w-fit items-center gap-2 rounded-xl border border-red-200 px-4 py-2.5 text-sm font-bold text-red-600 transition hover:bg-red-50"
            >
              <Trash2 size={16} />
              Clear cart
            </button>
          )}
        </div>

        {cartItems.length === 0 ? (
          <div className="rounded-3xl border border-slate-200 bg-white p-10 text-center shadow-sm sm:p-12">
            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-[#0F4F46]">
              <ShoppingBag size={30} />
            </div>

            <h2 className="mt-5 text-2xl font-black text-slate-800">
              Your cart is empty
            </h2>

            <p className="mb-6 mt-2 text-slate-500">
              Add some products and they will appear here.
            </p>

            <button
              type="button"
              onClick={() => navigate("/products")}
              className="inline-flex rounded-xl bg-[#0F4F46] px-5 py-3 font-bold text-white transition hover:bg-[#0B3C35]"
            >
              Continue shopping
            </button>
          </div>
        ) : (
          <>
            <div className="mb-6 flex items-center gap-2 text-sm text-slate-500">
              <span className="font-black text-[#0F4F46]">{itemCount}</span>
              <span>{itemCount === 1 ? "item" : "items"} in your cart</span>
            </div>

            <div className="grid min-w-0 grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_340px]">
              <div className="min-w-0 space-y-4">
                {cartItems.map((item) => (
                  <CartItem
                    key={item.id}
                    item={item}
                    onIncrease={increaseQuantity}
                    onDecrease={decreaseQuantity}
                    onRemove={removeItem}
                  />
                ))}
              </div>

              <CartSummary
                subtotal={subtotal}
                onCheckout={() => navigate("/checkout")}
              />
            </div>
          </>
        )}
      </section>
    </ShopLayout>
  );
}
