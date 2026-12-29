import { Card, Cover, EmptyState, Title } from "@/Components/Music";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, Link, router } from "@inertiajs/react";

export default function Index({ auth, artists = [] }) {
  return (
    <AuthenticatedLayout user={auth.user} title="Listen list" subtitle="Artists you want to try. Tick them off as you go.">
      <Head title="Listen list" />

      {artists.length === 0 && (
        <EmptyState>
          Nothing saved yet.{" "}
          <Link href={route("discover")} className="font-medium text-indigo-400 hover:text-indigo-300">
            Find artists to try
          </Link>
        </EmptyState>
      )}

      <ul className="space-y-3">
        {artists.map((artist) => (
          <li key={artist.id}>
            <Card bodyClassName="flex items-center gap-4 p-5">
              <input
                type="checkbox"
                aria-label={`Listened to ${artist.name}`}
                checked={artist.listened_at !== null}
                onChange={(e) =>
                  router.patch(
                    route("listen-list.update", artist.id),
                    { listened: e.target.checked },
                    { preserveScroll: true },
                  )
                }
                className="h-5 w-5 rounded-md border-slate-600 bg-slate-900 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-900"
              />
              <div className={`flex min-w-0 flex-1 items-center gap-4 ${artist.listened_at ? "opacity-50" : ""}`}>
                <Cover name={artist.name} />
                <div className="min-w-0">
                  <Title name={artist.name} url={artist.url} />
                  <p className="text-sm text-slate-400">{artist.reason}</p>
                </div>
              </div>
              <button
                type="button"
                onClick={() => router.delete(route("listen-list.destroy", artist.id), { preserveScroll: true })}
                className="text-sm text-red-400 hover:text-red-300"
              >
                Remove
              </button>
            </Card>
          </li>
        ))}
      </ul>
    </AuthenticatedLayout>
  );
}
