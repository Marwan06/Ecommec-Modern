export default function CartSummary({ subtotal, onCheckout }) {
  const shipping = subtotal >= 100 ? 0 : 10;
  const total = subtotal + shipping;

  return (
    <aside className="h-fit rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-24">
      <div className="mb-6 flex items-center justify-between gap-3">
        <h2 className="text-xl font-black text-slate-800">Order summary</h2>
        <span className="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#0F4F46]">
          secure
        </span>
      </div>

      <div className="space-y-4 text-sm">
        <div className="flex items-center justify-between text-slate-600">
          <span>Subtotal</span>
          <span>${Math.round(subtotal)}</span>
        </div>

        <div className="flex items-center justify-between text-slate-600">
          <span>Shipping</span>
          <span>{shipping === 0 ? "Free" : `$${shipping}`}</span>
        </div>
      </div>

      <div className="mt-5 flex items-center justify-between border-t border-slate-200 pt-5">
        <span className="font-black text-slate-800">Total</span>
        <strong className="text-2xl font-black text-[#0F4F46]">
          ${Math.round(total)}
        </strong>
      </div>

      <button
        type="button"
        onClick={onCheckout}
        className="mt-6 w-full rounded-xl bg-[#0F4F46] py-3.5 font-bold text-white shadow-lg shadow-emerald-900/10 transition hover:bg-[#0B3C35]"
      >
        Proceed to checkout
      </button>

      <p className="mt-4 text-center text-xs text-slate-400">
        Secure checkout · Free shipping over $100
      </p>
    </aside>
  );
}
