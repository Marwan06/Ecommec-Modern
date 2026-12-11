import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import axios from "axios";
import AuthLayout from "../components/auth/AuthLayout";
import { notifyCustomerChanged } from "../utils/cartStorage";

const API_URL = "/api";

const inputClass =
  "w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#0F4F46] focus:bg-white focus:ring-4 focus:ring-emerald-900/10";

export default function Register() {
  const navigate = useNavigate();

  const [form, setForm] = useState({
    name: "",
    email: "",
    phone: "",
    address: "",
    password: "",
    password_confirmation: "",
  });

  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);

  function handleChange(event) {
    setForm((currentForm) => ({
      ...currentForm,
      [event.target.name]: event.target.value,
    }));
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setError("");

    if (form.password !== form.password_confirmation) {
      setError("Passwords do not match.");
      return;
    }

    setLoading(true);

    try {
      const response = await axios.post(`${API_URL}/customer/register`, form, {
        withCredentials: true,
      });

      notifyCustomerChanged(response.data.customer);
      navigate("/");
    } catch (requestError) {
      console.error("Register API error:", requestError);

      const responseData = requestError.response?.data;
      const validationErrors = responseData?.errors;
      const firstValidationError = validationErrors
        ? Object.values(validationErrors).flat()[0]
        : null;

      setError(
        firstValidationError ||
          responseData?.message ||
          (requestError.response
            ? `Request failed with status ${requestError.response.status}.`
            : "Cannot connect to Laravel API. Check that the backend is running on port 8000."),
      );
    } finally {
      setLoading(false);
    }
  }

  return (
    <AuthLayout>
      <div>
        <div className="mb-7">
          <span className="text-[10px] font-bold tracking-[0.24em] text-[#0F4F46]">
            JOIN OUR SHOP
          </span>

          <h1 className="mt-3 text-3xl font-black tracking-tight text-slate-800 sm:text-4xl">
            Create your account
          </h1>

          <p className="mt-3 max-w-md text-sm leading-6 text-slate-500">
            Join us for a faster and more personal shopping experience.
          </p>
        </div>

        {error && (
          <div className="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-5 text-red-700">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="mb-2 block text-xs font-bold text-slate-600">
              Full name
            </label>
            <input
              name="name"
              value={form.name}
              onChange={handleChange}
              placeholder="Enter your full name"
              autoComplete="name"
              required
              className={inputClass}
            />
          </div>

          <div>
            <label className="mb-2 block text-xs font-bold text-slate-600">
              Email address
            </label>
            <input
              name="email"
              type="email"
              value={form.email}
              onChange={handleChange}
              placeholder="you@example.com"
              autoComplete="email"
              required
              className={inputClass}
            />
          </div>

          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label className="mb-2 block text-xs font-bold text-slate-600">
                Phone number
              </label>
              <input
                name="phone"
                value={form.phone}
                onChange={handleChange}
                placeholder="Your phone"
                autoComplete="tel"
                className={inputClass}
              />
            </div>

            <div>
              <label className="mb-2 block text-xs font-bold text-slate-600">
                Address
              </label>
              <input
                name="address"
                value={form.address}
                onChange={handleChange}
                placeholder="Your address"
                autoComplete="street-address"
                className={inputClass}
              />
            </div>
          </div>

          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label className="mb-2 block text-xs font-bold text-slate-600">
                Password
              </label>
              <input
                name="password"
                type="password"
                value={form.password}
                onChange={handleChange}
                placeholder="Minimum 6 characters"
                autoComplete="new-password"
                minLength="6"
                required
                className={inputClass}
              />
            </div>

            <div>
              <label className="mb-2 block text-xs font-bold text-slate-600">
                Confirm password
              </label>
              <input
                name="password_confirmation"
                type="password"
                value={form.password_confirmation}
                onChange={handleChange}
                placeholder="Repeat password"
                autoComplete="new-password"
                minLength="6"
                required
                className={inputClass}
              />
            </div>
          </div>

          <button
            type="submit"
            disabled={loading}
            className="mt-2 w-full rounded-xl bg-[#0F4F46] py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition hover:bg-[#0B3C35] hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-60"
          >
            {loading ? "Creating account..." : "Create account"}
          </button>
        </form>

        <p className="mt-6 text-center text-sm text-slate-500">
          Already have an account?{" "}
          <Link
            to="/login"
            className="font-bold text-[#0F4F46] transition hover:text-[#0B3C35]"
          >
            Login
          </Link>
        </p>
      </div>
    </AuthLayout>
  );
}
