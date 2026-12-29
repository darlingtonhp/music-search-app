import DiscoveryShell, { SaveButton } from "@/Components/DiscoveryShell";
import { Card, Cover, EmptyState, Title } from "@/Components/Music";

export default function Index({ auth, username, suggestions = [], savedNames = [], error }) {
  return (
    <DiscoveryShell
      auth={auth}
      title="Discover"
      intro="Artists close to what you've been playing that aren't among your top artists."
      action={route("discover")}
      username={username}
      error={error}
    >
      {suggestions.length === 0 ? (
        <EmptyState>No suggestions yet. Listen to a few more artists and check back.</EmptyState>
      ) : (
        <ul className="grid gap-4 md:grid-cols-2">
          {suggestions.map((artist) => {
            const reason = `Because you listen to ${artist.because.join(", ")}`;

            return (
              <li key={artist.name}>
                <Card className="h-full" bodyClassName="flex items-center gap-4 p-5">
                  <Cover name={artist.name} />
                  <div className="min-w-0 flex-1">
                    <Title name={artist.name} url={artist.url} />
                    <p className="text-sm text-slate-400">{reason}</p>
                  </div>
                  <SaveButton artist={artist} reason={reason} savedNames={savedNames} />
                </Card>
              </li>
            );
          })}
        </ul>
      )}
    </DiscoveryShell>
  );
}
