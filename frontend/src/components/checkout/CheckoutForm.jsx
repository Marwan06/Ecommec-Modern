import { useState } from "react";
import {
  CreditCard,
  LockKeyhole,
  MapPin,
  Phone,
  UserRound,
} from "lucide-react";

const initialForm = {
  fullName: "",
  email: "",
  phone: "",
  address: "",
  city: "",
  paymentMethod: "cash",
};

export default function CheckoutForm({ total, onSubmit, loading = false }) {
  const [form, setForm] = useState(initialForm);
  const [formError, setFormError] = useState("");

  function handleChange(event) {
    const { name, value } = event.target;

    setForm((currentForm) => ({
      ...currentForm,
      [name]: value,
    }));

    if (formError) {
      setFormError("");
    }
  }

  function handleSubmit(event) {
    event.preventDefault();

    const requiredFields = [
      form.fullName,
      form.email,
      form.phone,
      form.address,
      form.city,
    ];

    if (requiredFields.some((field) => !field.trim())) {
      setFormError(
        "Please complete all delivery details before placing your order.",
      );
      return;
    }

    if (form.phone.trim().length < 7) {
      setFormError("Please enter a valid phone number.");
      return;
    }

    onSubmit(form);
  }

  const inputClassName =
    "mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-normal text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 disabled:bg-slate-50";

  return (
    <form
      onSubmit={handleSubmit}
      className="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"
    >
      <div className="mb-7 flex items-start justify-between gap-4">
        <div>
          <span className="text-xs font-bold tracking-widest text-[#0F4F46]">
            SECURE CHECKOUT
          </span>
          <h2 className="mt-2 text-2xl font-black text-slate-800">
            Delivery details
          </h2>
          <p className="mt-2 text-sm text-slate-500">
            Where should we deliver your order?
          </p>
        </div>

        <div className="hidden items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-2 text-xs font-bold text-[#0F4F46] sm:flex">
          <LockKeyhole size={14} />
          Secure
        </div>
      </div>

      {formError && (
        <div className="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
          {formError}
        </div>
      )}

      <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
        <label className="text-sm font-bold text-slate-700">
          <span className="flex items-center gap-2">
            <UserRound size={15} className="text-[#0F4F46]" />
            Full name
          </span>
          <input
            required
            name="fullName"
            value={form.fullName}
            onChange={handleChange}
            disabled={loading}
            className={inputClassName}
            placeholder="Your full name"
          />
        </label>

        <label className="text-sm font-bold text-slate-700">
          Email address
          <input
            required
            type="email"
            name="email"
            value={form.email}
            onChange={handleChange}
            disabled={loading}
            className={inputClassName}
            placeholder="you@example.com"
          />
        </label>

        <label className="text-sm font-bold text-slate-700">
          <span className="flex items-center gap-2">
            <Phone size={15} className="text-[#0F4F46]" />
            Phone number
          </span>
          <input
            required
            type="tel"
            name="phone"
            value={form.phone}
            onChange={handleChange}
            disabled={loading}
            className={inputClassName}
            placeholder="Your phone number"
          />
        </label>

        <label className="text-sm font-bold text-slate-700">
          <span className="flex items-center gap-2">
            <MapPin size={15} className="text-[#0F4F46]" />
            City
          </span>
          <input
            required
            name="city"
            value={form.city}
            onChange={handleChange}
            disabled={loading}
            className={inputClassName}
            placeholder="Your city"
          />
        </label>

        <label className="text-sm font-bold text-slate-700 md:col-span-2">
          Delivery address
          <textarea
            required
            name="address"
            value={form.address}
            onChange={handleChange}
            disabled={loading}
            rows="3"
            className={`${inputClassName} resize-none`}
            placeholder="Street, building, apartment..."
          />
        </label>
      </div>

      <div className="mt-7 border-t border-slate-100 pt-6">
        <h3 className="mb-3 text-sm font-bold text-slate-700">
          Payment method
        </h3>

        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <label
            className={`cursor-pointer rounded-2xl border p-4 transition ${
              form.paymentMethod === "cash"
                ? "border-[#0F4F46] bg-emerald-50 ring-2 ring-emerald-100"
                : "border-slate-200 hover:border-emerald-200"
            }`}
          >
            <input
              type="radio"
              name="paymentMethod"
              value="cash"
              checked={form.paymentMethod === "cash"}
              onChange={handleChange}
              disabled={loading}
              className="mr-2 accent-[#0F4F46]"
            />
            <span className="text-sm font-bold text-slate-800">
              Cash on delivery
            </span>
            <span className="mt-1 block pl-5 text-xs text-slate-500">
              Pay when your order arrives
            </span>
          </label>

          <label
            className={`cursor-pointer rounded-2xl border p-4 transition ${
              form.paymentMethod === "card"
                ? "border-[#0F4F46] bg-emerald-50 ring-2 ring-emerald-100"
                : "border-slate-200 hover:border-emerald-200"
            }`}
          >
            <input
              type="radio"
              name="paymentMethod"
              value="card"
              checked={form.paymentMethod === "card"}
              onChange={handleChange}
              disabled={loading}
              className="mr-2 accent-[#0F4F46]"
            />
            <span className="inline-flex items-center gap-2 text-sm font-bold text-slate-800">
              <CreditCard size={16} className="text-[#0F4F46]" />
              Credit card
            </span>
            <span className="mt-1 block pl-5 text-xs text-slate-500">
              Secure online payment
            </span>
          </label>
        </div>
      </div>

      <button
        type="submit"
        disabled={loading}
        className="mt-8 flex w-full items-center justify-center gap-2 rounded-xl bg-[#0F4F46] py-3.5 font-bold text-white shadow-lg shadow-emerald-900/10 transition hover:bg-[#0B3C35] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none"
      >
        {loading
          ? "Placing order..."
          : `Place order · $${Number(total || 0).toFixed(2)}`}
      </button>
    </form>
  );
}
