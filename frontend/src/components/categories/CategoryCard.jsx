import { ArrowUpRight, Package } from "lucide-react";
import { Link } from "react-router-dom";

export default function CategoryCard({ category }) {
  return (
    <Link
      to={`/products?category=${encodeURIComponent(category.query || category.name)}`}
      className={`group relative min-h-[250px] overflow-hidden rounded-3xl border border-white/70 ${category.color} p-7 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl`}
    >
      <div className="absolute -right-12 -top-12 h-40 w-40 rounded-full bg-white/25 transition duration-500 group-hover:scale-125" />
      <div className="absolute bottom-0 right-0 h-28 w-28 rounded-full bg-white/15 blur-2xl" />

      <div className="relative flex h-full flex-col justify-between">
        <div className="flex items-start justify-between">
          <span className="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/70 text-4xl shadow-sm backdrop-blur-sm transition duration-300 group-hover:scale-110">
            {category.icon}
          </span>

          <span className="flex h-10 w-10 items-center justify-center rounded-full bg-white/70 text-[#0F4F46] shadow-sm transition duration-300 group-hover:rotate-45 group-hover:bg-white">
            <ArrowUpRight size={20} strokeWidth={2.5} />
          </span>
        </div>

        <div className="relative mt-10">
          <p className="mb-2 text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500/80">
            Explore collection
          </p>

          <h2 className="text-2xl font-black tracking-tight text-slate-800">
            {category.name}
          </h2>

          <div className="mt-3 flex items-center gap-2 text-xs font-bold text-[#0F4F46]/75">
            <Package size={15} strokeWidth={2.2} />
            <span>{category.productsCount || 0} products available</span>
          </div>

          <p className="mt-2 text-sm font-medium text-slate-600">
            Discover the latest products →
          </p>
        </div>
      </div>
    </Link>
  );
}
