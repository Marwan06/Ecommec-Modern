import { ShieldCheck, Sparkles } from "lucide-react";

export default function AuthLayout({ children }) {
  return (
    <main className="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#eef7f4] via-[#f8fbfa] to-[#e5f1ee] px-4 py-6 sm:px-6 sm:py-10">
      <div className="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-emerald-200/35 blur-3xl" />
      <div className="pointer-events-none absolute -bottom-40 -right-28 h-96 w-96 rounded-full bg-teal-200/30 blur-3xl" />
      <div className="pointer-events-none absolute left-1/2 top-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-white/60 blur-3xl" />

      <div className="relative mx-auto grid min-h-[calc(100vh-3rem)] max-w-5xl overflow-hidden rounded-[1.75rem] border border-white/80 bg-white/80 shadow-[0_24px_70px_rgba(15,79,70,0.14)] backdrop-blur-sm lg:min-h-[680px] lg:grid-cols-[0.85fr_1.15fr]">
        <section className="relative hidden overflow-hidden bg-[#0F4F46] px-9 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-12">
          <div className="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-emerald-300/20 blur-2xl" />
          <div className="absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-teal-200/10 blur-3xl" />

          <div className="relative">
            <div className="mb-16 flex items-center gap-3">
              <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#0F4F46] shadow-lg">
                <Sparkles size={19} />
              </div>
              <span className="text-lg font-black tracking-tight">Shop</span>
            </div>

            <span className="text-[10px] font-bold tracking-[0.24em] text-emerald-200">
              SMART SHOPPING EXPERIENCE
            </span>
            <h2 className="mt-5 max-w-xs text-3xl font-black leading-[1.15] xl:text-4xl">
              A better way to shop for what matters.
            </h2>
            <p className="mt-5 max-w-xs text-sm leading-6 text-emerald-50/75">
              Manage your account, discover products, and keep every order in
              one simple place.
            </p>
          </div>

          <div className="relative flex items-center gap-2.5 text-xs text-emerald-50/80">
            <ShieldCheck size={18} />
            Secure customer account
          </div>
        </section>

        <section className="flex items-center justify-center px-5 py-8 sm:px-10 sm:py-12 lg:px-12 xl:px-16">
          <div className="w-full max-w-[440px]">{children}</div>
        </section>
      </div>
    </main>
  );
}
