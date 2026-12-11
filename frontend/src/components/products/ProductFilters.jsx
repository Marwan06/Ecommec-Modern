import { RotateCcw, Search, SlidersHorizontal } from "lucide-react";

export default function ProductFilters({
  selectedCategory,
  onCategoryChange,
  categories = [],
  searchValue = "",
  onSearchChange,
  maxPrice = 100000,
  onMaxPriceChange,
  maxPriceLimit = 100000,
}) {
  const availableCategories = categories.length > 0 ? categories : ["All"];
  const hasActiveFilters =
    selectedCategory !== "All" ||
    searchValue.trim() !== "" ||
    Number(maxPrice) < Number(maxPriceLimit);

  function handleSearchChange(event) {
    if (onSearchChange) {
      onSearchChange(event.target.value);
    }
  }

  function handleReset() {
    onCategoryChange("All");

    if (onSearchChange) {
      onSearchChange("");
    }

    if (onMaxPriceChange) {
      onMaxPriceChange(maxPriceLimit);
    }
  }

  return (
    <aside className="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
      <div className="mb-6 flex items-center justify-between">
        <div className="flex items-center gap-2">
          <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-[#0F4F46]">
            <SlidersHorizontal size={17} />
          </span>
          <h2 className="font-black text-slate-800">Filters</h2>
        </div>

        {hasActiveFilters && (
          <button
            type="button"
            onClick={handleReset}
            className="inline-flex items-center gap-1 text-xs font-bold text-[#0F4F46] transition hover:text-emerald-700"
          >
            <RotateCcw size={13} />
            Clear all
          </button>
        )}
      </div>

      <label className="mb-2 block text-xs font-bold text-slate-600">
        Search products
      </label>

      <div className="relative">
        <Search
          size={16}
          className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"
        />
        <input
          type="text"
          value={searchValue}
          onChange={handleSearchChange}
          placeholder="Search products..."
          className="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#0F4F46] focus:bg-white focus:ring-4 focus:ring-emerald-900/10"
        />
      </div>

      <div className="mb-2 mt-6 flex items-center justify-between">
        <span className="text-xs font-bold text-slate-600">Category</span>
        <span className="text-[10px] font-bold text-slate-400">
          {availableCategories.length - 1} options
        </span>
      </div>

      <div className="flex flex-col gap-1">
        {availableCategories.map((category) => (
          <button
            type="button"
            key={category}
            onClick={() => onCategoryChange(category)}
            className={`flex items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm transition ${
              selectedCategory === category
                ? "bg-[#0F4F46] font-bold text-white shadow-sm"
                : "text-slate-600 hover:bg-emerald-50 hover:text-[#0F4F46]"
            }`}
          >
            <span>{category}</span>
            {selectedCategory === category && (
              <span className="text-xs text-emerald-200">✓</span>
            )}
          </button>
        ))}
      </div>

      <div className="mt-7 border-t border-slate-100 pt-6">
        <div className="mb-2 flex items-center justify-between">
          <label className="text-xs font-bold text-slate-600">
            Price range
          </label>
          <span className="text-xs font-bold text-[#0F4F46]">
            ${Number(maxPrice).toLocaleString()}
          </span>
        </div>

        <input
          type="range"
          min="0"
          max={maxPriceLimit}
          step="100"
          value={maxPrice}
          onChange={(event) => onMaxPriceChange(Number(event.target.value))}
          className="w-full accent-[#0F4F46]"
        />

        <div className="mt-1 flex justify-between text-[10px] text-slate-400">
          <span>$0</span>
          <span>${Number(maxPriceLimit).toLocaleString()}</span>
        </div>
      </div>
    </aside>
  );
}
