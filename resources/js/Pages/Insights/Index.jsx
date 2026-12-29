import DiscoveryShell, { SaveButton } from "@/Components/DiscoveryShell";
import { Card, Cover, EmptyState, plays, Title } from "@/Components/Music";

function Stat({ value, label }) {
  return (
    <Card>
      <p className="text-4xl font-semibold text-white">{value === null ? "-" : `${value}%`}</p>
      <div aria-hidden="true" className="my-3 h-2 rounded-full bg-white/5">
        <div className="h-2 rounded-full bg-indigo-500" style={{ width: `${value ?? 0}%` }} />
      </div>
      <p className="text-sm text-slate-400">{label}</p>
    </Card>
  );
}

export default function Index({ auth, username, insights, savedNames = [], error }) {
  return (
    <DiscoveryShell
      auth={auth}
      title="Insights"
      intro="How much you repeat yourself, and the favourites you've drifted away from."
      action={route("insights")}
      username={username}
      error={error}
    >
      {!insights ? (
        <EmptyState>No listening history found.</EmptyState>
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-2">
            <Stat value={insights.topTenShare} label="of your all-time plays go to your 10 most played artists" />
            <Stat
              value={insights.explorationShare}
              label="of your plays last month went to artists outside your all-time top 50"
            />
          </div>

          <Card title="Forgotten favourites">
            <p className="mb-3 text-sm text-slate-400">In your all-time top 50, but not played in the last 3 months.</p>

            {insights.forgotten.length === 0 ? (
              <p className="text-sm text-slate-400">None. You're still playing all your favourites.</p>
            ) : (
              <ul className="divide-y divide-white/5">
                {insights.forgotten.map((artist) => (
                  <li key={artist.name} className="flex items-center gap-4 py-3">
                    <Cover name={artist.name} />
                    <div className="min-w-0 flex-1">
                      <Title name={artist.name} url={artist.url} />
                      <p className="text-sm text-slate-400">{plays(artist)} all time</p>
                    </div>
                    <SaveButton artist={artist} reason="A favourite to revisit" savedNames={savedNames} />
                  </li>
                ))}
              </ul>
            )}
          </Card>
        </>
      )}
    </DiscoveryShell>
  );
}
