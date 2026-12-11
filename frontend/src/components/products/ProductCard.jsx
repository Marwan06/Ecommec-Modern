import { useState } from "react";
import { ArrowUpRight, Check, ShoppingCart, Tag } from "lucide-react";
import { Link, useNavigate } from "react-router-dom";
import {
  getCartForCustomer,
  getSavedCustomer,
  saveCartForCustomer,
} from "../../utils/cartStorage";

export default function ProductCard({ product }) {
  const [added, setAdded] = useState(false);
  const navigate = useNavigate();
  const productLink = product.isOffer
    ? `/products/${product.id}?offer=1&discount=${product.discount}`
    : `/products/${product.id}`;

  function handleAddToCart(event) {
    event.preventDefault();
    event.stopPropagation();

    const customer = getSavedCustomer();
    if (!customer?.id) {
      navigate("/login");
      return;
    }

    const cartItems = getCartForCustomer(customer);
    const existingItem = cartItems.find((item) => item.id === product.id);

    const nextCart = existingItem
      ? cartItems.map((item) =>
          item.id === product.id
            ? {
                ...item,
                name: product.name,
                category: product.category,
                price: product.price,
                originalPrice: product.originalPrice,
                discount: product.discount,
                isOffer: product.isOffer,
                image: product.image,
                quantity: Number(item.quantity || 0) + 1,
              }
            : item,
        )
      : [
          ...cartItems,
          {
            id: product.id,
            name: product.name,
            category: product.category,
            price: product.price,
            originalPrice: product.originalPrice,
            discount: product.discount,
            isOffer: product.isOffer,
            quantity: 1,
            image: product.image,
          },
        ];

    saveCartForCustomer(nextCart, customer);
    setAdded(true);
    window.setTimeout(() => setAdded(false), 1800);
  }

  return (
    <article className="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
      <Link
        to={productLink}
        className="relative flex h-52 items-center justify-center overflow-hidden bg-slate-50"
      >
        <img
          src={product.image || "/placeholder-product.png"}
          alt={product.name}
          onError={(event) => {
            event.currentTarget.onerror = null;
            event.currentTarget.src = "/placeholder-product.png";
          }}
          className="h-full w-full object-contain p-3 transition duration-300 group-hover:scale-105"
        />

        {product.isOffer && (
          <span className="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-red-500 px-2.5 py-1 text-[11px] font-black text-white shadow-sm">
            <Tag size={12} />-{product.discount}%
          </span>
        )}

        <span className="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white text-xl shadow-sm">
          ♡
        </span>
      </Link>

      <div className="p-4">
        <span className="text-[11px] font-bold uppercase tracking-wider text-[#0F4F46]">
          {product.category}
        </span>

        <Link
          to={productLink}
          className="mt-2 block min-h-10 text-sm font-bold text-slate-800 transition hover:text-[#0F4F46]"
        >
          {product.name}
        </Link>

        <div className="mt-4 flex flex-wrap items-center gap-2">
          <strong className="text-lg font-black text-[#0F4F46]">
            ${Math.round(Number(product.price))}
          </strong>

          {product.isOffer && product.originalPrice && (
            <span className="text-sm font-medium text-slate-400 line-through">
              ${Math.round(Number(product.originalPrice))}
            </span>
          )}
        </div>

        <div className="mt-4 flex items-center gap-2">
          <Link
            to={productLink}
            className="flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#0F4F46] px-3 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#0B3C35] hover:shadow-md"
          >
            View product
            <ArrowUpRight size={15} />
          </Link>

          <button
            type="button"
            onClick={handleAddToCart}
            className="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 text-[#0F4F46] shadow-sm transition hover:border-emerald-300 hover:bg-emerald-100 hover:shadow-md"
            aria-label={`Add ${product.name} to cart`}
            title="Add to cart"
          >
            {added ? <Check size={17} /> : <ShoppingCart size={17} />}
          </button>
        </div>
      </div>
    </article>
  );
}
