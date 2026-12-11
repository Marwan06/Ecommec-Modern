import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import {
  ArrowRight,
  ClipboardList,
  Eye,
  Package,
  RefreshCw,
  XCircle,
} from "lucide-react";
import axios from "axios";
import ShopLayout from "../components/layout/ShopLayout";

const BACKEND_URL = "";

function getStatusClass(status) {
  if (status === "cancelled") return "bg-red-50 text-red-700";
  if (status === "completed") return "bg-emerald-50 text-emerald-700";
  if (status === "processing") return "bg-blue-50 text-blue-700";
  if (status === "shipped") return "bg-violet-50 text-violet-700";
  return "bg-amber-50 text-amber-700";
}

function getProductImage(product) {
  let images = product?.images;

  if (typeof images === "string") {
    try {
      images = JSON.parse(images);
    } catch {
      images = [images];
    }
  }

  if (!Array.isArray(images)) {
    images = product?.img ? [product.img] : [];
  }

  const image = images.find(
    (item) => typeof item === "string" && item.trim() !== "",
  );

  if (!image) return "/placeholder-product.png";
  if (image.startsWith("http://") || image.startsWith("https://")) return image;

  return `${BACKEND_URL}/uploads/products/${image}`;
}

export default function MyOrders() {
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);
  const [cancellingId, setCancellingId] = useState(null);
  const [error, setError] = useState("");

  async function fetchOrders() {
    setLoading(true);
    setError("");

    try {
      const response = await axios.get("/api/orders", {
        withCredentials: true,
      });

      setOrders(
        Array.isArray(response.data.orders) ? response.data.orders : [],
      );
    } catch (requestError) {
      console.error("Orders API error:", requestError);
      setError(
        requestError.response?.status === 401
          ? "Please login to view your orders."
          : requestError.response?.data?.message ||
              "We could not load your orders. Please try again.",
      );
    } finally {
      setLoading(false);
    }
  }

  useEffect(() => {
    fetchOrders();
  }, []);

  async function handleCancel(orderId) {
    const confirmed = window.confirm(
      "Are you sure you want to cancel this order?",
    );

    if (!confirmed) return;

    setCancellingId(orderId);
    setError("");

    try {
      await axios.patch(
        `/api/orders/${orderId}/cancel`,
        {},
        { withCredentials: true },
      );

      setOrders((currentOrders) =>
        currentOrders.map((order) =>
          order.id === orderId ? { ...order, status: "cancelled" } : order,
        ),
      );
    } catch (requestError) {
      console.error("Cancel order error:", requestError);
      setError(
        requestError.response?.data?.message ||
          "We could not cancel this order. Please try again.",
      );
    } finally {
      setCancellingId(null);
    }
  }

  function getDisplayProduct(order) {
    const firstItem = Array.isArray(order.items) ? order.items[0] : null;
    return firstItem?.product || order.product || null;
  }

  function getDisplayQuantity(order) {
    if (Array.isArray(order.items)) {
      return order.items.reduce(
        (total, item) => total + Number(item.quantity || 0),
        0,
      );
    }

    return Number(order.quantity || 0);
  }

  return (
    <ShopLayout>
      <section className="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 md:py-14">
        <div className="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
          <div>
            <span className="text-xs font-bold tracking-widest text-[#0F4F46]">
              ACCOUNT
            </span>
            <h1 className="mt-2 text-4xl font-black text-slate-800 md:text-5xl">
              My Orders
            </h1>
            <p className="mt-3 text-slate-600">
              Track your purchases and manage your recent orders.
            </p>
          </div>

          <button
            type="button"
            onClick={fetchOrders}
            disabled={loading}
            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-600 transition hover:border-[#0F4F46] hover:text-[#0F4F46] disabled:cursor-not-allowed disabled:opacity-60"
          >
            <RefreshCw size={17} className={loading ? "animate-spin" : ""} />
            Refresh
          </button>
        </div>

        {error && (
          <div className="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            {error}
          </div>
        )}

        {loading && (
          <div className="flex items-center justify-center rounded-3xl border border-slate-200 bg-white py-20 text-slate-500 shadow-sm">
            <RefreshCw className="mr-3 animate-spin" size={20} />
            Loading your orders...
          </div>
        )}

        {!loading && !error && orders.length === 0 && (
          <div className="rounded-3xl border border-slate-200 bg-white p-12 text-center shadow-sm">
            <ClipboardList
              className="mx-auto text-[#0F4F46]"
              size={48}
              strokeWidth={1.5}
            />
            <h2 className="mt-5 text-2xl font-black text-slate-800">
              No orders yet
            </h2>
            <p className="mt-3 text-slate-500">
              Your completed purchases will appear here.
            </p>
            <Link
              to="/products"
              className="mt-6 inline-flex rounded-xl bg-[#0F4F46] px-5 py-3 font-bold text-white transition hover:bg-[#0B3C35]"
            >
              Browse products
            </Link>
          </div>
        )}

        {!loading && !error && orders.length > 0 && (
          <div className="space-y-4">
            {orders.map((order) => {
              const displayProduct = getDisplayProduct(order);
              const displayQuantity = getDisplayQuantity(order);

              return (
                <article
                  key={order.id}
                  className="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-emerald-200 hover:shadow-md sm:flex-row sm:items-center"
                >
                  <div className="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-slate-50">
                    <img
                      src={getProductImage(displayProduct)}
                      alt={displayProduct?.name || "Product"}
                      onError={(event) => {
                        event.currentTarget.onerror = null;
                        event.currentTarget.src = "/placeholder-product.png";
                      }}
                      className="h-full w-full object-contain p-2"
                    />
                  </div>

                  <div className="min-w-0 flex-1">
                    <p className="text-xs font-bold uppercase tracking-widest text-[#0F4F46]">
                      Order #{order.id}
                    </p>
                    <h2 className="mt-1 truncate text-lg font-black text-slate-800">
                      {displayProduct?.name || "Product"}
                    </h2>
                    <p className="mt-1 text-sm text-slate-500">
                      Quantity: {displayQuantity} · {order.created_at?.slice(0, 10)}
                    </p>
                  </div>

                  <div className="flex flex-col gap-3 sm:items-end">
                    <div className="flex items-center justify-between gap-5 sm:justify-end">
                      <span
                        className={`inline-flex rounded-full px-3 py-1 text-xs font-bold capitalize ${getStatusClass(order.status)}`}
                      >
                        {order.status}
                      </span>
                      <strong className="text-lg font-black text-[#0F4F46]">
                        ${Number(order.total_price || 0).toFixed(2)}
                      </strong>
                    </div>

                    <div className="flex flex-wrap justify-end gap-2">
                      <Link
                        to={`/orders/${order.id}`}
                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-bold text-[#0F4F46] transition hover:bg-emerald-100"
                      >
                        <Eye size={15} />
                        View details
                        <ArrowRight size={14} />
                      </Link>

                      {order.status === "pending" && (
                        <button
                          type="button"
                          onClick={() => handleCancel(order.id)}
                          disabled={cancellingId === order.id}
                          className="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                          <XCircle size={16} />
                          {cancellingId === order.id
                            ? "Cancelling..."
                            : "Cancel order"}
                        </button>
                      )}
                    </div>
                  </div>
                </article>
              );
            })}
          </div>
        )}
      </section>
    </ShopLayout>
  );
}
