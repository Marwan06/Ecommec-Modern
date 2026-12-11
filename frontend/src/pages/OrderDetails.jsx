import { useEffect, useMemo, useState } from "react";
import { Link, useParams } from "react-router-dom";
import {
  ArrowLeft,
  CheckCircle2,
  Clock3,
  Package,
  RefreshCw,
  Truck,
  XCircle,
} from "lucide-react";
import axios from "axios";
import ShopLayout from "../components/layout/ShopLayout";

const BACKEND_URL = "";

const statusSteps = [
  { key: "pending", label: "Order placed", icon: Clock3 },
  { key: "processing", label: "Processing", icon: Package },
  { key: "shipped", label: "Shipped", icon: Truck },
  { key: "completed", label: "Completed", icon: CheckCircle2 },
];

function getFirstImage(images) {
  if (Array.isArray(images)) {
    return images[0] || null;
  }

  if (typeof images === "string") {
    try {
      const parsedImages = JSON.parse(images);
      return Array.isArray(parsedImages) ? parsedImages[0] || null : images;
    } catch {
      return images;
    }
  }

  return null;
}

function getImageUrl(imageName) {
  if (!imageName) {
    return "/placeholder-product.png";
  }

  if (imageName.startsWith("http://") || imageName.startsWith("https://")) {
    return imageName;
  }

  return `${BACKEND_URL}/uploads/products/${imageName}`;
}

