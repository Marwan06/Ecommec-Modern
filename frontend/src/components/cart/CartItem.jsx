import { Minus, Plus, ShoppingBag, Trash2 } from "lucide-react";

const BACKEND_URL = "";

function getImageUrl(image) {
  if (!image || typeof image !== "string") {
    return "/placeholder-product.png";
  }

  const cleanImage = image.trim();

  if (!cleanImage) {
    return "/placeholder-product.png";
  }

  if (cleanImage.startsWith("http://") || cleanImage.startsWith("https://")) {
    return cleanImage.replace(/^https?:\/\/(127\.0\.0\.1|localhost):8000/, BACKEND_URL);
  }

  if (cleanImage.startsWith("/uploads/products/")) {
    return `${BACKEND_URL}${cleanImage}`;
  }

  if (cleanImage.startsWith("uploads/products/")) {
    return `${BACKEND_URL}/${cleanImage}`;
  }

  return `${BACKEND_URL}/uploads/products/${cleanImage}`;
}

export default function CartItem({ item, onIncrease, onDecrease, onRemove }) {
  function handleRemove() {
    const confirmed = window.confirm(`Remove ${item.name} from your cart?`);

    if (confirmed) {
      onRemove(item.id);
    }
  }

  return (
    <article className="group flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg sm:flex-row">
      <div className="relative flex h-28 w-full shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-slate-50 to-emerald-50 sm:w-28">
        <img
          src={getImageUrl(item.image)}
          alt={item.name}
          loading="lazy"
          onError={(event) => {
            event.currentTarget.onerror = null;
            event.currentTarget.src = "/placeholder-product.png";
          }}
          className="h-full w-full object-contain p-2 transition duration-300 group-hover:scale-105"
        />
        <span className="absolute bottom-2 left-2 flex h-6 w-6 items-center justify-center rounded-lg bg-white/80 text-[#0F4F46] shadow-sm">
          <ShoppingBag size={13} />
        </span>
      </div>

      <div className="flex min-w-0 flex-1 flex-col justify-between gap-4">
        <div className="flex items-start justify-between gap-3">
          <div className="min-w-0">
            <span className="text-[10px] font-bold uppercase tracking-[0.16em] text-[#0F4F46]">
              {item.category || "Product"}
            </span>
            <h2 className="mt-1 text-base font-black text-slate-800 sm:text-lg">
              {item.name}
            </h2>
            <p className="mt-1 text-xs text-slate-400">
              Unit price: ${Math.round(Number(item.price || 0))}
            </p>
          </div>

          <button
            type="button"
            onClick={handleRemove}
            className="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
            aria-label={`Remove ${item.name}`}
            title="Remove item"
          >
            <Trash2 size={17} strokeWidth={2} />
          </button>
        </div>

        <div className="flex items-center justify-between gap-4">
          <div className="flex items-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
            <button
              type="button"
              onClick={() => onDecrease(item.id)}
              className="flex h-9 w-9 items-center justify-center text-slate-600 transition hover:bg-slate-100"
              aria-label="Decrease quantity"
            >
              <Minus size={15} />
            </button>

            <span className="flex h-9 w-9 items-center justify-center border-x border-slate-200 text-sm font-black text-slate-800">
              {item.quantity}
            </span>

            <button
              type="button"
              onClick={() => onIncrease(item.id)}
              className="flex h-9 w-9 items-center justify-center text-slate-600 transition hover:bg-slate-100"
              aria-label="Increase quantity"
            >
              <Plus size={15} />
            </button>
          </div>

          <strong className="text-lg font-black text-[#0F4F46]">
            ${Math.round(Number(item.price || 0) * Number(item.quantity || 0))}
          </strong>
        </div>
      </div>
    </article>
  );
}
