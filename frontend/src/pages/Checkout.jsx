import { useEffect, useMemo, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import axios from "axios";
import {
  ArrowLeft,
  CheckCircle2,
  Loader2,
  ShoppingBag,
  XCircle,
} from "lucide-react";
import ShopLayout from "../components/layout/ShopLayout";
import CheckoutForm from "../components/checkout/CheckoutForm";
import {
  getCartForCustomer,
  getSavedCustomer,
  saveCartForCustomer,
} from "../utils/cartStorage";

const LEGACY_CART_KEY = "shop_cart";
const API_URL = "/api";

function getSavedCart() {
  const customer = getSavedCustomer();
  const customerCart = getCartForCustomer(customer);

  if (customerCart.length > 0) {
    return customerCart;
  }

  try {
    const savedCart = localStorage.getItem(LEGACY_CART_KEY);
    const parsedCart = savedCart ? JSON.parse(savedCart) : [];
    const legacyCart = Array.isArray(parsedCart) ? parsedCart : [];

    if (legacyCart.length > 0) {
      saveCartForCustomer(legacyCart, customer);
      localStorage.removeItem(LEGACY_CART_KEY);
      return legacyCart;
    }

    return [];
  } catch (error) {
    console.error("Checkout cart error:", error);
    return [];
  }
}

export default function Checkout() {
  const navigate = useNavigate();
  const [checkoutItems, setCheckoutItems] = useState(getSavedCart);
  const [orderPlaced, setOrderPlaced] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    function syncCartFromStorage() {
      setCheckoutItems(getSavedCart());
    }

    window.addEventListener("cart-updated", syncCartFromStorage);
    window.addEventListener("customer-updated", syncCartFromStorage);

    return () => {
      window.removeEventListener("cart-updated", syncCartFromStorage);
      window.removeEventListener("customer-updated", syncCartFromStorage);
    };
  }, []);

  const subtotal = useMemo(
    () =>
      checkoutItems.reduce(
        (total, item) =>
          total + Number(item.price || 0) * Number(item.quantity || 0),
        0,
      ),
    [checkoutItems],
  );

  const shipping = subtotal >= 100 ? 0 : 10;
  const total = subtotal + shipping;

  async function handleSubmit(form) {
    if (checkoutItems.length === 0) {
      setError("Your cart is empty.");
      return;
    }

    setError("");
    setLoading(true);

    try {
      await axios.post(
        `${API_URL}/orders`,
        {
          items: checkoutItems.map((item) => ({
            product_id: item.id,
            quantity: Number(item.quantity),
          })),
          customer_details: form,
        },
        {
          withCredentials: true,
        },
      );

      const customer = getSavedCustomer();
      saveCartForCustomer([], customer);
      localStorage.removeItem(LEGACY_CART_KEY);
      setCheckoutItems([]);
      setOrderPlaced(true);
    } catch (requestError) {
      if (requestError.response?.status === 401) {
        navigate("/login");
        return;
      }

      const validationErrors = requestError.response?.data?.errors;
      const firstValidationError = validationErrors
        ? Object.values(validationErrors).flat()[0]
        : null;

      setError(
        firstValidationError ||
          requestError.response?.data?.message ||
          "We could not place your order. Please try again.",
      );
    } finally {
      setLoading(false);
    }
  }

  if (orderPlaced) {
    return (
      <ShopLayout>
        <section className="mx-auto max-w-2xl px-4 py-16 sm:px-6 md:py-20">
          <div className="rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-10">
            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-[#0F4F46]">
              <CheckCircle2 size={34} />
            </div>

            <h1 className="mt-6 text-3xl font-black text-slate-800">
              Order placed successfully
            </h1>

            <p className="mt-3 leading-7 text-slate-500">
              Thank you for your order. We will contact you shortly to confirm
              the delivery details.
            </p>

            <Link
              to="/products"
              className="mt-7 inline-flex items-center gap-2 rounded-xl bg-[#0F4F46] px-5 py-3 font-bold text-white transition hover:bg-[#0B3C35]"
            >
              Continue shopping
            </Link>
          </div>
        </section>
      </ShopLayout>
    );
  }

  if (checkoutItems.length === 0) {
    return (
      <ShopLayout>
        <section className="mx-auto max-w-2xl px-4 py-16 sm:px-6 md:py-20">
          <div className="rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-10">
            <div className="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-[#0F4F46]">
              <ShoppingBag size={30} />
            </div>

            <h1 className="text-3xl font-black text-slate-800">
              Your cart is empty
            </h1>

            <p className="mt-3 text-slate-500">
              Add products to your cart before going to checkout.
            </p>

            <Link
              to="/products"
              className="mt-7 inline-flex items-center gap-2 rounded-xl bg-[#0F4F46] px-5 py-3 font-bold text-white transition hover:bg-[#0B3C35]"
            >
              <ArrowLeft size={17} />
              Browse products
            </Link>
          </div>
        </section>
      </ShopLayout>
    );
  }

  return (
    <ShopLayout>
      <section className="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 md:py-14">
        <Link
          to="/cart"
          className="mb-7 inline-flex items-center gap-2 text-sm font-bold text-[#0F4F46] transition hover:text-emerald-700"
        >
          <ArrowLeft size={17} />
          Back to cart
        </Link>

        <div className="mb-10">
          <span className="text-xs font-bold tracking-widest text-[#0F4F46]">
            CHECKOUT
          </span>

          <h1 className="mt-2 text-4xl font-black text-slate-800 md:text-5xl">
            Complete your order
          </h1>

          <p className="mt-3 text-slate-600">
            Enter your details and choose your preferred payment method.
          </p>
        </div>

        {error && (
          <div className="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            <XCircle size={19} />
            <span>{error}</span>
          </div>
        )}

        <div className="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
          <CheckoutForm
            total={total}
            onSubmit={handleSubmit}
            loading={loading}
          />

          <aside className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:sticky lg:top-6 sm:p-6">
            <div className="flex items-center justify-between gap-3">
              <h2 className="text-xl font-black text-slate-800">
                Order details
              </h2>
              <span className="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-[#0F4F46]">
                {checkoutItems.length}{" "}
                {checkoutItems.length === 1 ? "item" : "items"}
              </span>
            </div>

            <div className="mt-6 space-y-4">
              {checkoutItems.map((item) => (
                <div key={item.id} className="flex items-center gap-3">
                  <div className="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50">
                    <img
                      src={item.image || "/placeholder-product.png"}
                      alt={item.name}
                      onError={(event) => {
                        event.currentTarget.onerror = null;
                        event.currentTarget.src = "/placeholder-product.png";
                      }}
                      className="h-full w-full object-contain p-1"
                    />
                  </div>

                  <div className="min-w-0 flex-1">
                    <h3 className="truncate text-sm font-bold text-slate-800">
                      {item.name}
                    </h3>
                    <p className="mt-1 text-xs text-slate-500">
                      Quantity: {item.quantity}
                    </p>
                  </div>

                  <strong className="shrink-0 text-sm text-[#0F4F46]">
                    $
                    {(
                      Number(item.price || 0) * Number(item.quantity || 0)
                    ).toFixed(2)}
                  </strong>
                </div>
              ))}
            </div>

            <div className="mt-6 space-y-3 border-t border-slate-200 pt-5 text-sm">
              <div className="flex justify-between text-slate-600">
                <span>Subtotal</span>
                <span>${subtotal.toFixed(2)}</span>
              </div>

              <div className="flex justify-between text-slate-600">
                <span>Shipping</span>
                <span>
                  {shipping === 0 ? "Free" : `$${shipping.toFixed(2)}`}
                </span>
              </div>

              <div className="flex justify-between border-t border-slate-200 pt-3">
                <span className="font-black text-slate-800">Total</span>
                <strong className="text-xl text-[#0F4F46]">
                  ${total.toFixed(2)}
                </strong>
              </div>
            </div>

            {loading && (
              <div className="mt-5 flex items-center justify-center gap-2 text-xs font-bold text-slate-500">
                <Loader2 size={15} className="animate-spin" />
                Processing your order...
              </div>
            )}
          </aside>
        </div>
      </section>
    </ShopLayout>
  );
}
