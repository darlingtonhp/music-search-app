import { Notice } from "@/Components/AuthForm";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { ArrowRightCircleIcon } from "@heroicons/react/24/solid";
import { Head, Link, usePage } from "@inertiajs/react";

const LIMIT_OPTIONS = [5, 10, 20, 30, 50];

// Last.fm returns this star placeholder for artists, which looks broken in a grid.
const PLACEHOLDER_IMAGE = "2a96cbd8b46e442fc41c2b86b821562f";

const CONTROL_CLASS =
  "rounded-md border-slate-700 bg-slate-900 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-indigo-500";

export const BUTTON_CLASS =
  "rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400";

export function Card({ title, action, className = "", bodyClassName = "p-5", children }) {
  return (
    <div className={`overflow-hidden rounded-md bg-slate-900 shadow-sm shadow-black/30 ${className}`}>
      {title && (
        <div className="flex items-center justify-between gap-3 bg-slate-800 px-5 py-3">
          <h2 className="text-sm font-semibold uppercase tracking-wider text-slate-200">{title}</h2>
          {action}
        </div>
      )}
      <div className={bodyClassName}>{children}</div>
    </div>
  );
}

export function StatTile({ icon: Icon, value, label, href, linkText }) {
  return (
    <div className="flex flex-col overflow-hidden rounded-md bg-slate-900 shadow-sm shadow-black/30">
      <div className="flex flex-1 items-center justify-between gap-3 p-5">
        <div className="min-w-0">
          <p className="truncate text-xl font-bold text-slate-200" title={String(value)}>
            {value}
          </p>
          <p className="mt-0.5 text-sm text-slate-400">{label}</p>
        </div>
        <span className="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-slate-800 text-indigo-400">
          <Icon aria-hidden="true" className="h-6 w-6" />
        </span>
      </div>
      {href && (
        <Link
          href={href}
          className="flex items-center justify-between bg-slate-800/60 px-5 py-2.5 text-sm font-medium text-indigo-400 hover:bg-slate-800"
        >
          {linkText}
          <ArrowRightCircleIcon aria-hidden="true" className="h-5 w-5 opacity-50" />
        </Link>
      )}
    </div>
  );
}

export function EmptyState({ children }) {
  return <Card className="text-center text-sm text-slate-400" bodyClassName="px-5 py-12">{children}</Card>;
}

export function SearchForm({ action, username, limit }) {
  const user = usePage().props.auth.user;

  return (
    <div>
      {/* The key resets the fields when Reset changes the values without remounting the page. */}
      <form key={`${username}-${limit}`} method="get" action={action} className="flex flex-wrap gap-2">
        <input
          name="username"
          aria-label="Last.fm username"
          placeholder="Last.fm username"
          defaultValue={username}
          className={`w-full min-w-0 px-4 sm:w-auto sm:flex-1 ${CONTROL_CLASS}`}
        />
        {limit !== undefined && (
          <select name="limit" aria-label="Number of results" defaultValue={limit} className={CONTROL_CLASS}>
            {LIMIT_OPTIONS.map((value) => (
              <option key={value} value={value}>
                Top {value}
              </option>
            ))}
          </select>
        )}
        <button type="submit" className={BUTTON_CLASS}>
          Search
        </button>
        <Link
          href={action}
          className="rounded-md border border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-300 hover:bg-white/5"
        >
          Reset
        </Link>
      </form>

      {!user.lastfm_username && (
        <p className="mt-2 text-sm text-slate-500">
          <Link href={route("profile.edit")} className="text-indigo-400 hover:text-indigo-300">
            Save your Last.fm username
          </Link>{" "}
          so you don't have to type it each time.
        </p>
      )}
    </div>
  );
}

export function ChartPage({ auth, title, subtitle, action, filters, error, hasApiKey, hasResults, prompt, children }) {
  const username = filters.username ?? "";

  return (
    <AuthenticatedLayout user={auth.user} title={title} subtitle={subtitle}>
      <Head title={title} />

      <SearchForm action={action} username={username} limit={Number(filters.limit)} />

      {error && <Notice tone="error">{hasApiKey ? error : "Add LASTFM_API_KEY to your .env file to see music data."}</Notice>}

      {!error && username === "" && <EmptyState>{prompt}</EmptyState>}

      {!error && username !== "" && !hasResults && <EmptyState>No data found for "{username}".</EmptyState>}

      {hasResults && children}
    </AuthenticatedLayout>
  );
}

export function Cover({ src, name, className = "h-12 w-12 text-lg" }) {
  if (src && !src.includes(PLACEHOLDER_IMAGE)) {
    return <img src={src} alt="" loading="lazy" className={`shrink-0 rounded-md object-cover ${className}`} />;
  }

  return (
    <span
      aria-hidden="true"
      className={`flex shrink-0 items-center justify-center rounded-md bg-indigo-900 font-semibold text-white ${className}`}
    >
      {name?.charAt(0).toUpperCase()}
    </span>
  );
}

export function Title({ name, url }) {
  return url ? (
    <a href={url} target="_blank" rel="noreferrer" className="block truncate font-medium text-white hover:underline">
      {name}
    </a>
  ) : (
    <p className="truncate font-medium text-white">{name}</p>
  );
}

/** Numbered rows. `detail` gives the second line, `aside` the text on the right. */
export function RankedList({ items, detail, aside, showPlaysBar = false }) {
  const most = Math.max(1, ...items.map((item) => item.playcount ?? 0));

  return (
    <ol className="space-y-1">
      {items.map((item, index) => (
        <li key={`${item.name}-${index}`} className="flex items-center gap-3 rounded-md p-2 hover:bg-white/5">
          <span className="w-6 shrink-0 text-right text-sm tabular-nums text-slate-500">{index + 1}</span>
          <Cover src={item.image} name={item.name} />
          <div className="min-w-0 flex-1">
            <Title name={item.name} url={item.url} />
            {detail && <p className="truncate text-sm text-slate-400">{detail(item)}</p>}
            {showPlaysBar && (
              <div aria-hidden="true" className="mt-1.5 h-1 rounded-full bg-white/5">
                <div
                  className="h-1 rounded-full bg-indigo-500"
                  style={{ width: `${(item.playcount / most) * 100}%` }}
                />
              </div>
            )}
          </div>
          {aside && <span className="shrink-0 text-sm tabular-nums text-slate-400">{aside(item)}</span>}
        </li>
      ))}
    </ol>
  );
}

export function TileGrid({ items, detail }) {
  return (
    <ol className="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4">
      {items.map((item, index) => (
        <li key={`${item.name}-${index}`}>
          <Card className="h-full" bodyClassName="p-3">
            <Cover src={item.image} name={item.name} className="aspect-square w-full text-5xl" />
            <div className="mt-3">
              <Title name={item.name} url={item.url} />
              <p className="truncate text-sm text-slate-400">{detail(item)}</p>
            </div>
          </Card>
        </li>
      ))}
    </ol>
  );
}

export const plays = (item) => `${item.playcount.toLocaleString("en-US")} ${item.playcount === 1 ? "play" : "plays"}`;
