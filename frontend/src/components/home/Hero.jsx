import { Link } from "react-router-dom";
import heroImage from "../../assets/hero.png";

export default function Hero() {
  return (
    <section className="overflow-hidden rounded-b-[32px] bg-[#e8f3ef]">
      <div className="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 md:py-20">
        <div className="w-full">
          <span className="inline-block rounded-full bg-[#cbe5da] px-4 py-2 text-[11px] font-bold tracking-[0.16em] text-[#0f4f46]">
            NEW SEASON · 2026
          </span>

          <h1 className="mt-5 max-w-xl text-[clamp(2.7rem,11vw,5rem)] font-black leading-[0.9] tracking-[-0.04em] text-slate-900">
            Technology that <span className="text-[#0f4f46]">moves you forward.</span>
          </h1>

          <p className="mt-5 max-w-lg text-base leading-7 text-slate-600 sm:text-lg">
            Discover smart devices and everyday essentials designed to make life
            simpler, faster, and more connected.
          </p>

          <div className="mt-8 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center">
            <Link
              to="/products"
              className="w-full rounded-xl bg-[#0f4f46] px-5 py-3 text-center font-bold text-white shadow-lg shadow-[#0f4f46]/15 transition hover:bg-[#0b3c35] sm:w-auto"
            >
              Shop now <span className="ml-2">→</span>
            </Link>

            <Link
              to="/categories"
              className="w-full rounded-xl border border-[#b8d4c9] bg-white/60 px-5 py-3 text-center font-bold text-[#0f4f46] transition hover:bg-white sm:w-auto"
            >
              Explore categories
            </Link>
          </div>
        </div>

        <div className="relative flex min-h-64 w-full items-center justify-center sm:min-h-80">
          <div className="absolute h-52 w-52 rounded-full bg-[#cbe5da] blur-2xl sm:h-72 sm:w-72" />
          <div className="relative w-full max-w-sm rotate-3 rounded-[2rem] border border-white/70 bg-white/60 p-5 shadow-[20px_24px_0_#c8ded5] backdrop-blur-sm sm:p-8">
            <img
              src={heroImage}
              alt="Featured technology collection"
              className="h-56 w-full object-contain drop-shadow-2xl sm:h-72"
            />
            <div className="absolute bottom-5 left-5 rounded-xl bg-[#0f4f46] px-3 py-2 text-xs font-bold text-white shadow-lg sm:bottom-8 sm:left-8">
              Smart essentials
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