export default function OrderDetails() {
  const { id } = useParams();
  const [order, setOrder] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function fetchOrder() {
      try {
        setLoading(true);
        setError("");

        const response = await axios.get(`/api/orders/${id}`, {
          withCredentials: true,
        });

        setOrder(response.data.order);
      } catch (requestError) {
        console.error("Order details API error:", requestError);
        setError(
          requestError.response?.status === 401
            ? "Please login to view this order."
            : requestError.response?.data?.message ||
                "We could not load this order.",
        );
      } finally {
        setLoading(false);
      }
    }

    fetchOrder();
  }, [id]);

  const currentStep = useMemo(() => {
    const index = statusSteps.findIndex((step) => step.key === order?.status);
    return index === -1 ? 0 : index;
  }, [order]);

  const orderItems = Array.isArray(order?.items) && order.items.length > 0 ? order.items : [{
    product: order?.product,
    quantity: order?.quantity || 0,
    subtotal: order?.subtotal || order?.total_price || 0,
    total_price: order?.total_price || 0,
  }];

  if (loading) {
    return (
      <ShopLayout>
        <section className="mx-auto max-w-5xl px-6 py-20">
          <div className="flex items-center justify-center rounded-3xl border border-slate-200 bg-white p-12 text-slate-500 shadow-sm">
            <RefreshCw className="mr-3 animate-spin" size={20} />
            Loading order details...
          </div>
        </section>
      </ShopLayout>
    );
  }

  if (error || !order) {
    return (
      <ShopLayout>
        <section className="mx-auto max-w-5xl px-6 py-20 text-center">
          <div className="rounded-3xl border border-red-200 bg-red-50 p-10">
            <XCircle className="mx-auto text-red-500" size={42} />
            <h1 className="mt-5 text-2xl font-black text-slate-800">
              Unable to load order
            </h1>
            <p className="mt-3 text-red-700">{error}</p>
            <Link
              to="/track-order"
              className="mt-6 inline-flex rounded-xl bg-[#0F4F46] px-5 py-3 font-bold text-white transition hover:bg-[#0B3C35]"
            >
              Back to My Orders
            </Link>
          </div>
        </section>
      </ShopLayout>
    );
  }

  const firstImage = getFirstImage(order.product?.images);
  const productImage = getImageUrl(firstImage);
  const isCancelled = order.status === "cancelled";

  return (
    <ShopLayout>
      <section className="mx-auto max-w-5xl px-6 py-12 md:py-14">
        <Link
          to="/track-order"
          className="mb-8 inline-flex items-center gap-2 text-sm font-bold text-[#0F4F46] transition hover:text-emerald-700"
        >
          <ArrowLeft size={17} />
          Back to My Orders
        </Link>

        <div className="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <span className="text-xs font-bold uppercase tracking-widest text-[#0F4F46]">
              Order details
            </span>
            <h1 className="mt-2 text-3xl font-black tracking-tight text-slate-800 md:text-4xl">
              Order details
            </h1>
            <p className="mt-2 text-sm text-slate-500">
              Placed on {order.created_at?.slice(0, 10)}
            </p>
          </div>

          <span
            className={`w-fit rounded-full px-4 py-2 text-sm font-bold capitalize ${
              isCancelled
                ? "bg-red-50 text-red-700"
                : "bg-emerald-50 text-[#0F4F46]"
            }`}
          >
            {order.status}
          </span>
        </div>

        <div className="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
          {isCancelled ? (
            <div className="mb-8 flex items-center gap-3 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">
              <XCircle size={20} />
              This order has been cancelled.
            </div>
          ) : (
            <div className="mb-10 grid grid-cols-4 gap-2">
              {statusSteps.map((step, index) => {
                const StepIcon = step.icon;
                const active = index <= currentStep;

                return (
                  <div key={step.key} className="relative text-center">
                    <div
                      className={`mx-auto flex h-10 w-10 items-center justify-center rounded-full ${
                        active
                          ? "bg-[#0F4F46] text-white"
                          : "bg-slate-100 text-slate-400"
                      }`}
                    >
                      <StepIcon size={18} />
                    </div>
                    <p
                      className={`mt-2 text-[10px] font-bold sm:text-xs ${
                        active ? "text-[#0F4F46]" : "text-slate-400"
                      }`}
                    >
                      {step.label}
                    </p>
                    {index < statusSteps.length - 1 && (
                      <span
                        className={`absolute left-[58%] top-5 hidden h-0.5 w-[84%] sm:block ${
                          index < currentStep ? "bg-[#0F4F46]" : "bg-slate-200"
                        }`}
                      />
                    )}
                  </div>
                );
              })}
            </div>
          )}

          <div className="mt-7 space-y-4 border-t border-slate-100 pt-6">
            {orderItems.map((item, index) => {
              const product = item.product || order.product;
              const image = getImageUrl(getFirstImage(product?.images || product?.img));

              return (
                <div
                  key={`${product?.id || index}-${item.product_id || index}`}
                  className="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-slate-50/50 p-4 sm:flex-row sm:items-center"
                >
                  <div className="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white">
                    <img
                      src={image}
                      alt={product?.name || "Product"}
                      onError={(event) => {
                        event.currentTarget.onerror = null;
                        event.currentTarget.src = "/placeholder-product.png";
                      }}
                      className="h-full w-full object-contain p-2"
                    />
                  </div>

                  <div className="min-w-0 flex-1">
                    <p className="text-xs font-bold uppercase tracking-widest text-[#0F4F46]">
                      {product?.category || "Product"}
                    </p>
                    <h3 className="mt-1 text-lg font-black text-slate-800">
                      {product?.name || "Product"}
                    </h3>
                    <p className="mt-1 text-sm text-slate-500">
                      Quantity: {item.quantity || order.quantity || 0}
                    </p>
                  </div>

                  <strong className="text-lg font-black text-[#0F4F46]">
                    ${Math.round(Number(item.total_price || item.subtotal || 0))}
                  </strong>
                </div>
              );
            })}
          </div>

          <div className="mt-8 grid grid-cols-1 gap-3 border-t border-slate-100 pt-6 sm:grid-cols-3">
            <div className="rounded-2xl bg-slate-50 p-4">
              <p className="text-xs text-slate-400">Subtotal</p>
              <p className="mt-1 font-black text-slate-700">
                ${Math.round(Number(order.subtotal || order.total_price))}
              </p>
            </div>
            <div className="rounded-2xl bg-slate-50 p-4">
              <p className="text-xs text-slate-400">Discount</p>
              <p className="mt-1 font-black text-slate-700">
                ${Math.round(Number(order.discount || 0))}
              </p>
            </div>
            <div className="rounded-2xl bg-emerald-50 p-4">
              <p className="text-xs text-[#0F4F46]/70">Total paid</p>
              <p className="mt-1 font-black text-[#0F4F46]">
                ${Math.round(Number(order.total_price))}
              </p>
            </div>
          </div>
        </div>
      </section>
    </ShopLayout>
  );
}
