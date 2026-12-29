import Brand from "@/Components/Brand";

const HIGHLIGHTS = [
  ["Discover", "Artists you don't already play, and why we picked them."],
  ["Insights", "See how much you repeat yourself and what you've dropped."],
  ["Listen list", "Save what to try next and tick it off."],
];

export default function Guest({ title, subtitle, children }) {
  return (
    <div className="grid min-h-screen bg-slate-950 text-slate-300 lg:grid-cols-2">
      <aside className="relative hidden overflow-hidden bg-indigo-950 p-12 lg:flex lg:flex-col lg:justify-between">
        <div aria-hidden="true" className="absolute -left-24 top-1/4 h-96 w-96 rounded-full bg-indigo-600/30 blur-3xl" />
        <div aria-hidden="true" className="absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-indigo-400/20 blur-3xl" />

        <div className="relative">
          <Brand />
        </div>

        <div className="relative max-w-md">
          <p className="text-4xl font-semibold leading-tight text-white">Break out of your listening rut.</p>
          <ul className="mt-10 space-y-4">
            {HIGHLIGHTS.map(([name, text]) => (
              <li key={name} className="rounded-md border border-white/10 bg-white/5 p-4 backdrop-blur">
                <p className="font-semibold text-white">{name}</p>
                <p className="mt-1 text-sm text-slate-300">{text}</p>
              </li>
            ))}
          </ul>
        </div>

        <p className="relative text-sm text-slate-400">Powered by your Last.fm listening history.</p>
      </aside>

      <main className="flex flex-col items-center justify-center px-6 py-12">
        <div className="w-full max-w-sm">
          <div className="mb-10 lg:hidden">
            <Brand />
          </div>

          <h1 className="text-3xl font-semibold tracking-tight text-white">{title}</h1>
          {subtitle && <p className="mt-2 text-sm text-slate-400">{subtitle}</p>}

          <div className="mt-8">{children}</div>
        </div>
      </main>
    </div>
  );
}
