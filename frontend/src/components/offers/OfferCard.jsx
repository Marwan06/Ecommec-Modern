import { ArrowUpRight, Tag } from "lucide-react";
import { Link } from "react-router-dom";

export default function OfferCard({ offer }) {
  const offerPrice = Number(offer.offerPrice || 0).toFixed(2);
  const oldPrice = Number(offer.oldPrice || 0).toFixed(2);
  const offerLink = `/products/${offer.id}?offer=1&discount=${offer.discount}`;

  return (
    <article className="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl">
      <Link
        to={offerLink}
        className="relative flex h-56 items-center justify-center overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-slate-50"
      >
        <div className="absolute -right-12 -top-12 h-36 w-36 rounded-full bg-emerald-100/60 transition duration-500 group-hover:scale-125" />
        <div className="absolute bottom-0 left-0 h-24 w-24 rounded-full bg-red-100/40 blur-2xl" />

        <img
          src={offer.image || "/placeholder-product.png"}
          alt={offer.name}
          onError={(event) => {
            event.currentTarget.onerror = null;
            event.currentTarget.src = "/placeholder-product.png";
          }}
          className="relative h-full w-full object-contain p-6 transition duration-500 group-hover:scale-105"
        />

        <span className="absolute left-4 top-4 flex items-center gap-1.5 rounded-full bg-red-500 px-3 py-1.5 text-xs font-black text-white shadow-sm">
          <Tag size={13} />-{offer.discount}%
        </span>

        <span className="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-[#0F4F46] opacity-0 shadow-sm transition duration-300 group-hover:opacity-100">
          <ArrowUpRight size={18} />
        </span>
      </Link>

      <div className="p-5">
        <span className="text-[10px] font-bold uppercase tracking-[0.18em] text-[#0F4F46]">
          {offer.category}
        </span>

        <Link
          to={offerLink}
          className="mt-2 block min-h-10 text-base font-black leading-5 text-slate-800 transition hover:text-[#0F4F46]"
        >
          {offer.name}
        </Link>

        <div className="mt-5 flex items-end gap-3">
          <strong className="text-xl font-black text-[#0F4F46]">
            ${offerPrice}
          </strong>
          <span className="pb-0.5 text-sm text-slate-400 line-through">
            ${oldPrice}
          </span>
        </div>

        <Link
          to={offerLink}
          className="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-[#0F4F46] py-3 text-sm font-bold text-white transition hover:bg-[#0B3C35]"
        >
          View offer
          <ArrowUpRight size={16} />
        </Link>
      </div>
    </article>
  );
}
