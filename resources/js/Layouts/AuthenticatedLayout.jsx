import Brand from "@/Components/Brand";
import {
  ArrowRightStartOnRectangleIcon,
  Bars3Icon,
  BookmarkIcon,
  ChartBarIcon,
  ChatBubbleLeftRightIcon,
  MusicalNoteIcon,
  RectangleStackIcon,
  SparklesIcon,
  Squares2X2Icon,
  UserCircleIcon,
  UserGroupIcon,
  XMarkIcon,
} from "@heroicons/react/24/outline";
import { Link } from "@inertiajs/react";
import { useState } from "react";

const NAV_GROUPS = [
  [
    null,
    [["dashboard", "Dashboard", Squares2X2Icon]],
  ],
  [
    "For you",
    [
      ["ask", "Ask AI", ChatBubbleLeftRightIcon],
      ["discover", "Discover", SparklesIcon],
      ["insights", "Insights", ChartBarIcon],
      ["listen-list.index", "Listen list", BookmarkIcon],
    ],
  ],
  [
    "Your charts",
    [
      ["artist.index", "Artists", UserGroupIcon],
      ["track.index", "Tracks", MusicalNoteIcon],
      ["album.index", "Albums", RectangleStackIcon],
    ],
  ],
];

const FOCUS = "focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400";
const TOOL = `flex items-center gap-2 rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-700 ${FOCUS}`;

function Avatar({ user, className }) {
  return user.avatar ? (
    <img src={user.avatar} alt="" referrerPolicy="no-referrer" className={`rounded-full object-cover ${className}`} />
  ) : (
    <span aria-hidden="true" className={`flex items-center justify-center rounded-full bg-indigo-600 font-semibold text-white ${className}`}>
      {user.name.charAt(0).toUpperCase()}
    </span>
  );
}

function Sidebar({ user }) {
  return (
    <>
      <div className="flex flex-col items-center gap-2 border-b border-slate-800 px-5 py-6 text-center">
        <Avatar user={user} className="h-16 w-16 text-2xl" />
        <p className="w-full truncate text-sm font-semibold uppercase tracking-wide text-slate-200">{user.name}</p>
        <p className="w-full truncate text-xs text-slate-500">
          {user.lastfm_username ? `Last.fm: ${user.lastfm_username}` : "No Last.fm username yet"}
        </p>
      </div>

      <nav className="space-y-5 p-4">
        {NAV_GROUPS.map(([heading, items]) => (
          <div key={heading ?? "main"}>
            {heading && <p className="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">{heading}</p>}
            {items.map(([name, label, Icon]) => {
              const active = route().current(name);

              return (
                <Link
                  key={name}
                  href={route(name)}
                  aria-current={active ? "page" : undefined}
                  className={`flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition ${FOCUS} ${
                    active ? "bg-slate-800 text-white" : "text-slate-400 hover:bg-slate-800/60 hover:text-white"
                  }`}
                >
                  <Icon aria-hidden="true" className={`h-4 w-4 ${active ? "text-indigo-400" : "text-slate-500"}`} />
                  {label}
                </Link>
              );
            })}
          </div>
        ))}
      </nav>
    </>
  );
}

export default function Authenticated({ user, title, subtitle, children }) {
  const [open, setOpen] = useState(false);

  return (
    <div className="min-h-screen bg-slate-950 text-slate-300">
      <aside
        className={`fixed inset-y-0 left-0 z-30 w-[250px] flex-col overflow-y-auto bg-slate-900 lg:flex ${open ? "flex" : "hidden"}`}
      >
        <div className="flex h-16 shrink-0 items-center justify-between bg-slate-800/60 px-5">
          <Brand />
          <button type="button" onClick={() => setOpen(false)} aria-label="Close menu" className={`text-slate-400 lg:hidden ${FOCUS}`}>
            <XMarkIcon className="h-5 w-5" />
          </button>
        </div>
        <Sidebar user={user} />
      </aside>

      {open && <div className="fixed inset-0 z-20 bg-slate-950/70 lg:hidden" onClick={() => setOpen(false)} />}

      <div className="lg:pl-[250px]">
        <div className="sticky top-0 z-10 flex h-16 items-center justify-between gap-2 bg-slate-900 px-4 shadow-sm shadow-black/30 sm:px-8">
          <button type="button" onClick={() => setOpen(true)} aria-label="Open menu" className={`${TOOL} lg:invisible`}>
            <Bars3Icon className="h-5 w-5" />
          </button>

          <div className="flex items-center gap-2">
            <Link href={route("profile.edit")} className={TOOL}>
              <UserCircleIcon aria-hidden="true" className="h-5 w-5" />
              <span className="hidden sm:inline">Profile</span>
            </Link>
            <Link href={route("logout")} method="post" as="button" className={TOOL}>
              <ArrowRightStartOnRectangleIcon aria-hidden="true" className="h-5 w-5" />
              <span className="sr-only sm:not-sr-only">Log out</span>
            </Link>
          </div>
        </div>

        <main className="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-8">
          <header>
            <h1 className="text-2xl font-bold text-slate-200">{title}</h1>
            {subtitle && <p className="mt-1 text-slate-400">{subtitle}</p>}
          </header>
          {children}
        </main>
      </div>
    </div>
  );
}
